<?php

namespace Database\Factories;

use App\Models\CompetencyScheme;
use App\Models\School;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CompetencyScheme>
 */
class CompetencySchemeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_id' => School::factory(),
            'expertise_concentration_id' => null,
            'code' => fake()->unique()->bothify('SKEMA-###'),
            'name' => fake()->unique()->words(3, true),
            'description' => fake()->sentence(),
        ];
    }
}
