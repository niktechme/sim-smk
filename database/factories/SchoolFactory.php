<?php

namespace Database\Factories;

use App\Models\Organization;
use App\Models\School;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<School>
 */
class SchoolFactory extends Factory
{
    public function definition(): array
    {
        $name = 'SMK '.fake()->city().' '.fake()->numberBetween(1, 9);

        return [
            'organization_id' => Organization::factory(),
            'name' => $name,
            'npsn' => fake()->unique()->numerify('########'),
            'address' => fake()->address(),
            'phone' => fake()->phoneNumber(),
            'email' => fake()->unique()->safeEmail(),
            'logo_path' => null,
            'kop_surat' => $name."\n".fake()->address(),
            'is_active' => true,
        ];
    }
}
