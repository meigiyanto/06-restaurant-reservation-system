<?php

namespace Database\Seeders;

use App\Models\Reservation;
use App\Models\RestaurantTable;
use App\Models\User;
use App\Models\WaitlistEntry;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Demo data. Everything uses updateOrCreate with a stable key, so running
 * `php artisan db:seed` again refreshes the demo rows instead of
 * duplicating them (reservation dates are re-based to today/tomorrow).
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@demo.test'],
            ['name' => 'Admin Dapur Senja', 'password' => Hash::make('password'), 'role' => 'admin']
        );

        $customer = User::updateOrCreate(
            ['email' => 'customer@demo.test'],
            ['name' => 'Sari Pelanggan', 'password' => Hash::make('password'), 'role' => 'customer']
        );

        $tables = collect([
            ['code' => 'A1', 'name' => 'Meja Jendela', 'capacity' => 2, 'area' => 'Indoor', 'description' => 'Dekat jendela, cocok untuk berdua.'],
            ['code' => 'A2', 'name' => 'Meja Kayu Jati', 'capacity' => 4, 'area' => 'Indoor', 'description' => 'Di tengah ruangan utama.'],
            ['code' => 'A3', 'name' => 'Meja Keluarga', 'capacity' => 6, 'area' => 'Indoor', 'description' => 'Bangku panjang untuk keluarga.'],
            ['code' => 'B1', 'name' => 'Meja Teras Senja', 'capacity' => 4, 'area' => 'Teras', 'description' => 'Menghadap matahari terbenam.'],
            ['code' => 'B2', 'name' => 'Meja Teras Pojok', 'capacity' => 2, 'area' => 'Teras', 'description' => 'Pojok tenang di teras.'],
            ['code' => 'C1', 'name' => 'Meja Taman Bambu', 'capacity' => 8, 'area' => 'Taman', 'description' => 'Di bawah naungan bambu, untuk rombongan.'],
            ['code' => 'C2', 'name' => 'Meja Taman Kecil', 'capacity' => 4, 'area' => 'Taman', 'description' => 'Dekat kolam kecil.'],
            ['code' => 'P1', 'name' => 'Ruang Privat Kenanga', 'capacity' => 10, 'area' => 'Privat', 'description' => 'Ruang terpisah untuk acara kecil.'],
        ])->mapWithKeys(fn (array $row) => [
            $row['code'] => RestaurantTable::updateOrCreate(['code' => $row['code']], [...$row, 'is_active' => true]),
        ]);

        // [booking_code, table code, day offset, start time, guests, status, guest, user]
        $demo = [
            ['DS-DEMO-001', 'A2', 0, '12:00', 3, 'confirmed', 'Sari Pelanggan', $customer->id],
            ['DS-DEMO-002', 'B1', 0, '18:00', 4, 'pending', 'Budi Santoso', null],
            ['DS-DEMO-003', 'A3', 0, '19:00', 6, 'confirmed', 'Keluarga Wijaya', null],
            ['DS-DEMO-004', 'C1', 0, '11:00', 8, 'checked_in', 'Rombongan Kantor', null],
            ['DS-DEMO-005', 'A1', 1, '18:00', 2, 'pending', 'Sari Pelanggan', $customer->id],
            ['DS-DEMO-006', 'P1', 1, '19:00', 10, 'confirmed', 'Arisan Melati', null],
            ['DS-DEMO-007', 'B2', 1, '12:00', 2, 'cancelled', 'Dewi Lestari', null],
        ];

        foreach ($demo as [$code, $tableCode, $offset, $time, $guests, $status, $guestName, $userId]) {
            $startsAt = Carbon::today()->addDays($offset)->setTimeFromTimeString($time);
            Reservation::updateOrCreate(['booking_code' => $code], [
                'user_id' => $userId,
                'restaurant_table_id' => $tables[$tableCode]->id,
                'guest_name' => $guestName,
                'guest_phone' => '0812000000'.substr($code, -2),
                'guest_email' => $userId ? $customer->email : null,
                'reservation_date' => $startsAt->toDateString(),
                'starts_at' => $startsAt,
                'ends_at' => $startsAt->copy()->addMinutes(120),
                'guests' => $guests,
                'status' => $status,
                'notes' => 'Data demo dari seeder.',
            ]);
        }

        WaitlistEntry::updateOrCreate(
            ['phone' => '081298765401', 'date' => now()->toDateString()],
            ['name' => 'Rina Amelia', 'time' => '19:00', 'guests' => 4, 'status' => 'waiting', 'notes' => 'Minta meja teras bila ada.']
        );
        WaitlistEntry::updateOrCreate(
            ['phone' => '081298765402', 'date' => now()->addDay()->toDateString()],
            ['name' => 'Andi Pratama', 'time' => '18:00', 'guests' => 6, 'status' => 'contacted', 'notes' => 'Sudah dihubungi, menunggu konfirmasi.']
        );

        $this->command?->info('Demo siap: admin@demo.test / password dan customer@demo.test / password');
    }
}
