<?php

namespace Database\Factories;

use App\Models\Student;
use App\Models\StudentAttributeDefinition;
use App\Models\StudentAttributeValue;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudentAttributeValue>
 */
class StudentAttributeValueFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_id' => null,
            'student_id' => Student::factory(),
            'student_attribute_definition_id' => StudentAttributeDefinition::factory(),
            'value' => fake()->word(),
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (StudentAttributeValue $value) {
            $value->school_id = $value->student->school_id;
        });
    }
}
