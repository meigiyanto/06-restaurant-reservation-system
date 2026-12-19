<?php

namespace Database\Factories;

use App\Models\RestaurantTable;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<RestaurantTable> */
class RestaurantTableFactory extends Factory
{
    protected $model = RestaurantTable::class;

    public function definition(): array
    {
        return [
            'code' => strtoupper(fake()->unique()->bothify('T-##')),
            'name' => 'Meja '.fake()->word(),
            'capacity' => fake()->randomElement([2, 4, 6, 8]),
            'area' => fake()->randomElement(config('restaurant.areas')),
            'description' => fake()->sentence(),
            'is_active' => true,
        ];
    }
}
