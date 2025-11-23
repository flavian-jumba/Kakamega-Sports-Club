<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Transaction>
 */
class TransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'amount' => fake()->randomFloat(2, 50, 1000),
            'method' => fake()->randomElement(['credit_card', 'debit_card', 'paypal', 'bank_transfer']),
            'reference' => 'TXN-' . fake()->unique()->numerify('##########'),
            'type' => fake()->randomElement(['purchase', 'membership', 'booking', 'refund']),
            'status' => fake()->randomElement(['pending', 'completed', 'failed', 'refunded']),
        ];
    }
}
