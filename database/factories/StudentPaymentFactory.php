<?php

namespace Database\Factories;

use App\Models\StudentBill;
use App\Models\StudentPayment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudentPayment>
 */
class StudentPaymentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_id' => null,
            'student_bill_id' => StudentBill::factory(),
            'recorded_by_user_id' => null,
            'amount' => fake()->numberBetween(50000, 200000),
            'paid_at' => now(),
            'method' => 'tunai',
            'reference' => fake()->bothify('TRX-####'),
            'notes' => null,
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (StudentPayment $payment) {
            $payment->school_id = $payment->bill->school_id;
        });
    }
}
