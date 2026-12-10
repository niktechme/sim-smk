<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToSchool;
use Database\Factories\SubjectFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $school_id
 * @property int|null $expertise_concentration_id
 * @property string $code
 * @property string $name
 * @property string $subject_group
 * @property string|null $grade_level
 * @property int|null $weekly_hours
 */
#[Fillable(['school_id', 'expertise_concentration_id', 'code', 'name', 'subject_group', 'grade_level', 'weekly_hours'])]
class Subject extends Model
{
    /** @use HasFactory<SubjectFactory> */
    use Auditable, BelongsToSchool, HasFactory;

    protected function casts(): array
    {
        return [
            'weekly_hours' => 'integer',
        ];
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

    /** @return HasMany<LessonSchedule, $this> */
    public function lessonSchedules(): HasMany
    {
        return $this->hasMany(LessonSchedule::class);
    }

    public function getSubjectGroupLabelAttribute(): string
    {
        return match ($this->subject_group) {
            'kejuruan' => 'Kejuruan',
            default => 'Umum',
        };
    }
}
