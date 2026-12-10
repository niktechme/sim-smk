<?php

namespace Database\Factories;

use App\Models\Industry;
use App\Models\Partnership;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Partnership>
 */
class PartnershipFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_id' => null,
            'industry_id' => Industry::factory(),
            'agreement_number' => fake()->unique()->bothify('MoU-####'),
            'title' => 'Kerja Sama '.fake()->company(),
            'starts_on' => now()->toDateString(),
            'ends_on' => now()->addYears(3)->toDateString(),
            'document_path' => null,
            'notes' => null,
            'is_active' => true,
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (Partnership $partnership) {
            $partnership->school_id = $partnership->industry->school_id;
        });
    }
}
