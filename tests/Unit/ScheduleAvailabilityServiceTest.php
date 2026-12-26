<?php

namespace Tests\Unit;

use App\Models\Booking;
use App\Models\Court;
use App\Models\Venue;
use App\Services\ScheduleAvailabilityService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScheduleAvailabilityServiceTest extends TestCase
{
    use RefreshDatabase;

    private ScheduleAvailabilityService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new ScheduleAvailabilityService();
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_generates_whole_hour_slots_within_operating_hours(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-11-03 08:00:00'));

        $venue = Venue::factory()->create([
            'opening_time' => '08:00:00',
            'closing_time' => '12:00:00',
        ]);
        $court = Court::factory()->create(['venue_id' => $venue->id]);

        $slots = $this->service->getSlots($court, '2026-11-04');

        $this->assertCount(4, $slots);
        $this->assertSame('08:00', $slots[0]['start_time']);
        $this->assertSame('09:00', $slots[0]['end_time']);
        $this->assertTrue($slots[0]['available']);
        $this->assertSame('11:00', $slots[3]['start_time']);
        $this->assertSame('12:00', $slots[3]['end_time']);
        $this->assertTrue($slots[3]['available']);
    }

    public function test_past_date_marks_all_slots_unavailable(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-11-03 10:00:00'));

        $venue = Venue::factory()->create([
            'opening_time' => '08:00:00',
            'closing_time' => '11:00:00',
        ]);
        $court = Court::factory()->create(['venue_id' => $venue->id]);

        $slots = $this->service->getSlots($court, '2026-11-02');

        $this->assertCount(3, $slots);
        foreach ($slots as $slot) {
            $this->assertFalse($slot['available']);
            $this->assertSame('past', $slot['reason']);
        }
    }

    public function test_same_day_enforces_next_full_hour_lead_time(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-11-03 10:15:00'));

        $venue = Venue::factory()->create([
            'opening_time' => '08:00:00',
            'closing_time' => '13:00:00',
        ]);
        $court = Court::factory()->create(['venue_id' => $venue->id]);

        $slots = $this->service->getSlots($court, '2026-11-03');

        // 08:00, 09:00, 10:00 => past; 11:00, 12:00 => available
        $this->assertCount(5, $slots);
        $this->assertFalse($slots[0]['available']); // 08:00
        $this->assertFalse($slots[1]['available']); // 09:00
        $this->assertFalse($slots[2]['available']); // 10:00
        $this->assertSame('past', $slots[2]['reason']);
        $this->assertTrue($slots[3]['available']);  // 11:00
        $this->assertTrue($slots[4]['available']);  // 12:00
    }

    public function test_multi_hour_pending_and_confirmed_bookings_block_slots_while_cancelled_and_completed_do_not(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-11-03 08:00:00'));

        $venue = Venue::factory()->create([
            'opening_time' => '12:00:00',
            'closing_time' => '18:00:00',
        ]);
        $court = Court::factory()->create(['venue_id' => $venue->id]);

        // Confirmed 14:00-16:00 blocks 14:00-15:00 & 15:00-16:00
        Booking::factory()->create([
            'court_id' => $court->id,
            'booking_date' => '2026-11-04',
            'start_time' => '14:00:00',
            'end_time' => '16:00:00',
            'duration' => 2,
            'status' => 'confirmed',
        ]);

        // Pending 12:00-13:00 blocks 12:00-13:00
        Booking::factory()->create([
            'court_id' => $court->id,
            'booking_date' => '2026-11-04',
            'start_time' => '12:00:00',
            'end_time' => '13:00:00',
            'duration' => 1,
            'status' => 'pending',
        ]);

        // Cancelled 13:00-14:00 does NOT block
        Booking::factory()->create([
            'court_id' => $court->id,
            'booking_date' => '2026-11-04',
            'start_time' => '13:00:00',
            'end_time' => '14:00:00',
            'duration' => 1,
            'status' => 'cancelled',
        ]);

        // Completed 16:00-17:00 does NOT block
        Booking::factory()->create([
            'court_id' => $court->id,
            'booking_date' => '2026-11-04',
            'start_time' => '16:00:00',
            'end_time' => '17:00:00',
            'duration' => 1,
            'status' => 'completed',
        ]);

        $slots = collect($this->service->getSlots($court, '2026-11-04'))->keyBy('start_time');

        $this->assertFalse($slots['12:00']['available']);
        $this->assertSame('booked', $slots['12:00']['reason']);
        $this->assertTrue($slots['13:00']['available']);
        $this->assertFalse($slots['14:00']['available']);
        $this->assertSame('booked', $slots['14:00']['reason']);
        $this->assertFalse($slots['15:00']['available']);
        $this->assertSame('booked', $slots['15:00']['reason']);
        $this->assertTrue($slots['16:00']['available']);
        $this->assertTrue($slots['17:00']['available']);
    }
}
