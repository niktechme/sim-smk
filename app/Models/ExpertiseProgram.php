<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToSchool;
use Database\Factories\ExpertiseProgramFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $school_id
 * @property int $field_of_expertise_id
 * @property string|null $code
 * @property string $name
 * @property string|null $description
 */
#[Fillable(['school_id', 'field_of_expertise_id', 'code', 'name', 'description'])]
class ExpertiseProgram extends Model
{
    /** @use HasFactory<ExpertiseProgramFactory> */
    use Auditable, BelongsToSchool, HasFactory;

    /** @return BelongsTo<FieldOfExpertise, $this> */
    public function fieldOfExpertise(): BelongsTo
    {
        return $this->belongsTo(FieldOfExpertise::class);
    }

    /** @return HasMany<ExpertiseConcentration, $this> */
    public function expertiseConcentrations(): HasMany
    {
        return $this->hasMany(ExpertiseConcentration::class);
    }
}
