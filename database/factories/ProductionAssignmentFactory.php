<?php

namespace Database\Factories;

use App\Models\ProductionAssignment;
use App\Models\Student;
use App\Models\TefaOrder;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProductionAssignment>
 */
class ProductionAssignmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_id' => null,
            'tefa_order_id' => TefaOrder::factory(),
            'student_id' => Student::factory(),
            'supervisor_teacher_id' => null,
            'task' => fake()->sentence(4),
            'starts_on' => now()->toDateString(),
            'ends_on' => now()->addWeek()->toDateString(),
            'status' => 'berlangsung',
            'notes' => null,
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (ProductionAssignment $assignment) {
            $assignment->school_id = $assignment->order->school_id;
        });
    }
}
