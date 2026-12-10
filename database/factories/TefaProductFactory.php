<?php

namespace Database\Factories;

use App\Models\School;
use App\Models\TefaProduct;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TefaProduct>
 */
class TefaProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_id' => School::factory(),
            'expertise_concentration_id' => null,
            'code' => fake()->unique()->bothify('TEFA-###'),
            'name' => fake()->unique()->words(3, true),
            'type' => fake()->randomElement(['produk', 'jasa']),
            'description' => fake()->sentence(),
            'price' => fake()->numberBetween(50000, 1500000),
            'unit' => 'unit',
            'photo_path' => null,
            'is_active' => true,
        ];
    }
}
