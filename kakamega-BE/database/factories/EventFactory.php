<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $date = fake()->dateTimeBetween('+1 week', '+3 months');
        
        return [
            'title' => fake()->randomElement(['Summer Camp', 'Tennis Tournament', 'Fitness Challenge', 'Yoga Workshop', 'Swimming Gala']),
            'type' => fake()->randomElement(['workshop', 'tournament', 'class', 'social', 'training']),
            'date' => $date,
            'time' => fake()->time('H:i:s'),
            'description' => fake()->paragraph(3),
            'image' => 'event-' . fake()->numberBetween(1, 20) . '.jpg',
            'fee' => fake()->randomFloat(2, 0, 100),
            'capacity' => fake()->numberBetween(20, 100),
        ];
    }
}
