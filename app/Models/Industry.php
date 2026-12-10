<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToSchool;
use Database\Factories\IndustryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $school_id
 * @property string $name
 * @property string|null $business_field
 * @property string|null $address
 * @property string|null $contact_person
 * @property string|null $phone
 * @property string|null $email
 * @property string|null $website
 * @property int|null $quota
 * @property string|null $description
 * @property bool $is_active
 */
#[Fillable(['school_id', 'name', 'business_field', 'address', 'contact_person', 'phone', 'email', 'website', 'quota', 'description', 'is_active'])]
class Industry extends Model
{
    /** @use HasFactory<IndustryFactory> */
    use Auditable, BelongsToSchool, HasFactory;

    protected function casts(): array
    {
        return [
            'quota' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /** @return HasMany<Partnership, $this> */
    public function partnerships(): HasMany
    {
        return $this->hasMany(Partnership::class);
    }

    /** @return HasMany<PklPlacement, $this> */
    public function pklPlacements(): HasMany
    {
        return $this->hasMany(PklPlacement::class);
    }

    /** @return HasMany<JobVacancy, $this> */
    public function jobVacancies(): HasMany
    {
        return $this->hasMany(JobVacancy::class);
    }
}
