<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Setting>
 */
class SettingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $key = fake()->unique()->randomElement([
            'site_name',
            'site_email',
            'contact_phone',
            'address',
            'opening_hours',
            'social_facebook',
            'social_twitter',
            'social_instagram'
        ]);
        
        return [
            'key' => $key,
            'value' => fake()->sentence(),
        ];
    }
}
