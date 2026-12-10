<?php

namespace Database\Factories;

use App\Models\Teacher;
use App\Models\TeacherAttendance;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TeacherAttendance>
 */
class TeacherAttendanceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_id' => null,
            'teacher_id' => Teacher::factory(),
            'attendance_date' => now()->toDateString(),
            'status' => 'hadir',
            'check_in_at' => '07:00:00',
            'check_out_at' => '15:00:00',
            'latitude' => null,
            'longitude' => null,
            'location_name' => null,
            'notes' => null,
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (TeacherAttendance $attendance) {
            $attendance->school_id = $attendance->teacher->school_id;
        });
    }
}
