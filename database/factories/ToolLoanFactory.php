<?php

namespace Database\Factories;

use App\Models\ToolLoan;
use App\Models\WorkshopTool;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ToolLoan>
 */
class ToolLoanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_id' => null,
            'workshop_tool_id' => WorkshopTool::factory(),
            'borrower_type' => 'siswa',
            'student_id' => null,
            'teacher_id' => null,
            'borrower_name' => fake()->name(),
            'borrowed_at' => now(),
            'due_at' => now()->addDays(3),
            'returned_at' => null,
            'condition_on_return' => null,
            'status' => 'dipinjam',
            'notes' => null,
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (ToolLoan $loan) {
            $loan->school_id = $loan->tool->school_id;
        });
    }
}
