<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToSchool;
use Database\Factories\GraduateTracerFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $school_id
 * @property int $student_id
 * @property int $graduation_year
 * @property string $employment_status
 * @property string|null $employer_name
 * @property string|null $study_institution
 * @property string|null $salary_range
 * @property string|null $notes
 * @property Carbon|null $surveyed_at
 */
#[Fillable(['school_id', 'student_id', 'graduation_year', 'employment_status', 'employer_name', 'study_institution', 'salary_range', 'notes', 'surveyed_at'])]
class GraduateTracer extends Model
{
    /** @use HasFactory<GraduateTracerFactory> */
    use Auditable, BelongsToSchool, HasFactory;

    protected function casts(): array
    {
        return [
            'graduation_year' => 'integer',
            'surveyed_at' => 'date',
        ];
    }

    /** @return BelongsTo<Student, $this> */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function getEmploymentStatusLabelAttribute(): string
    {
        return match ($this->employment_status) {
            'bekerja' => 'Bekerja',
            'kuliah' => 'Melanjutkan Studi',
            'wiraswasta' => 'Berwirausaha',
            default => 'Belum Bekerja',
        };
    }
}
