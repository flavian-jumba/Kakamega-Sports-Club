<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Trainer>
 */
class TrainerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'sport_type' => fake()->randomElement(['Personal Training', 'Yoga', 'Pilates', 'CrossFit', 'Swimming', 'Tennis', 'Boxing']),
            'bio' => fake()->paragraph(3),
            'phone' => fake()->phoneNumber(),
            'image' => 'trainer-' . fake()->numberBetween(1, 10) . '.jpg',
            'experience_years' => fake()->numberBetween(1, 15),
        ];
    }
}
