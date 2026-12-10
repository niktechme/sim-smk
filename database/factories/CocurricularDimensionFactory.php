<?php

namespace Database\Factories;

use App\Models\CocurricularDimension;
use App\Models\School;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CocurricularDimension>
 */
class CocurricularDimensionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_id' => School::factory(),
            'code' => fake()->unique()->bothify('dimensi_###'),
            'name' => fake()->unique()->words(2, true),
            'description' => fake()->sentence(),
            'rubric_levels' => ['Sangat Baik', 'Baik', 'Cukup', 'Perlu Bimbingan'],
            'sort_order' => fake()->numberBetween(0, 10),
        ];
    }
}
