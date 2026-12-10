<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToSchool;
use Database\Factories\TeacherFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $school_id
 * @property int|null $user_id
 * @property int|null $expertise_concentration_id
 * @property string|null $employee_number
 * @property string $name
 * @property string $type
 * @property string|null $gender
 * @property string|null $birth_place
 * @property Carbon|null $birth_date
 * @property string|null $address
 * @property string|null $phone
 * @property string|null $email
 * @property bool $is_active
 */
#[Fillable(['school_id', 'user_id', 'expertise_concentration_id', 'employee_number', 'name', 'type', 'gender', 'birth_place', 'birth_date', 'address', 'phone', 'email', 'is_active'])]
class Teacher extends Model
{
    /** @use HasFactory<TeacherFactory> */
    use Auditable, BelongsToSchool, HasFactory;

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return BelongsTo<ExpertiseConcentration, $this> */
    public function expertiseConcentration(): BelongsTo
    {
        return $this->belongsTo(ExpertiseConcentration::class);
    }

    /** @return HasMany<TeachingAssignment, $this> */
    public function teachingAssignments(): HasMany
    {
        return $this->hasMany(TeachingAssignment::class);
    }

    /** @return HasMany<ClassGroup, $this> */
    public function homeroomClassGroups(): HasMany
    {
        return $this->hasMany(ClassGroup::class, 'homeroom_teacher_id');
    }

    /** @return HasMany<LessonSchedule, $this> */
    public function lessonSchedules(): HasMany
    {
        return $this->hasMany(LessonSchedule::class);
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'tendik' => 'Tenaga Kependidikan',
            default => 'Guru',
        };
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
