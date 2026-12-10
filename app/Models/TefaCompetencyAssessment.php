<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToSchool;
use Database\Factories\TefaCompetencyAssessmentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $school_id
 * @property int $production_assignment_id
 * @property int $student_id
 * @property string $competency_name
 * @property string|null $score
 * @property string|null $notes
 * @property Carbon|null $assessed_at
 */
#[Fillable(['school_id', 'production_assignment_id', 'student_id', 'competency_name', 'score', 'notes', 'assessed_at'])]
class TefaCompetencyAssessment extends Model
{
    /** @use HasFactory<TefaCompetencyAssessmentFactory> */
    use Auditable, BelongsToSchool, HasFactory;

    protected function casts(): array
    {
        return [
            'score' => 'decimal:2',
            'assessed_at' => 'date',
        ];
    }

    /** @return BelongsTo<ProductionAssignment, $this> */
    public function productionAssignment(): BelongsTo
    {
        return $this->belongsTo(ProductionAssignment::class);
    }

    /** @return BelongsTo<Student, $this> */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
