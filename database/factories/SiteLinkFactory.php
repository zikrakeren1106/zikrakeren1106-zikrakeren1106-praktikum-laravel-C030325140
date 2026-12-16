<?php

namespace Database\Factories;

use App\Models\SiteLink;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SiteLink>
 */
class SiteLinkFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'label' => fake()->unique()->words(3, true),
            'url' => fake()->url(),
            'category' => 'Sistem Informasi',
            'icon' => fake()->randomElement(['link', 'school', 'menu_book', 'computer']),
            'sort_order' => fake()->numberBetween(0, 10),
            'is_active' => true,
        ];
    }
}
