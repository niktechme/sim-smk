<?php

namespace Database\Factories;

use App\Models\AttendanceSetting;
use App\Models\School;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AttendanceSetting>
 */
class AttendanceSettingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_id' => School::factory(),
            'student_mode' => 'harian',
            'teacher_location_validation_enabled' => false,
            'teacher_location_radius_meters' => null,
            'check_in_start' => '06:30:00',
            'check_in_end' => '07:30:00',
        ];
    }
}
