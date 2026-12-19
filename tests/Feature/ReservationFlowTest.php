<?php

namespace Tests\Feature;

use App\Models\Reservation;
use App\Models\RestaurantTable;
use App\Models\User;
use App\Models\WaitlistEntry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservationFlowTest extends TestCase
{
    use RefreshDatabase;

    private string $date;

    protected function setUp(): void
    {
        parent::setUp();
        $this->date = now()->addDay()->toDateString();
    }

    private function bookingPayload(RestaurantTable $table, array $overrides = []): array
    {
        return array_merge([
            'restaurant_table_id' => $table->id,
            'reservation_date' => $this->date,
            'start_time' => '18:00',
            'guests' => 2,
            'guest_name' => 'Tamu Uji',
            'guest_phone' => '081234567890',
            'guest_email' => 'tamu@example.test',
        ], $overrides);
    }

    public function test_availability_excludes_small_inactive_and_conflicting_tables(): void
    {
        $free = RestaurantTable::factory()->create(['code' => 'FREE', 'capacity' => 4]);
        RestaurantTable::factory()->create(['code' => 'SMALL', 'capacity' => 2]);
        RestaurantTable::factory()->create(['code' => 'OFF', 'capacity' => 8, 'is_active' => false]);
        $busy = RestaurantTable::factory()->create(['code' => 'BUSY', 'capacity' => 6]);
        // 17:00–19:00 overlaps the requested 18:00–20:00 window.
        Reservation::factory()->create([
            'restaurant_table_id' => $busy->id,
            'reservation_date' => $this->date,
            'starts_at' => $this->date.' 17:00:00',
            'ends_at' => $this->date.' 19:00:00',
            'status' => 'confirmed',
        ]);
        // A cancelled reservation must not block its table.
        $cancelledTable = RestaurantTable::factory()->create(['code' => 'OPEN', 'capacity' => 4]);
        Reservation::factory()->create([
            'restaurant_table_id' => $cancelledTable->id,
            'reservation_date' => $this->date,
            'starts_at' => $this->date.' 18:00:00',
            'ends_at' => $this->date.' 20:00:00',
            'status' => 'cancelled',
        ]);

        $response = $this->get(route('availability', ['date' => $this->date, 'time' => '18:00', 'guests' => 4]));

        $response->assertOk();
        $response->assertSee('FREE');
        $response->assertSee('OPEN');
        $response->assertDontSee('SMALL');
        $response->assertDontSee('OFF');
        $response->assertDontSee('BUSY');
        $this->assertSame($free->id, $free->fresh()->id);
    }

    public function test_touching_time_windows_do_not_conflict(): void
    {
        $table = RestaurantTable::factory()->create(['code' => 'EDGE', 'capacity' => 4]);
        Reservation::factory()->create([
            'restaurant_table_id' => $table->id,
            'reservation_date' => $this->date,
            'starts_at' => $this->date.' 16:00:00',
            'ends_at' => $this->date.' 18:00:00',
            'status' => 'confirmed',
        ]);

        $this->get(route('availability', ['date' => $this->date, 'time' => '18:00', 'guests' => 2]))
            ->assertOk()->assertSee('EDGE');
    }

    public function test_guest_booking_succeeds_and_gets_a_booking_code(): void
    {
        $table = RestaurantTable::factory()->create(['capacity' => 4]);

        $response = $this->post(route('reservations.store'), $this->bookingPayload($table));

        $reservation = Reservation::sole();
        $this->assertMatchesRegularExpression('/^DS-\d{8}-[A-Z0-9]{6}$/', $reservation->booking_code);
        $this->assertSame('pending', $reservation->status);
        $this->assertNull($reservation->user_id);
        $this->assertSame('20:00', $reservation->ends_at->format('H:i'));
        $response->assertRedirect(route('reservations.success', $reservation->booking_code));

        $this->get(route('reservations.success', $reservation->booking_code))
            ->assertOk()->assertSee($reservation->booking_code);
    }

    public function test_logged_in_booking_is_linked_to_the_account(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $table = RestaurantTable::factory()->create(['capacity' => 4]);

        $this->actingAs($customer)->post(route('reservations.store'), $this->bookingPayload($table));

        $this->assertSame($customer->id, Reservation::sole()->user_id);
    }

    public function test_overlapping_booking_is_rejected(): void
    {
        $table = RestaurantTable::factory()->create(['capacity' => 4]);
        $this->post(route('reservations.store'), $this->bookingPayload($table))->assertRedirect();

        // Second attempt one hour later still overlaps 18:00–20:00.
        $response = $this->post(route('reservations.store'), $this->bookingPayload($table, [
            'start_time' => '19:00', 'guest_name' => 'Tamu Kedua',
        ]));

        $response->assertSessionHasErrors('restaurant_table_id');
        $this->assertSame(1, Reservation::count());
    }

    public function test_booking_beyond_table_capacity_is_rejected(): void
    {
        $table = RestaurantTable::factory()->create(['capacity' => 2]);

        $response = $this->post(route('reservations.store'), $this->bookingPayload($table, ['guests' => 5]));

        $response->assertSessionHasErrors('guests');
        $this->assertSame(0, Reservation::count());
    }

    public function test_past_date_and_non_operational_time_are_rejected(): void
    {
        $table = RestaurantTable::factory()->create(['capacity' => 4]);

        $this->post(route('reservations.store'), $this->bookingPayload($table, [
            'reservation_date' => now()->subDay()->toDateString(),
        ]))->assertSessionHasErrors('reservation_date');

        $this->post(route('reservations.store'), $this->bookingPayload($table, [
            'start_time' => '09:00',
        ]))->assertSessionHasErrors('start_time');

        $this->assertSame(0, Reservation::count());
    }

    public function test_waitlist_entry_can_be_created(): void
    {
        $response = $this->post(route('waitlist.store'), [
            'name' => 'Rina Uji',
            'phone' => '081298765432',
            'date' => $this->date,
            'time' => '19:00',
            'guests' => 4,
        ]);

        $response->assertRedirect(route('home'));
        $this->assertDatabaseHas('waitlist_entries', ['name' => 'Rina Uji', 'status' => 'waiting']);
        $this->assertSame(1, WaitlistEntry::count());
    }
}
