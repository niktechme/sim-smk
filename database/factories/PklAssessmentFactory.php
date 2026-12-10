<?php

namespace Database\Factories;

use App\Models\PklAssessment;
use App\Models\PklPlacement;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PklAssessment>
 */
class PklAssessmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_id' => null,
            'pkl_placement_id' => PklPlacement::factory(),
            'assessor_type' => fake()->randomElement(['industri', 'sekolah']),
            'assessor_name' => fake()->name(),
            'component_scores' => [
                ['komponen' => 'Disiplin', 'nilai' => 90],
                ['komponen' => 'Keterampilan Teknis', 'nilai' => 85],
            ],
            'overall_score' => '87.50',
            'notes' => null,
            'assessed_at' => now()->toDateString(),
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (PklAssessment $assessment) {
            $assessment->school_id = $assessment->placement->school_id;
        });
    }
}
