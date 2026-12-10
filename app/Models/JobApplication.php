<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToSchool;
use Database\Factories\JobApplicationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $school_id
 * @property int $job_vacancy_id
 * @property int|null $student_id
 * @property string $applicant_name
 * @property string|null $applicant_email
 * @property string|null $applicant_phone
 * @property string $status
 * @property string|null $notes
 * @property Carbon|null $applied_at
 */
#[Fillable(['school_id', 'job_vacancy_id', 'student_id', 'applicant_name', 'applicant_email', 'applicant_phone', 'status', 'notes', 'applied_at'])]
class JobApplication extends Model
{
    /** @use HasFactory<JobApplicationFactory> */
    use Auditable, BelongsToSchool, HasFactory;

    protected function casts(): array
    {
        return [
            'applied_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<JobVacancy, $this> */
    public function vacancy(): BelongsTo
    {
        return $this->belongsTo(JobVacancy::class, 'job_vacancy_id');
    }

    /** @return BelongsTo<Student, $this> */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'diproses' => 'Diproses',
            'diterima' => 'Diterima',
            'ditolak' => 'Ditolak',
            'ditempatkan' => 'Ditempatkan',
            default => 'Baru',
        };
    }
}
