<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToSchool;
use Database\Factories\ClassGroupFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * @property int $id
 * @property int $school_id
 * @property int $academic_year_id
 * @property int|null $expertise_concentration_id
 * @property int|null $homeroom_teacher_id
 * @property string $name
 * @property string $grade_level
 * @property int|null $capacity
 */
#[Fillable(['school_id', 'academic_year_id', 'expertise_concentration_id', 'homeroom_teacher_id', 'name', 'grade_level', 'capacity'])]
class ClassGroup extends Model
{
    /** @use HasFactory<ClassGroupFactory> */
    use Auditable, BelongsToSchool, HasFactory;

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
        ];
    }

    /** @return BelongsTo<AcademicYear, $this> */
    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    /** @return BelongsTo<ExpertiseConcentration, $this> */
    public function expertiseConcentration(): BelongsTo
    {
        return $this->belongsTo(ExpertiseConcentration::class);
    }

    /** @return BelongsTo<Teacher, $this> */
    public function homeroomTeacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class, 'homeroom_teacher_id');
    }

    /** @return HasMany<StudentClassHistory, $this> */
    public function studentClassHistories(): HasMany
    {
        return $this->hasMany(StudentClassHistory::class);
    }

    /** @return BelongsToMany<Student, $this, Pivot, 'pivot'> */
    public function students(): BelongsToMany
    {
        return $this->belongsToMany(Student::class, 'student_class_histories')
            ->withPivot(['school_id', 'academic_year_id', 'enrolled_on', 'notes'])
            ->withTimestamps();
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
}
