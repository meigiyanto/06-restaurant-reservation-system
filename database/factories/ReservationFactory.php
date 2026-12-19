<?php

namespace Database\Factories;

use App\Models\Reservation;
use App\Models\RestaurantTable;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Reservation> */
class ReservationFactory extends Factory
{
    protected $model = Reservation::class;

    public function definition(): array
    {
        $startsAt = now()->addDay()->setTime(18, 0);

        return [
            'user_id' => null,
            'restaurant_table_id' => RestaurantTable::factory(),
            'booking_code' => 'DS-TEST-'.Str::upper(Str::random(8)),
            'guest_name' => fake()->name(),
            'guest_phone' => '0812'.fake()->numerify('########'),
            'guest_email' => fake()->safeEmail(),
            'reservation_date' => $startsAt->toDateString(),
            'starts_at' => $startsAt,
            'ends_at' => $startsAt->copy()->addMinutes(120),
            'guests' => 2,
            'status' => 'confirmed',
            'notes' => null,
        ];
    }
}
