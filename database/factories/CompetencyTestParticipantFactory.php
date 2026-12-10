<?php

namespace Database\Factories;

use App\Models\CompetencyTest;
use App\Models\CompetencyTestParticipant;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CompetencyTestParticipant>
 */
class CompetencyTestParticipantFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_id' => null,
            'competency_test_id' => CompetencyTest::factory(),
            'student_id' => Student::factory(),
            'assessor_id' => null,
            'result_status' => 'belum_uji',
            'score' => null,
            'certificate_number' => null,
            'certificate_path' => null,
            'notes' => null,
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (CompetencyTestParticipant $participant) {
            $participant->school_id = $participant->competencyTest->school_id;
        });
    }
}
