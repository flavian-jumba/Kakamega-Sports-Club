<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Membership>
 */
class MembershipFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $types = ['Basic', 'Silver', 'Gold', 'Platinum', 'Premium'];
        $name = fake()->randomElement($types) . ' Membership';
        
        return [
            'name' => $name,
            'description' => fake()->paragraph(3),
            'price' => fake()->randomFloat(2, 50, 500),
            'benefits' => [
                'Access to gym facilities',
                'Free group classes',
                'Personal training sessions',
                'Nutritional guidance',
                'Access to swimming pool'
            ],
            'status' => fake()->randomElement(['active', 'inactive']),
        ];
    }
}
