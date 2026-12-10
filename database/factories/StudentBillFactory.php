<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use App\Models\Student;
use App\Models\StudentBill;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudentBill>
 */
class StudentBillFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_id' => null,
            'student_id' => Student::factory(),
            'fee_type_id' => null,
            'academic_year_id' => AcademicYear::factory(),
            'description' => fake()->sentence(4),
            'amount' => fake()->numberBetween(50000, 500000),
            'paid_amount' => '0.00',
            'due_date' => now()->addMonth()->toDateString(),
            'status' => 'belum_lunas',
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (StudentBill $bill) {
            $bill->school_id = $bill->student->school_id;
        });
    }
}
