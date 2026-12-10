<?php

namespace Database\Factories;

use App\Models\ExpertiseConcentration;
use App\Models\ExpertiseProgram;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ExpertiseConcentration>
 */
class ExpertiseConcentrationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_id' => null,
            'expertise_program_id' => ExpertiseProgram::factory(),
            'code' => fake()->unique()->bothify('KONS-###'),
            'name' => fake()->unique()->words(2, true),
            'description' => fake()->sentence(),
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (ExpertiseConcentration $concentration) {
            $concentration->school_id = $concentration->expertiseProgram->school_id;
        });
    }
}
