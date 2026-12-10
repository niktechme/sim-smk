<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToSchool;
use Database\Factories\AcademicYearFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * @property int $id
 * @property int $school_id
 * @property string $name
 * @property Carbon|null $starts_on
 * @property Carbon|null $ends_on
 * @property bool $is_active
 * @property bool $is_closed
 */
#[Fillable(['school_id', 'name', 'starts_on', 'ends_on', 'is_active', 'is_closed'])]
class AcademicYear extends Model
{
    /** @use HasFactory<AcademicYearFactory> */
    use Auditable, BelongsToSchool, HasFactory;

    protected static function booted(): void
    {
        static::saved(function (AcademicYear $academicYear) {
            if ($academicYear->is_active) {
                DB::table('academic_years')
                    ->where('school_id', $academicYear->school_id)
                    ->where('id', '!=', $academicYear->getKey())
                    ->update(['is_active' => false]);
            }
        });
    }

    protected function casts(): array
    {
        return [
            'starts_on' => 'date',
            'ends_on' => 'date',
            'is_active' => 'boolean',
            'is_closed' => 'boolean',
        ];
    }

    /** @return HasMany<Semester, $this> */
    public function semesters(): HasMany
    {
        return $this->hasMany(Semester::class);
    }

    /** @return HasMany<ClassGroup, $this> */
    public function classGroups(): HasMany
    {
        return $this->hasMany(ClassGroup::class);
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

    /** @return HasMany<StudentClassHistory, $this> */
    public function studentClassHistories(): HasMany
    {
        return $this->hasMany(StudentClassHistory::class);
    }
}
