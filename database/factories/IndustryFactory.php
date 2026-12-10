<?php

namespace Database\Factories;

use App\Models\Industry;
use App\Models\School;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Industry>
 */
class IndustryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_id' => School::factory(),
            'name' => fake()->company(),
            'business_field' => fake()->randomElement(['Manufaktur', 'Teknologi Informasi', 'Jasa', 'Perdagangan']),
            'address' => fake()->address(),
            'contact_person' => fake()->name(),
            'phone' => fake()->phoneNumber(),
            'email' => fake()->unique()->safeEmail(),
            'website' => fake()->url(),
            'quota' => fake()->numberBetween(5, 50),
            'description' => fake()->sentence(),
            'is_active' => true,
        ];
    }
}
