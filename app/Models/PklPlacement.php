<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToSchool;
use Database\Factories\PklPlacementFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $school_id
 * @property int $student_id
 * @property int $industry_id
 * @property int|null $partnership_id
 * @property int|null $school_supervisor_teacher_id
 * @property int $academic_year_id
 * @property int|null $semester_id
 * @property string|null $industry_supervisor_name
 * @property string|null $industry_supervisor_phone
 * @property Carbon|null $starts_on
 * @property Carbon|null $ends_on
 * @property string $status
 * @property string|null $notes
 */
#[Fillable(['school_id', 'student_id', 'industry_id', 'partnership_id', 'school_supervisor_teacher_id', 'academic_year_id', 'semester_id', 'industry_supervisor_name', 'industry_supervisor_phone', 'starts_on', 'ends_on', 'status', 'notes'])]
class PklPlacement extends Model
{
    /** @use HasFactory<PklPlacementFactory> */
    use Auditable, BelongsToSchool, HasFactory;

    protected function casts(): array
    {
        return [
            'starts_on' => 'date',
            'ends_on' => 'date',
        ];
    }

    /** @return BelongsTo<Student, $this> */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /** @return BelongsTo<Industry, $this> */
    public function industry(): BelongsTo
    {
        return $this->belongsTo(Industry::class);
    }

    /** @return BelongsTo<Partnership, $this> */
    public function partnership(): BelongsTo
    {
        return $this->belongsTo(Partnership::class);
    }

    /** @return BelongsTo<Teacher, $this> */
    public function schoolSupervisorTeacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class, 'school_supervisor_teacher_id');
    }

    /** @return BelongsTo<AcademicYear, $this> */
    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    /** @return BelongsTo<Semester, $this> */
    public function semester(): BelongsTo
    {
        return $this->belongsTo(Semester::class);
    }

    /** @return HasMany<PklJournal, $this> */
    public function journals(): HasMany
    {
        return $this->hasMany(PklJournal::class);
    }

    /** @return HasMany<MonitoringVisit, $this> */
    public function monitoringVisits(): HasMany
    {
        return $this->hasMany(MonitoringVisit::class);
    }

    /** @return HasMany<PklAssessment, $this> */
    public function assessments(): HasMany
    {
        return $this->hasMany(PklAssessment::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'berlangsung' => 'Berlangsung',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
            default => 'Persiapan',
        };
    }
}
