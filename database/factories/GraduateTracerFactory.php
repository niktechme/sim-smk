<?php

namespace Database\Factories;

use App\Models\GraduateTracer;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GraduateTracer>
 */
class GraduateTracerFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_id' => null,
            'student_id' => Student::factory(),
            'graduation_year' => fake()->numberBetween(2020, 2026),
            'employment_status' => fake()->randomElement(['bekerja', 'kuliah', 'wiraswasta', 'belum_bekerja']),
            'employer_name' => fake()->company(),
            'study_institution' => null,
            'salary_range' => 'Rp3-5 juta',
            'notes' => null,
            'surveyed_at' => now()->toDateString(),
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (GraduateTracer $tracer) {
            $tracer->school_id = $tracer->student->school_id;
        });
    }
}
