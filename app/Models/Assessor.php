<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToSchool;
use Database\Factories\AssessorFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $school_id
 * @property string $name
 * @property string $type
 * @property string|null $organization
 * @property string|null $phone
 * @property string|null $email
 * @property string|null $expertise
 */
#[Fillable(['school_id', 'name', 'type', 'organization', 'phone', 'email', 'expertise'])]
class Assessor extends Model
{
    /** @use HasFactory<AssessorFactory> */
    use Auditable, BelongsToSchool, HasFactory;

    /** @return HasMany<CompetencyTestParticipant, $this> */
    public function participants(): HasMany
    {
        return $this->hasMany(CompetencyTestParticipant::class);
    }

    public function getTypeLabelAttribute(): string
    {
        return $this->type === 'eksternal' ? 'Eksternal' : 'Internal';
    }
}
