<?php

namespace Database\Factories;

use App\Models\ProductionAssignment;
use App\Models\Student;
use App\Models\TefaCompetencyAssessment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TefaCompetencyAssessment>
 */
class TefaCompetencyAssessmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_id' => null,
            'production_assignment_id' => ProductionAssignment::factory(),
            'student_id' => Student::factory(),
            'competency_name' => fake()->words(3, true),
            'score' => fake()->numberBetween(70, 100),
            'notes' => null,
            'assessed_at' => now()->toDateString(),
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (TefaCompetencyAssessment $assessment) {
            $assessment->school_id = $assessment->productionAssignment->school_id;
        });
    }
}
