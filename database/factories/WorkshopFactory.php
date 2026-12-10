<?php

namespace Database\Factories;

use App\Models\School;
use App\Models\Workshop;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Workshop>
 */
class WorkshopFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_id' => School::factory(),
            'name' => fake()->unique()->words(2, true),
            'type' => fake()->randomElement(['bengkel', 'laboratorium']),
            'location' => fake()->bothify('Gedung ? Lantai ?'),
            'manager_teacher_id' => null,
            'description' => fake()->sentence(),
        ];
    }
}
