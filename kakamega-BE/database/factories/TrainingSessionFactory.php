<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TrainingSession>
 */
class TrainingSessionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'trainer_id' => \App\Models\Trainer::factory(),
            'sport_type' => fake()->randomElement(['Yoga', 'Pilates', 'CrossFit', 'Swimming', 'Tennis', 'Boxing', 'HIIT']),
            'title' => fake()->randomElement(['Morning Cardio', 'Strength Training', 'Yoga Flow', 'HIIT Session', 'Swimming Lessons']),
            'description' => fake()->paragraph(2),
            'price' => fake()->randomFloat(2, 20, 100),
            'duration' => fake()->randomElement([30, 45, 60, 90]),
            'schedule' => [
                'days' => ['Monday', 'Wednesday', 'Friday'],
                'time' => '09:00 AM'
            ],
            'status' => fake()->randomElement(['active', 'inactive', 'full']),
        ];
    }
}
