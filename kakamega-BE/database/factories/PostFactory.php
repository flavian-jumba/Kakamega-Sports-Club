<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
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
        return [
            'title' => fake()->sentence(6),
            'content' => fake()->paragraphs(5, true),
            'author_id' => \App\Models\User::factory(),
            'image' => 'post-' . fake()->numberBetween(1, 20) . '.jpg',
            'tags' => fake()->randomElements(['fitness', 'health', 'sports', 'training', 'nutrition', 'wellness'], fake()->numberBetween(2, 4)),
            'published_at' => fake()->optional(0.8)->dateTimeBetween('-6 months', 'now'),
        ];
    }
}
