<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use App\Models\Semester;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Semester>
 */
class SemesterFactory extends Factory
{
    public function definition(): array
    {
        $sequence = fake()->numberBetween(1, 2);

        return [
            'school_id' => null,
            'academic_year_id' => AcademicYear::factory(),
            'name' => $sequence === 1 ? 'Semester Ganjil' : 'Semester Genap',
            'sequence' => $sequence,
            'starts_on' => null,
            'ends_on' => null,
            'is_active' => false,
            'is_closed' => false,
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (Semester $semester) {
            $semester->school_id = $semester->academicYear->school_id;
        });
    }
}
