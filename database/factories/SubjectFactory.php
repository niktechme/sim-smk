<?php

namespace Database\Factories;

use App\Models\School;
use App\Models\Subject;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Subject>
 */
class SubjectFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_id' => School::factory(),
            'expertise_concentration_id' => null,
            'code' => fake()->unique()->bothify('MAPEL-###'),
            'name' => fake()->randomElement([
                'Matematika',
                'Bahasa Indonesia',
                'Bahasa Inggris',
                'Teknik Pemesinan Dasar',
                'Gambar Teknik',
                'Praktikum Kerja Bengkel',
            ]),
            'subject_group' => fake()->randomElement(['umum', 'kejuruan']),
            'grade_level' => fake()->randomElement(['X', 'XI', 'XII', null]),
            'weekly_hours' => fake()->numberBetween(2, 6),
        ];
    }
}
