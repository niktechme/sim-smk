<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToSchool;
use Database\Factories\ExpertiseConcentrationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $school_id
 * @property int $expertise_program_id
 * @property string|null $code
 * @property string $name
 * @property string|null $description
 */
#[Fillable(['school_id', 'expertise_program_id', 'code', 'name', 'description'])]
class ExpertiseConcentration extends Model
{
    /** @use HasFactory<ExpertiseConcentrationFactory> */
    use Auditable, BelongsToSchool, HasFactory;

    /** @return BelongsTo<ExpertiseProgram, $this> */
    public function expertiseProgram(): BelongsTo
    {
        return $this->belongsTo(ExpertiseProgram::class);
    }

    /** @return HasMany<ClassGroup, $this> */
    public function classGroups(): HasMany
    {
        return $this->hasMany(ClassGroup::class);
    }

    /** @return HasMany<Teacher, $this> */
    public function teachers(): HasMany
    {
        return $this->hasMany(Teacher::class);
    }

    /** @return HasMany<Subject, $this> */
    public function subjects(): HasMany
    {
        return $this->hasMany(Subject::class);
    }
}
