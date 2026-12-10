<?php

namespace Database\Factories;

use App\Models\ConsumableMaterial;
use App\Models\ConsumableUsage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ConsumableUsage>
 */
class ConsumableUsageFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_id' => null,
            'consumable_material_id' => ConsumableMaterial::factory(),
            'class_group_id' => null,
            'quantity_used' => '1.00',
            'used_at' => now()->toDateString(),
            'used_by_name' => fake()->name(),
            'notes' => null,
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (ConsumableUsage $usage) {
            $usage->school_id = $usage->material->school_id;
        });
    }
}
