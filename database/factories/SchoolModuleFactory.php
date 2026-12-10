<?php

namespace Database\Factories;

use App\Models\School;
use App\Models\SchoolModule;
use App\SchoolModuleCode;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SchoolModule>
 */
class SchoolModuleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_id' => School::factory(),
            'module' => fake()->randomElement(SchoolModuleCode::cases())->value,
            'is_enabled' => fake()->boolean(),
        ];
    }
}
