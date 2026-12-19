<?php

namespace Database\Factories;

use App\Models\WaitlistEntry;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<WaitlistEntry> */
class WaitlistEntryFactory extends Factory
{
    protected $model = WaitlistEntry::class;

    public function definition(): array
    {
        return [
            'user_id' => null,
            'name' => fake()->name(),
            'phone' => '0812'.fake()->numerify('########'),
            'date' => now()->addDay()->toDateString(),
            'time' => '18:00',
            'guests' => 4,
            'status' => 'waiting',
            'notes' => null,
        ];
    }
}
