<?php

namespace Tests\Feature;

use App\Models\Profile;
use App\Models\Property;
use App\Models\Room;
use App\Models\User;
use App\Services\BookingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class BookingServiceTest extends TestCase
{
    use RefreshDatabase;

    private function room(string $gender = 'male'): Room
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $property = Property::factory()->create(['owner_id' => $owner->id, 'gender_type' => $gender]);

        return Room::factory()->create([
            'property_id' => $property->id,
            'price_per_month' => 1000000,
            'price_per_day' => 80000,
        ]);
    }

    private function tenant(string $gender = 'male'): User
    {
        $user = User::factory()->create(['role' => 'tenant']);
        Profile::factory()->create(['user_id' => $user->id, 'gender' => $gender]);

        return $user;
    }

    public function test_monthly_booking_creates_deposit_and_one_rent_per_month(): void
    {
        $booking = app(BookingService::class)->create($this->tenant(), $this->room(), 'monthly', today()->addDay(), 3);

        $this->assertSame('pending', $booking->status);
        $this->assertEquals(1000000, $booking->price_per_unit);
        $this->assertEquals(3000000, $booking->total_price);
        $this->assertEquals(1000000, $booking->deposit_amount);
        $this->assertCount(4, $booking->payments);
        $this->assertSame(1, $booking->payments->where('type', 'deposit')->count());
        $this->assertSame(3, $booking->payments->where('type', 'rent')->count());
        $this->assertTrue($booking->end_date->equalTo($booking->start_date->copy()->addMonthsNoOverflow(3)));
    }

    public function test_daily_booking_has_single_rent_payment_and_no_deposit(): void
    {
        $booking = app(BookingService::class)->create($this->tenant(), $this->room(), 'daily', today()->addDay(), 4);

        $this->assertEquals(0, $booking->deposit_amount);
        $this->assertEquals(320000, $booking->total_price);
        $this->assertCount(1, $booking->payments);
        $this->assertSame('rent', $booking->payments->first()->type);
        $this->assertEquals(320000, $booking->payments->first()->amount);
    }

    public function test_tenant_cannot_book_kost_of_other_gender(): void
    {
        $this->expectException(ValidationException::class);

        app(BookingService::class)->create($this->tenant('female'), $this->room('male'), 'monthly', today()->addDay(), 1);
    }

    public function test_tenant_without_profile_cannot_book(): void
    {
        $this->expectException(ValidationException::class);

        $tenant = User::factory()->create(['role' => 'tenant']);

        app(BookingService::class)->create($tenant, $this->room(), 'monthly', today()->addDay(), 1);
    }

    public function test_overlapping_booking_is_rejected(): void
    {
        $service = app(BookingService::class);
        $room = $this->room();

        $service->create($this->tenant(), $room, 'monthly', today()->addDay(), 2);

        $this->expectException(ValidationException::class);

        $service->create($this->tenant(), $room, 'daily', today()->addDays(10), 3);
    }

    public function test_price_is_copied_and_not_changed_by_later_room_price_update(): void
    {
        $room = $this->room();
        $booking = app(BookingService::class)->create($this->tenant(), $room, 'monthly', today()->addDay(), 1);

        $room->update(['price_per_month' => 2000000]);

        $this->assertEquals(1000000, $booking->fresh()->price_per_unit);
    }

    public function test_booking_is_confirmed_after_down_payments_are_paid(): void
    {
        $service = app(BookingService::class);
        $booking = $service->create($this->tenant(), $this->room(), 'monthly', today()->addDay(), 2);
        $owner = User::factory()->create(['role' => 'owner']);

        foreach ($booking->payments()->whereDate('due_date', '<=', $booking->start_date->toDateString())->get() as $payment) {
            $service->markPaid($payment, $owner, 'cash');
        }

        $this->assertSame('confirmed', $booking->fresh()->status);
    }

    public function test_expired_pending_booking_is_cancelled(): void
    {
        $service = app(BookingService::class);
        $booking = $service->create($this->tenant(), $this->room(), 'monthly', today()->addDay(), 1);
        $booking->update(['expires_at' => now()->subMinute()]);

        $this->assertSame(1, $service->expirePending());
        $this->assertSame('cancelled', $booking->fresh()->status);
        $this->assertSame(0, $booking->payments()->count());
    }

    public function test_overdue_rent_gets_a_single_late_fee(): void
    {
        $service = app(BookingService::class);
        $booking = $service->create($this->tenant(), $this->room(), 'monthly', today()->subMonths(2), 1);

        $this->assertGreaterThan(0, $service->markOverdue());
        $this->assertSame(1, $service->applyLateFees());
        $this->assertSame(0, $service->applyLateFees());
        $this->assertSame(1, $booking->payments()->where('type', 'late_fee')->count());
    }
}
