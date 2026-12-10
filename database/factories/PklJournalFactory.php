<?php

namespace Database\Factories;

use App\Models\PklJournal;
use App\Models\PklPlacement;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PklJournal>
 */
class PklJournalFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_id' => null,
            'pkl_placement_id' => PklPlacement::factory(),
            'journal_date' => now()->toDateString(),
            'activities' => fake()->paragraph(),
            'photo_path' => null,
            'location_name' => fake()->city(),
            'latitude' => '-6.2000000',
            'longitude' => '106.8166667',
            'industry_validation_status' => 'menunggu',
            'industry_validated_at' => null,
            'industry_notes' => null,
            'school_validation_status' => 'menunggu',
            'school_notes' => null,
            'validation_token' => null,
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (PklJournal $journal) {
            $journal->school_id = $journal->placement->school_id;
        });
    }
}
