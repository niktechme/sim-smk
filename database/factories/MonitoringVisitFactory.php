<?php

namespace Database\Factories;

use App\Models\MonitoringVisit;
use App\Models\PklPlacement;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MonitoringVisit>
 */
class MonitoringVisitFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_id' => null,
            'pkl_placement_id' => PklPlacement::factory(),
            'teacher_id' => Teacher::factory(),
            'visit_date' => now()->toDateString(),
            'notes' => fake()->paragraph(),
            'photo_path' => null,
            'student_condition' => 'Baik',
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (MonitoringVisit $visit) {
            $visit->school_id = $visit->placement->school_id;
        });
    }
}
