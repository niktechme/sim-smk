<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use App\Models\Industry;
use App\Models\PklPlacement;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PklPlacement>
 */
class PklPlacementFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_id' => null,
            'student_id' => Student::factory(),
            'industry_id' => Industry::factory(),
            'partnership_id' => null,
            'school_supervisor_teacher_id' => null,
            'academic_year_id' => AcademicYear::factory(),
            'semester_id' => null,
            'industry_supervisor_name' => fake()->name(),
            'industry_supervisor_phone' => fake()->phoneNumber(),
            'starts_on' => now()->toDateString(),
            'ends_on' => now()->addMonths(4)->toDateString(),
            'status' => 'berlangsung',
            'notes' => null,
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (PklPlacement $placement) {
            $placement->school_id = $placement->student->school_id;
        });
    }
}
