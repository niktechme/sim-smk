<?php

namespace Database\Factories;

use App\Models\JobVacancy;
use App\Models\School;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<JobVacancy>
 */
class JobVacancyFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_id' => School::factory(),
            'industry_id' => null,
            'title' => fake()->randomElement(['Operator Produksi', 'Teknisi Bengkel', 'Staff Administrasi', 'Programmer Junior']),
            'description' => fake()->paragraph(),
            'requirements' => fake()->paragraph(),
            'location' => fake()->city(),
            'employment_type' => 'Tetap',
            'application_deadline' => now()->addMonth()->toDateString(),
            'is_published' => true,
        ];
    }
}
