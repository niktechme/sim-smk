<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use App\Models\ClassGroup;
use App\Models\LessonSchedule;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LessonSchedule>
 */
class LessonScheduleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_id' => null,
            'class_group_id' => ClassGroup::factory(),
            'subject_id' => Subject::factory(),
            'teacher_id' => Teacher::factory(),
            'academic_year_id' => AcademicYear::factory(),
            'semester_id' => null,
            'day_of_week' => fake()->numberBetween(1, 6),
            'start_time' => '07:00:00',
            'end_time' => '08:30:00',
            'room' => fake()->bothify('R-##'),
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (LessonSchedule $schedule) {
            $schedule->school_id = $schedule->classGroup->school_id;
            $schedule->academic_year_id = $schedule->classGroup->academic_year_id;
        });
    }
}
