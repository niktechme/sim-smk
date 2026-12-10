<?php

namespace Database\Factories;

use App\Models\School;
use App\Models\StudentAttributeDefinition;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudentAttributeDefinition>
 */
class StudentAttributeDefinitionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_id' => School::factory(),
            'code' => fake()->unique()->bothify('atribut_###'),
            'name' => fake()->unique()->words(2, true),
            'type' => fake()->randomElement(['text', 'number', 'date', 'boolean', 'select']),
            'is_required' => false,
            'sort_order' => fake()->numberBetween(0, 10),
        ];
    }
}
