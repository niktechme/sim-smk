<?php

namespace Database\Factories;

use App\Models\Workshop;
use App\Models\WorkshopTool;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WorkshopTool>
 */
class WorkshopToolFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_id' => null,
            'workshop_id' => Workshop::factory(),
            'code' => fake()->unique()->bothify('ALAT-###'),
            'name' => fake()->unique()->words(2, true),
            'brand' => fake()->company(),
            'condition' => 'baik',
            'quantity' => fake()->numberBetween(1, 20),
            'purchase_year' => fake()->numberBetween(2018, 2026),
            'notes' => null,
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (WorkshopTool $tool) {
            $tool->school_id = $tool->workshop->school_id;
        });
    }
}
