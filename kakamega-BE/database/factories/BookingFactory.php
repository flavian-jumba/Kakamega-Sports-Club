<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $bookingDate = fake()->dateTimeBetween('-1 month', '+2 months');
        
        return [
            'user_id' => \App\Models\User::factory(),
            'training_session_id' => fake()->optional()->numberBetween(1, 10),
            'event_id' => fake()->optional()->numberBetween(1, 10),
            'tournament_id' => fake()->optional()->numberBetween(1, 10),
            'date' => $bookingDate,
            'time' => fake()->time('H:i:s'),
            'payment_status' => fake()->randomElement(['pending', 'paid', 'failed']),
            'payment_reference' => fake()->optional()->bothify('REF-####-????'),
            'status' => fake()->randomElement(['pending', 'confirmed', 'cancelled', 'completed']),
        ];
    }
}
