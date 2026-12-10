<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToSchool;
use Database\Factories\CompetencyTestParticipantFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $school_id
 * @property int $competency_test_id
 * @property int $student_id
 * @property int|null $assessor_id
 * @property string $result_status
 * @property string|null $score
 * @property string|null $certificate_number
 * @property string|null $certificate_path
 * @property string|null $notes
 */
#[Fillable(['school_id', 'competency_test_id', 'student_id', 'assessor_id', 'result_status', 'score', 'certificate_number', 'certificate_path', 'notes'])]
class CompetencyTestParticipant extends Model
{
    /** @use HasFactory<CompetencyTestParticipantFactory> */
    use Auditable, BelongsToSchool, HasFactory;

    protected function casts(): array
    {
        return [
            'score' => 'decimal:2',
        ];
    }

    /** @return BelongsTo<CompetencyTest, $this> */
    public function competencyTest(): BelongsTo
    {
        return $this->belongsTo(CompetencyTest::class);
    }

    /** @return BelongsTo<Student, $this> */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /** @return BelongsTo<Assessor, $this> */
    public function assessor(): BelongsTo
    {
        return $this->belongsTo(Assessor::class);
    }

    public function getResultStatusLabelAttribute(): string
    {
        return match ($this->result_status) {
            'lulus' => 'Lulus',
            'tidak_lulus' => 'Tidak Lulus',
            default => 'Belum Uji',
        };
    }
}
