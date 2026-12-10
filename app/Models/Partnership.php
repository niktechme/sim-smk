<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToSchool;
use Database\Factories\PartnershipFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $school_id
 * @property int $industry_id
 * @property string|null $agreement_number
 * @property string $title
 * @property Carbon|null $starts_on
 * @property Carbon|null $ends_on
 * @property string|null $document_path
 * @property string|null $notes
 * @property bool $is_active
 */
#[Fillable(['school_id', 'industry_id', 'agreement_number', 'title', 'starts_on', 'ends_on', 'document_path', 'notes', 'is_active'])]
class Partnership extends Model
{
    /** @use HasFactory<PartnershipFactory> */
    use Auditable, BelongsToSchool, HasFactory;

    protected function casts(): array
    {
        return [
            'starts_on' => 'date',
            'ends_on' => 'date',
            'is_active' => 'boolean',
        ];
    }

    /** @return BelongsTo<Industry, $this> */
    public function industry(): BelongsTo
    {
        return $this->belongsTo(Industry::class);
    }

    /** @return HasMany<PklPlacement, $this> */
    public function pklPlacements(): HasMany
    {
        return $this->hasMany(PklPlacement::class);
    }

    public function getIsExpiringSoonAttribute(): bool
    {
        return $this->ends_on !== null
            && $this->ends_on->isAfter(now())
            && $this->ends_on->isBefore(now()->addDays(30));
    }

    public function getIsExpiredAttribute(): bool
    {
        return $this->ends_on !== null && $this->ends_on->isBefore(now()->toDateString());
    }
}
