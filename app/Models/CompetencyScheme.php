<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToSchool;
use Database\Factories\CompetencySchemeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $school_id
 * @property int|null $expertise_concentration_id
 * @property string $code
 * @property string $name
 * @property string|null $description
 */
#[Fillable(['school_id', 'expertise_concentration_id', 'code', 'name', 'description'])]
class CompetencyScheme extends Model
{
    /** @use HasFactory<CompetencySchemeFactory> */
    use Auditable, BelongsToSchool, HasFactory;

    /** @return BelongsTo<ExpertiseConcentration, $this> */
    public function expertiseConcentration(): BelongsTo
    {
        return $this->belongsTo(ExpertiseConcentration::class);
    }

    /** @return HasMany<CompetencyTest, $this> */
    public function competencyTests(): HasMany
    {
        return $this->hasMany(CompetencyTest::class);
    }
}
