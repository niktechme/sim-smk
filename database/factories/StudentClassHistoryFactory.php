<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use App\Models\ClassGroup;
use App\Models\Student;
use App\Models\StudentClassHistory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudentClassHistory>
 */
class StudentClassHistoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_id' => null,
            'student_id' => Student::factory(),
            'class_group_id' => ClassGroup::factory(),
            'academic_year_id' => AcademicYear::factory(),
            'enrolled_on' => now()->toDateString(),
            'notes' => null,
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (StudentClassHistory $history) {
            $history->school_id = $history->student->school_id;
            $history->academic_year_id = $history->classGroup->academic_year_id;
        });
    }
}
