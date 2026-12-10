<?php

namespace Database\Factories;

use App\Models\ExpertiseProgram;
use App\Models\FieldOfExpertise;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ExpertiseProgram>
 */
class ExpertiseProgramFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_id' => null,
            'field_of_expertise_id' => FieldOfExpertise::factory(),
            'code' => fake()->unique()->bothify('PROG-###'),
            'name' => fake()->unique()->words(2, true),
            'description' => fake()->sentence(),
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (ExpertiseProgram $program) {
            $program->school_id = $program->fieldOfExpertise->school_id;
        });
    }
}
