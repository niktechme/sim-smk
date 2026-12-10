<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use App\Models\FeeType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FeeType>
 */
class FeeTypeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_id' => null,
            'academic_year_id' => AcademicYear::factory(),
            'code' => fake()->unique()->bothify('BIAYA-###'),
            'name' => fake()->unique()->words(2, true),
            'grade_level' => null,
            'amount' => fake()->numberBetween(50000, 500000),
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (FeeType $feeType) {
            $feeType->school_id = $feeType->academicYear->school_id;
        });
    }
}
