<?php

namespace Database\Factories;

use App\Models\JobApplication;
use App\Models\JobVacancy;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<JobApplication>
 */
class JobApplicationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_id' => null,
            'job_vacancy_id' => JobVacancy::factory(),
            'student_id' => null,
            'applicant_name' => fake()->name(),
            'applicant_email' => fake()->safeEmail(),
            'applicant_phone' => fake()->phoneNumber(),
            'status' => 'baru',
            'notes' => null,
            'applied_at' => now(),
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (JobApplication $application) {
            $application->school_id = $application->vacancy->school_id;
        });
    }
}
