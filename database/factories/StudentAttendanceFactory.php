<?php

namespace Database\Factories;

use App\Models\Student;
use App\Models\StudentAttendance;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudentAttendance>
 */
class StudentAttendanceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_id' => null,
            'student_id' => Student::factory(),
            'class_group_id' => null,
            'academic_year_id' => null,
            'semester_id' => null,
            'subject_id' => null,
            'attendance_date' => now()->toDateString(),
            'status' => 'hadir',
            'arrives_at' => '07:00:00',
            'notes' => null,
            'recorded_by_user_id' => null,
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (StudentAttendance $attendance) {
            $attendance->school_id = $attendance->student->school_id;
        });
    }
}
