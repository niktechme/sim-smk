<?php

namespace Database\Factories;

use App\Models\Assessor;
use App\Models\School;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Assessor>
 */
class AssessorFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_id' => School::factory(),
            'name' => fake()->name(),
            'type' => fake()->randomElement(['internal', 'eksternal']),
            'organization' => fake()->company(),
            'phone' => fake()->phoneNumber(),
            'email' => fake()->unique()->safeEmail(),
            'expertise' => fake()->words(2, true),
        ];
    }
}
