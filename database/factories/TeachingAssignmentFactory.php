<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use App\Models\ClassGroup;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeachingAssignment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TeachingAssignment>
 */
class TeachingAssignmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_id' => null,
            'teacher_id' => Teacher::factory(),
            'subject_id' => Subject::factory(),
            'class_group_id' => ClassGroup::factory(),
            'academic_year_id' => AcademicYear::factory(),
            'semester_id' => null,
            'weekly_hours' => fake()->numberBetween(2, 6),
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (TeachingAssignment $assignment) {
            $assignment->school_id = $assignment->teacher->school_id;
            $assignment->academic_year_id = $assignment->classGroup->academic_year_id;
        });
    }
}
