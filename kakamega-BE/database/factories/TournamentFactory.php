<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Tournament>
 */
class TournamentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startDate = fake()->dateTimeBetween('+2 weeks', '+4 months');
        $endDate = (clone $startDate)->modify('+' . fake()->numberBetween(1, 7) . ' days');
        
        return [
            'title' => fake()->randomElement(['Annual Tennis Championship', 'Summer Basketball League', 'Badminton Open', 'Squash Masters']),
            'sport_type' => fake()->randomElement(['Tennis', 'Basketball', 'Badminton', 'Squash', 'Football', 'Volleyball']),
            'start_date' => $startDate,
            'end_date' => $endDate,
            'rules' => fake()->paragraph(3),
            'fee' => fake()->randomFloat(2, 50, 300),
            'image' => 'tournament-' . fake()->numberBetween(1, 10) . '.jpg',
            'slots' => fake()->numberBetween(8, 32),
        ];
    }
}
