<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToSchool;
use Database\Factories\StudentAttributeValueFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Validation\ValidationException;

/**
 * @property int $id
 * @property int $school_id
 * @property int $student_id
 * @property int $student_attribute_definition_id
 * @property string|null $value
 */
#[Fillable(['school_id', 'student_id', 'student_attribute_definition_id', 'value'])]
class StudentAttributeValue extends Model
{
    /** @use HasFactory<StudentAttributeValueFactory> */
    use Auditable, BelongsToSchool, HasFactory;

    protected static function booted(): void
    {
        static::saving(function (StudentAttributeValue $value) {
            if (! $value->student_id || ! $value->student_attribute_definition_id) {
                return;
            }

            $exists = static::query()
                ->where('student_id', $value->student_id)
                ->where('student_attribute_definition_id', $value->student_attribute_definition_id)
                ->when($value->exists, fn ($query) => $query->whereKeyNot($value->getKey()))
                ->exists();

            if ($exists) {
                throw ValidationException::withMessages([
                    'student_attribute_definition_id' => 'Atribut ini sudah diisi untuk siswa tersebut. Ubah nilai yang sudah ada atau hapus baris duplikat.',
                ]);
            }
        });
    }

    /** @return BelongsTo<Student, $this> */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /** @return BelongsTo<StudentAttributeDefinition, $this> */
    public function definition(): BelongsTo
    {
        return $this->belongsTo(StudentAttributeDefinition::class, 'student_attribute_definition_id');
    }
}
