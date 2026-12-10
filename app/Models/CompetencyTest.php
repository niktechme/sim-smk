<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToSchool;
use Database\Factories\CompetencyTestFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $school_id
 * @property int $competency_scheme_id
 * @property int $academic_year_id
 * @property int|null $semester_id
 * @property Carbon|null $starts_on
 * @property Carbon|null $ends_on
 * @property string|null $location
 * @property int|null $quota
 */
#[Fillable(['school_id', 'competency_scheme_id', 'academic_year_id', 'semester_id', 'starts_on', 'ends_on', 'location', 'quota'])]
class CompetencyTest extends Model
{
    /** @use HasFactory<CompetencyTestFactory> */
    use Auditable, BelongsToSchool, HasFactory;

    protected function casts(): array
    {
        return [
            'starts_on' => 'date',
            'ends_on' => 'date',
            'quota' => 'integer',
        ];
    }

    /** @return BelongsTo<CompetencyScheme, $this> */
    public function scheme(): BelongsTo
    {
        return $this->belongsTo(CompetencyScheme::class, 'competency_scheme_id');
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

    /** @return HasMany<CompetencyTestParticipant, $this> */
    public function participants(): HasMany
    {
        return $this->hasMany(CompetencyTestParticipant::class);
    }
}
