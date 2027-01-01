<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Merchant;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LokalBitesEnhancementTest extends TestCase
{
    use RefreshDatabase;

    private function createMerchantWithMenu(string $suffix = ''): array
    {
        $owner = User::factory()->create(['role' => UserRole::Merchant]);
        $merchant = Merchant::create([
            'user_id' => $owner->id,
            'store_name' => 'Test Kitchen' . $suffix,
            'slug' => 'test-kitchen' . $suffix,
            'address' => 'Jl. Test No. 1',
            'phone_number' => '08123456789',
            'is_open' => true,
            'rating' => 4.8,
        ]);
        $category = Category::firstOrCreate(
            ['slug' => 'main-course'],
            ['name' => 'Main Course', 'icon' => 'bowl-rice']
        );
        $menu = Menu::create([
            'merchant_id' => $merchant->id,
            'category_id' => $category->id,
            'name' => 'Soto Banjar Test' . $suffix,
            'slug' => 'soto-banjar-test' . $suffix,
            'price' => 30000,
            'is_available' => true,
            'preparation_time_minutes' => 15,
        ]);

        return [$owner, $merchant, $category, $menu];
    }

    public function test_guest_cannot_access_admin_panel(): void
    {
        $this->get('/admin/dashboard')->assertRedirect(route('login'));
        $this->get('/admin/orders')->assertRedirect(route('login'));
    }

    public function test_customer_cannot_access_admin_panel(): void
    {
        $customer = User::factory()->create(['role' => UserRole::Customer]);

        $this->actingAs($customer)
            ->get('/admin/dashboard')
            ->assertForbidden();
    }

    public function test_adminlte_layout_and_delete_modal_are_rendered(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);

        $response = $this->actingAs($admin)->get('/admin/categories');
        $response->assertOk();
        $response->assertSee('confirmDeleteModal');
        $response->assertSee('dist/css/adminlte.min.css');
    }

    public function test_login_and_logout_flow(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@example.com',
            'role' => UserRole::Admin,
            'password' => bcrypt('secret123'),
        ]);

        $this->get('/login')->assertOk();

        $this->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'secret123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_non_admin_cannot_access_user_management_or_categories(): void
    {
        $merchant = User::factory()->create(['role' => UserRole::Merchant]);

        $this->actingAs($merchant)->get('/admin/users')->assertForbidden();
        $this->actingAs($merchant)->get('/admin/categories')->assertForbidden();

        $admin = User::factory()->create(['role' => UserRole::Admin]);

        $this->actingAs($admin)
            ->get('/admin/users')
            ->assertOk()
            ->assertSee('User Management');
    }

    public function test_merchant_cannot_modify_another_merchants_menu(): void
    {
        [$owner1] = $this->createMerchantWithMenu('-1');
        [, , , $menu2] = $this->createMerchantWithMenu('-2');

        $this->actingAs($owner1)
            ->get(route('admin.menus.edit', $menu2))
            ->assertForbidden();

        $this->actingAs($owner1)
            ->delete(route('admin.menus.destroy', $menu2))
            ->assertForbidden();
    }

    public function test_can_create_master_detail_order_and_merge_duplicate_items(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $customer = User::factory()->create(['role' => UserRole::Customer]);
        [, $merchant, , $menu] = $this->createMerchantWithMenu();

        $response = $this->actingAs($admin)->post(route('admin.orders.store'), [
            'user_id' => $customer->id,
            'merchant_id' => $merchant->id,
            'delivery_address' => 'Jl. Ahmad Yani KM 5',
            'delivery_fee' => 10000,
            'payment_method' => 'qris',
            'payment_status' => 'paid',
            'status' => 'processing',
            'items' => [
                ['menu_id' => $menu->id, 'quantity' => 1, 'special_notes' => 'Extra lime'],
                ['menu_id' => $menu->id, 'quantity' => 2, 'special_notes' => 'No chili'],
            ],
        ]);

        $order = Order::first();
        $this->assertNotNull($order);
        $this->assertEquals(100000, (float) $order->total_amount);
        $response->assertRedirect(route('admin.orders.show', $order));
        $this->assertDatabaseCount('order_items', 1);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'menu_id' => $menu->id,
            'quantity' => 3,
            'subtotal' => 90000,
        ]);

        // Deleting a menu referenced by an order should be prevented gracefully
        $this->actingAs($admin)
            ->delete(route('admin.menus.destroy', $menu))
            ->assertRedirect(route('admin.menus.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('menus', ['id' => $menu->id]);
    }

    public function test_order_rejects_menu_from_different_merchant(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $customer = User::factory()->create(['role' => UserRole::Customer]);
        [, $merchant1] = $this->createMerchantWithMenu('-a');
        [, , , $menu2] = $this->createMerchantWithMenu('-b');

        $this->actingAs($admin)
            ->post(route('admin.orders.store'), [
                'user_id' => $customer->id,
                'merchant_id' => $merchant1->id,
                'delivery_address' => 'Jl. Ahmad Yani KM 5',
                'delivery_fee' => 10000,
                'payment_method' => 'qris',
                'payment_status' => 'paid',
                'status' => 'pending',
                'items' => [
                    ['menu_id' => $menu2->id, 'quantity' => 1],
                ],
            ])
            ->assertSessionHasErrors('items.0.menu_id');
    }

    public function test_menu_photo_upload_and_delete(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        [, $merchant, $category] = $this->createMerchantWithMenu();

        $file = UploadedFile::fake()->image('menu-photo.jpg');

        $this->actingAs($admin)->post(route('admin.menus.store'), [
            'merchant_id' => $merchant->id,
            'category_id' => $category->id,
            'name' => 'Nasi Kuning Photo',
            'slug' => 'nasi-kuning-photo',
            'price' => 25000,
            'is_available' => '1',
            'image' => $file,
        ])->assertRedirect(route('admin.menus.index'));

        $menu = Menu::where('slug', 'nasi-kuning-photo')->first();
        $this->assertNotNull($menu->image);
        Storage::disk('public')->assertExists($menu->image);

        $this->actingAs($admin)->delete(route('admin.menus.destroy', $menu))
            ->assertRedirect(route('admin.menus.index'));
        Storage::disk('public')->assertMissing($menu->image);
    }

    public function test_sales_recap_and_pdf_reports_work(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $this->createMerchantWithMenu();

        $this->actingAs($admin)->get('/admin/reports/recap')
            ->assertOk()
            ->assertSee('Merchant Sales Recap');

        $pdfResponse = $this->actingAs($admin)->get('/admin/reports/orders/pdf');
        $pdfResponse->assertOk();
        $pdfResponse->assertHeader('Content-Type', 'application/pdf');

        $menusPdf = $this->actingAs($admin)->get('/admin/reports/menus/pdf');
        $menusPdf->assertOk();
        $menusPdf->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_sanctum_api_auth_menus_and_orders(): void
    {
        $customer = User::factory()->create([
            'email' => 'api@example.com',
            'role' => UserRole::Customer,
            'password' => bcrypt('password'),
        ]);
        [, $merchant, , $menu] = $this->createMerchantWithMenu();

        // Public menus endpoint
        $this->getJson('/api/v1/menus')
            ->assertOk()
            ->assertJsonFragment(['name' => 'Soto Banjar Test']);

        // Protected endpoint requires auth
        $this->getJson('/api/v1/orders')->assertUnauthorized();

        // Login via API
        $login = $this->postJson('/api/v1/login', [
            'email' => 'api@example.com',
            'password' => 'password',
        ])->assertOk()->assertJsonStructure(['token', 'user']);

        $token = $login->json('token');

        // Create order via API (delivery_fee is enforced server-side to Rp 10.000)
        $create = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/v1/orders', [
                'merchant_id' => $merchant->id,
                'delivery_address' => 'Jl. API Test 99',
                'delivery_fee' => 0,
                'payment_method' => 'qris',
                'items' => [
                    ['menu_id' => $menu->id, 'quantity' => 1],
                ],
            ]);

        $create->assertCreated()
            ->assertJsonPath('data.total_amount', 40000)
            ->assertJsonPath('data.delivery_fee', 10000);

        $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/v1/me')
            ->assertOk()
            ->assertJsonPath('email', 'api@example.com');

        $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/v1/logout')
            ->assertOk();
    }
}
