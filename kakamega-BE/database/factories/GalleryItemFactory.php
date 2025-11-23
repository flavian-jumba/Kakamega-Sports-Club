<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\GalleryItem>
 */
class GalleryItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'facility_id' => \App\Models\Facility::factory(),
            'title' => fake()->sentence(3),
            'category' => fake()->randomElement(['Facilities', 'Events', 'Training', 'Members']),
            'image' => 'gallery/image-' . fake()->numberBetween(1, 100) . '.jpg',
            'description' => fake()->optional()->paragraph(),
        ];
    }
}
