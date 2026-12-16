<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudyProgram>
 */
class StudyProgramFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => 'D3-'.strtoupper(fake()->unique()->lexify('????')),
            'name' => fake()->unique()->jobTitle(),
            'degree' => fake()->randomElement(['D3', 'D4']),
            'department' => fake()->randomElement([
                'Teknik Elektro & Informatika',
                'Teknik Mesin',
                'Teknik Sipil & Kebumian',
            ]),
            'accreditation' => fake()->randomElement(['Unggul', 'Baik Sekali', 'Baik']),
            'description' => fake()->sentence(12),
            'icon' => fake()->randomElement(['computer', 'bolt', 'memory', 'engineering']),
            'sort_order' => fake()->numberBetween(0, 20),
            'is_active' => true,
        ];
    }
}
