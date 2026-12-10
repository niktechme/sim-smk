<?php

namespace Database\Factories;

use App\Models\School;
use App\Models\TefaOrder;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TefaOrder>
 */
class TefaOrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_id' => School::factory(),
            'code' => fake()->unique()->bothify('ORD-####'),
            'customer_name' => fake()->name(),
            'customer_phone' => fake()->phoneNumber(),
            'customer_type' => fake()->randomElement(['internal', 'eksternal']),
            'order_date' => now()->toDateString(),
            'due_date' => now()->addWeeks(2)->toDateString(),
            'status' => 'baru',
            'total_amount' => '0.00',
            'notes' => null,
        ];
    }
}
