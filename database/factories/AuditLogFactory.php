<?php

namespace Database\Factories;

use App\Models\AuditLog;
use App\Models\School;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AuditLog>
 */
class AuditLogFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_id' => School::factory(),
            'user_id' => User::factory(),
            'auditable_type' => School::class,
            'auditable_id' => fake()->numberBetween(1, 1000),
            'event' => fake()->randomElement(['created', 'updated', 'deleted']),
            'old_values' => null,
            'new_values' => ['name' => fake()->words(2, true)],
            'ip_address' => fake()->ipv4(),
            'user_agent' => fake()->userAgent(),
        ];
    }
}
