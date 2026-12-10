<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use App\Models\Student;
use App\Models\StudentGrade;
use App\Models\Subject;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudentGrade>
 */
class StudentGradeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_id' => null,
            'student_id' => Student::factory(),
            'subject_id' => Subject::factory(),
            'class_group_id' => null,
            'academic_year_id' => AcademicYear::factory(),
            'semester_id' => null,
            'teacher_id' => null,
            'type' => 'sumatif',
            'score' => fake()->numberBetween(60, 100),
            'notes' => null,
            'assessed_at' => now()->toDateString(),
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (StudentGrade $grade) {
            $grade->school_id = $grade->student->school_id;
        });
    }
}
