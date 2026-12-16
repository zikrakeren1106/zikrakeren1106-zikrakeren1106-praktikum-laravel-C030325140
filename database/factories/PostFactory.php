<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentence(6);

        return [
            'user_id' => User::factory(),
            'type' => Post::TYPE_NEWS,
            'category' => fake()->randomElement(['Akademik', 'Kerja Sama', 'Kemahasiswaan', 'Prestasi']),
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numerify('####'),
            'excerpt' => fake()->sentence(20),
            'content' => collect(fake()->paragraphs(3))->implode("\n\n"),
            'image' => 'images/news_lab.jpg',
            'published_at' => now(),
            'views' => fake()->numberBetween(0, 2000),
        ];
    }

    /**
     * Indicate that the post is an announcement.
     */
    public function announcement(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => Post::TYPE_ANNOUNCEMENT,
            'category' => 'Pengumuman',
        ]);
    }
}
