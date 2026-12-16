<?php

namespace Database\Factories;

use App\Models\Facility;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Facility>
 */
class FacilityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(3, true),
            'category' => fake()->randomElement(['Laboratorium', 'Ruang Belajar', 'Bengkel', 'Literatur']),
            'description' => fake()->sentence(14),
            'points' => fake()->sentences(3),
            'image' => 'images/facility_workshop.jpg',
            'icon' => fake()->randomElement(['biotech', 'co_present', 'local_library', 'construction']),
            'sort_order' => fake()->numberBetween(0, 10),
            'is_active' => true,
        ];
    }
}
