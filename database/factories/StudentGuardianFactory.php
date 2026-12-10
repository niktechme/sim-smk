<?php

namespace Database\Factories;

use App\Models\Student;
use App\Models\StudentGuardian;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudentGuardian>
 */
class StudentGuardianFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_id' => null,
            'student_id' => Student::factory(),
            'user_id' => null,
            'name' => fake()->name(),
            'relation' => fake()->randomElement(['Ayah', 'Ibu', 'Wali']),
            'phone' => fake()->phoneNumber(),
            'email' => fake()->safeEmail(),
            'is_emergency_contact' => false,
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (StudentGuardian $guardian) {
            $guardian->school_id = $guardian->student->school_id;
        });
    }
}
