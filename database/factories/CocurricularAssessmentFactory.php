<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use App\Models\CocurricularAssessment;
use App\Models\CocurricularDimension;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CocurricularAssessment>
 */
class CocurricularAssessmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_id' => null,
            'student_id' => Student::factory(),
            'cocurricular_dimension_id' => CocurricularDimension::factory(),
            'academic_year_id' => AcademicYear::factory(),
            'semester_id' => null,
            'predicate' => 'Baik',
            'score' => fake()->numberBetween(70, 95),
            'notes' => null,
            'assessed_at' => now()->toDateString(),
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (CocurricularAssessment $assessment) {
            $assessment->school_id = $assessment->student->school_id;
        });
    }
}
