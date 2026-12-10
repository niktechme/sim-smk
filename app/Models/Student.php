<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToSchool;
use Database\Factories\StudentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $school_id
 * @property string|null $nis
 * @property string|null $nisn
 * @property string $name
 * @property string|null $gender
 * @property string|null $birth_place
 * @property Carbon|null $birth_date
 * @property string|null $address
 * @property string|null $phone
 * @property string|null $email
 * @property bool $is_active
 */
#[Fillable(['school_id', 'nis', 'nisn', 'name', 'gender', 'birth_place', 'birth_date', 'address', 'phone', 'email', 'is_active'])]
class Student extends Model
{
    /** @use HasFactory<StudentFactory> */
    use Auditable, BelongsToSchool, HasFactory;

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    /** @return HasMany<StudentClassHistory, $this> */
    public function classHistories(): HasMany
    {
        return $this->hasMany(StudentClassHistory::class);
    }

    /** @return BelongsToMany<ClassGroup, $this, Pivot, 'pivot'> */
    public function classGroups(): BelongsToMany
    {
        return $this->belongsToMany(ClassGroup::class, 'student_class_histories')
            ->withPivot(['school_id', 'academic_year_id', 'enrolled_on', 'notes'])
            ->withTimestamps();
    }

    /** @return HasMany<StudentAttributeValue, $this> */
    public function attributeValues(): HasMany
    {
        return $this->hasMany(StudentAttributeValue::class);
    }

    /** @return BelongsToMany<StudentAttributeDefinition, $this, Pivot, 'pivot'> */
    public function attributeDefinitions(): BelongsToMany
    {
        return $this->belongsToMany(StudentAttributeDefinition::class, 'student_attribute_values')
            ->withPivot('value')
            ->withTimestamps();
    }

    /** @return HasMany<StudentGuardian, $this> */
    public function guardians(): HasMany
    {
        return $this->hasMany(StudentGuardian::class);
    }

    public function attributeValueForCode(string $code): ?string
    {
        $value = $this->attributeValues()
            ->whereHas('definition', fn ($query) => $query->where('code', $code))
            ->value('value');

        return is_string($value) ? $value : null;
    }

    public function getGenderLabelAttribute(): ?string
    {
        return match ($this->gender) {
            'L' => 'Laki-laki',
            'P' => 'Perempuan',
            default => null,
        };
    }
}
