<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToSchool;
use Database\Factories\CocurricularAssessmentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $school_id
 * @property int $student_id
 * @property int $cocurricular_dimension_id
 * @property int $academic_year_id
 * @property int|null $semester_id
 * @property string|null $predicate
 * @property string|null $score
 * @property string|null $notes
 * @property Carbon|null $assessed_at
 */
#[Fillable(['school_id', 'student_id', 'cocurricular_dimension_id', 'academic_year_id', 'semester_id', 'predicate', 'score', 'notes', 'assessed_at'])]
class CocurricularAssessment extends Model
{
    /** @use HasFactory<CocurricularAssessmentFactory> */
    use Auditable, BelongsToSchool, HasFactory;

    protected function casts(): array
    {
        return [
            'score' => 'decimal:2',
            'assessed_at' => 'date',
        ];
    }

    /** @return BelongsTo<Student, $this> */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /** @return BelongsTo<CocurricularDimension, $this> */
    public function dimension(): BelongsTo
    {
        return $this->belongsTo(CocurricularDimension::class, 'cocurricular_dimension_id');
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
}
