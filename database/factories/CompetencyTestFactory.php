<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use App\Models\CompetencyScheme;
use App\Models\CompetencyTest;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CompetencyTest>
 */
class CompetencyTestFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_id' => null,
            'competency_scheme_id' => CompetencyScheme::factory(),
            'academic_year_id' => AcademicYear::factory(),
            'semester_id' => null,
            'starts_on' => now()->toDateString(),
            'ends_on' => now()->addWeek()->toDateString(),
            'location' => fake()->city(),
            'quota' => 30,
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (CompetencyTest $test) {
            $test->school_id = $test->scheme->school_id;
        });
    }
}
