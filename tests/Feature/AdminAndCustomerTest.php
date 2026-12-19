<?php

namespace Tests\Feature;

use App\Models\Reservation;
use App\Models\RestaurantTable;
use App\Models\User;
use App\Models\WaitlistEntry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAndCustomerTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_cannot_access_admin_pages(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);

        $this->actingAs($customer)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($customer)->get(route('admin.reservations.index'))->assertForbidden();
        $this->actingAs($customer)->get(route('admin.tables.index'))->assertForbidden();
        $this->actingAs($customer)->get(route('admin.reports.occupancy'))->assertForbidden();
    }

    public function test_guest_is_redirected_to_login_for_admin_and_my_reservations(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('my.reservations'))->assertRedirect(route('login'));
    }

    public function test_admin_can_change_reservation_status_through_valid_transitions(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $reservation = Reservation::factory()->create(['status' => 'pending']);

        $this->actingAs($admin)
            ->patch(route('admin.reservations.status', $reservation), ['status' => 'confirmed'])
            ->assertRedirect();
        $this->assertSame('confirmed', $reservation->fresh()->status);

        $this->actingAs($admin)
            ->patch(route('admin.reservations.status', $reservation), ['status' => 'checked_in'])
            ->assertRedirect();
        $this->assertSame('checked_in', $reservation->fresh()->status);
    }

    public function test_admin_cannot_make_an_invalid_status_transition(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $reservation = Reservation::factory()->create(['status' => 'completed']);

        $this->actingAs($admin)
            ->patch(route('admin.reservations.status', $reservation), ['status' => 'confirmed'])
            ->assertSessionHas('error');

        $this->assertSame('completed', $reservation->fresh()->status);
    }

    public function test_customer_can_only_cancel_their_own_reservation(): void
    {
        $owner = User::factory()->create(['role' => 'customer']);
        $other = User::factory()->create(['role' => 'customer']);
        $reservation = Reservation::factory()->create(['user_id' => $owner->id, 'status' => 'confirmed']);

        $this->actingAs($other)
            ->post(route('my.reservations.cancel', $reservation))
            ->assertForbidden();
        $this->assertSame('confirmed', $reservation->fresh()->status);

        $this->actingAs($owner)
            ->post(route('my.reservations.cancel', $reservation))
            ->assertRedirect();
        $this->assertSame('cancelled', $reservation->fresh()->status);
    }

    public function test_admin_can_manage_tables_and_waitlist(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->post(route('admin.tables.store'), [
            'code' => 'Z9', 'name' => 'Meja Uji', 'capacity' => 4, 'area' => 'Teras',
            'description' => 'Untuk pengujian', 'is_active' => 1,
        ])->assertRedirect(route('admin.tables.index'));
        $this->assertDatabaseHas('restaurant_tables', ['code' => 'Z9', 'is_active' => 1]);

        $entry = WaitlistEntry::factory()->create(['status' => 'waiting']);
        $this->actingAs($admin)
            ->patch(route('admin.waitlist.status', $entry), ['status' => 'seated'])
            ->assertRedirect();
        $this->assertSame('seated', $entry->fresh()->status);
    }

    public function test_admin_dashboard_and_occupancy_report_render(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $table = RestaurantTable::factory()->create();
        Reservation::factory()->create([
            'restaurant_table_id' => $table->id,
            'reservation_date' => now()->toDateString(),
            'starts_at' => now()->setTime(18, 0),
            'ends_at' => now()->setTime(20, 0),
            'status' => 'confirmed',
        ]);

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->assertSee('Dashboard admin');
        $this->actingAs($admin)->get(route('admin.reports.occupancy'))->assertOk()->assertSee('Laporan okupansi');
    }

    public function test_register_login_and_logout_flow(): void
    {
        $this->post(route('register'), [
            'name' => 'Pengguna Baru',
            'email' => 'baru@example.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('home'));
        $this->assertAuthenticated();
        $this->assertSame('customer', User::where('email', 'baru@example.test')->sole()->role);

        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();

        $this->post(route('login'), ['email' => 'baru@example.test', 'password' => 'password123'])
            ->assertRedirect(route('my.reservations'));
        $this->assertAuthenticated();
    }
}
