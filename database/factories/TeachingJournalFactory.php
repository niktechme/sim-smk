<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use App\Models\ClassGroup;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeachingJournal;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TeachingJournal>
 */
class TeachingJournalFactory extends Factory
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
            'journal_date' => now()->toDateString(),
            'starts_at' => '07:00:00',
            'ends_at' => '08:30:00',
            'material' => fake()->sentence(),
            'activities' => fake()->paragraph(),
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (TeachingJournal $journal) {
            $journal->school_id = $journal->teacher->school_id;
            $journal->academic_year_id = $journal->classGroup->academic_year_id;
        });
    }
}
