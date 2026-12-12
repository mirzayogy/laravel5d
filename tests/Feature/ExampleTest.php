<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Transaction;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_redirects_to_dashboard(): void
    {
        $this->get('/')->assertRedirect(route('dashboard'));
    }

    public function test_transaction_flow_keeps_balance_in_sync(): void
    {
        $this->seed(CategorySeeder::class);

        $this->post(route('accounts.store'), ['name' => 'Dompet', 'type' => 'cash', 'balance' => 100000])
            ->assertRedirect(route('accounts.index'));
        $account = Account::firstOrFail();

        $this->post(route('transactions.store'), [
            'account_id' => $account->id,
            'type' => 'expense',
            'category_id' => 3, // Food & Dining (expense)
            'amount' => 25000,
            'transaction_date' => now()->toDateString(),
        ])->assertRedirect(route('transactions.index'));
        $this->assertEquals(75000, $account->fresh()->balance);

        // Kategori income tidak boleh dipakai untuk expense
        $this->post(route('transactions.store'), [
            'account_id' => $account->id, 'type' => 'expense', 'category_id' => 1,
            'amount' => 1, 'transaction_date' => now()->toDateString(),
        ])->assertSessionHasErrors('category_id');

        $trx = Transaction::firstOrFail();
        foreach (['dashboard', 'accounts.index', 'accounts.create', 'transactions.index', 'transactions.create'] as $page) {
            $this->get(route($page))->assertOk();
        }
        $this->get(route('accounts.edit', $account))->assertOk();
        $this->get(route('transactions.edit', $trx))->assertOk();

        $this->delete(route('transactions.destroy', $trx));
        $this->assertEquals(100000, $account->fresh()->balance);
    }
}
