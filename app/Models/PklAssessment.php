<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToSchool;
use Database\Factories\PklAssessmentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $school_id
 * @property int $pkl_placement_id
 * @property string $assessor_type
 * @property string|null $assessor_name
 * @property array<int, array{komponen: string, nilai: float|string}>|null $component_scores
 * @property string|null $overall_score
 * @property string|null $notes
 * @property Carbon|null $assessed_at
 */
#[Fillable(['school_id', 'pkl_placement_id', 'assessor_type', 'assessor_name', 'component_scores', 'overall_score', 'notes', 'assessed_at'])]
class PklAssessment extends Model
{
    /** @use HasFactory<PklAssessmentFactory> */
    use Auditable, BelongsToSchool, HasFactory;

    protected function casts(): array
    {
        return [
            'component_scores' => 'array',
            'overall_score' => 'decimal:2',
            'assessed_at' => 'date',
        ];
    }

    /** @return BelongsTo<PklPlacement, $this> */
    public function placement(): BelongsTo
    {
        return $this->belongsTo(PklPlacement::class, 'pkl_placement_id');
    }

    public function getAssessorTypeLabelAttribute(): string
    {
        return $this->assessor_type === 'industri' ? 'Industri' : 'Sekolah';
    }
}
