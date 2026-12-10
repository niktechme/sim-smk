<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToSchool;
use Database\Factories\FieldOfExpertiseFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $school_id
 * @property string|null $code
 * @property string $name
 * @property string|null $description
 */
#[Fillable(['school_id', 'code', 'name', 'description'])]
class FieldOfExpertise extends Model
{
    /** @use HasFactory<FieldOfExpertiseFactory> */
    use Auditable, BelongsToSchool, HasFactory;

    /** @return HasMany<ExpertiseProgram, $this> */
    public function expertisePrograms(): HasMany
    {
        return $this->hasMany(ExpertiseProgram::class);
    }
}
