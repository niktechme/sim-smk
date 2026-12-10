<?php

namespace Database\Factories;

use App\Models\ConsumableMaterial;
use App\Models\Workshop;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ConsumableMaterial>
 */
class ConsumableMaterialFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_id' => null,
            'workshop_id' => Workshop::factory(),
            'code' => fake()->unique()->bothify('BAHAN-###'),
            'name' => fake()->unique()->words(2, true),
            'unit' => 'pcs',
            'stock' => '100.00',
            'minimum_stock' => '10.00',
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (ConsumableMaterial $material) {
            $material->school_id = $material->workshop->school_id;
        });
    }
}
