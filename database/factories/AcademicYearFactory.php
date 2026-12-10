<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use App\Models\School;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AcademicYear>
 */
class AcademicYearFactory extends Factory
{
    public function definition(): array
    {
        $year = fake()->unique()->numberBetween(2000, 2099);

        return [
            'school_id' => School::factory(),
            'name' => "{$year}/".($year + 1),
            'starts_on' => "{$year}-07-01",
            'ends_on' => ($year + 1).'-06-30',
            'is_active' => false,
            'is_closed' => false,
        ];
    }
}
