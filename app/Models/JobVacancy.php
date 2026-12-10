<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToSchool;
use Database\Factories\JobVacancyFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $school_id
 * @property int|null $industry_id
 * @property string $title
 * @property string|null $description
 * @property string|null $requirements
 * @property string|null $location
 * @property string|null $employment_type
 * @property Carbon|null $application_deadline
 * @property bool $is_published
 */
#[Fillable(['school_id', 'industry_id', 'title', 'description', 'requirements', 'location', 'employment_type', 'application_deadline', 'is_published'])]
class JobVacancy extends Model
{
    /** @use HasFactory<JobVacancyFactory> */
    use Auditable, BelongsToSchool, HasFactory;

    protected function casts(): array
    {
        return [
            'application_deadline' => 'date',
            'is_published' => 'boolean',
        ];
    }

    /** @return BelongsTo<Industry, $this> */
    public function industry(): BelongsTo
    {
        return $this->belongsTo(Industry::class);
    }

    /** @return HasMany<JobApplication, $this> */
    public function applications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }
}
