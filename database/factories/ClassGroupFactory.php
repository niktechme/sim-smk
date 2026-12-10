<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use App\Models\ClassGroup;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ClassGroup>
 */
class ClassGroupFactory extends Factory
{
    public function definition(): array
    {
        $grade = fake()->randomElement(['X', 'XI', 'XII']);

        return [
            'school_id' => null,
            'academic_year_id' => AcademicYear::factory(),
            'expertise_concentration_id' => null,
            'homeroom_teacher_id' => null,
            'name' => $grade.' '.fake()->unique()->lastName(),
            'grade_level' => $grade,
            'capacity' => 36,
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (ClassGroup $classGroup) {
            $classGroup->school_id = $classGroup->academicYear->school_id;
        });
    }
}
