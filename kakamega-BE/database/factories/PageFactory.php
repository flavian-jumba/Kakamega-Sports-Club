<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Page>
 */
class PageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'slug' => fake()->unique()->slug(),
            'content' => fake()->paragraphs(8, true),
            'image' => fake()->optional()->randomElement(['page-1.jpg', 'page-2.jpg', 'page-3.jpg']),
            'status' => fake()->randomElement(['published', 'draft']),
        ];
    }
}
