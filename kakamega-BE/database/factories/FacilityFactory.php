<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Facility>
 */
class FacilityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $facilities = ['Tennis Court', 'Swimming Pool', 'Basketball Court', 'Gym', 'Yoga Studio', 'Squash Court', 'Badminton Court'];
        
        return [
            'name' => fake()->randomElement($facilities),
            'description' => fake()->paragraph(2),
            'images' => [
                'facility-' . fake()->numberBetween(1, 10) . '.jpg'
            ],
            'features' => [
                'Air conditioned',
                'Professional equipment',
                'Locker rooms',
                'Shower facilities'
            ],
            'open_hours' => [
                'Monday-Friday' => '6:00 AM - 10:00 PM',
                'Saturday-Sunday' => '7:00 AM - 9:00 PM'
            ],
            'status' => fake()->randomElement(['available', 'maintenance', 'closed']),
        ];
    }
}
