<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Court;
use App\Models\User;
use App\Models\Venue;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourtScheduleTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_public_availability_endpoint_returns_expected_json_slot_structure(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-11-03 08:00:00'));

        $venue = Venue::factory()->create([
            'status' => 'active',
            'opening_time' => '08:00:00',
            'closing_time' => '11:00:00',
        ]);
        $court = Court::factory()->create([
            'venue_id' => $venue->id,
            'status' => 'available',
        ]);

        Booking::factory()->create([
            'court_id' => $court->id,
            'booking_date' => '2026-11-04',
            'start_time' => '09:00:00',
            'end_time' => '10:00:00',
            'duration' => 1,
            'status' => 'confirmed',
        ]);

        $response = $this->getJson(route('courts.availability', [
            'court' => $court,
            'date' => '2026-11-04',
        ]));

        $response->assertStatus(200)
            ->assertJsonPath('court_id', $court->id)
            ->assertJsonPath('date', '2026-11-04')
            ->assertJsonCount(3, 'slots')
            ->assertJsonStructure([
                'court_id',
                'date',
                'slots' => [
                    '*' => ['start_time', 'end_time', 'available', 'reason'],
                ],
            ]);

        $slots = collect($response->json('slots'))->keyBy('start_time');
        $this->assertTrue($slots['08:00']['available']);
        $this->assertNull($slots['08:00']['reason']);
        $this->assertFalse($slots['09:00']['available']);
        $this->assertSame('booked', $slots['09:00']['reason']);
        $this->assertTrue($slots['10:00']['available']);
    }

    public function test_availability_and_book_entry_return_404_for_inactive_venue_or_non_available_court(): void
    {
        $user = User::factory()->create();

        $inactiveVenue = Venue::factory()->create(['status' => 'inactive']);
        $courtInInactiveVenue = Court::factory()->create([
            'venue_id' => $inactiveVenue->id,
            'status' => 'available',
        ]);

        $activeVenue = Venue::factory()->create(['status' => 'active']);
        $maintenanceCourt = Court::factory()->create([
            'venue_id' => $activeVenue->id,
            'status' => 'maintenance',
        ]);

        $this->getJson(route('courts.availability', $courtInInactiveVenue))->assertStatus(404);
        $this->getJson(route('courts.availability', $maintenanceCourt))->assertStatus(404);

        $this->actingAs($user)
            ->get(route('bookings.create', $courtInInactiveVenue))
            ->assertStatus(404);

        $this->actingAs($user)
            ->get(route('bookings.create', $maintenanceCourt))
            ->assertStatus(404);
    }

    public function test_book_entry_requires_authentication_and_returns_200_for_bookable_court(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-11-03 08:00:00'));

        $venue = Venue::factory()->create([
            'status' => 'active',
            'opening_time' => '08:00:00',
            'closing_time' => '12:00:00',
        ]);
        $court = Court::factory()->create([
            'venue_id' => $venue->id,
            'status' => 'available',
        ]);

        $this->get(route('bookings.create', $court))
            ->assertRedirect(route('login'));

        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('bookings.create', $court))
            ->assertStatus(200)
            ->assertSee($court->name)
            ->assertSee('Buat Booking')
            ->assertSee('Booking Saya');
    }

    public function test_public_venue_show_links_available_courts_to_booking_page(): void
    {
        $venue = Venue::factory()->create(['status' => 'active']);
        $court = Court::factory()->create([
            'venue_id' => $venue->id,
            'status' => 'available',
            'name' => 'Lapangan Futsal Alpha',
        ]);

        $this->get(route('venues.show', $venue))
            ->assertStatus(200)
            ->assertSee('Lapangan Futsal Alpha')
            ->assertSee(route('bookings.create', $court));
    }
}
