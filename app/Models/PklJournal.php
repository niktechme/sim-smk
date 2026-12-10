<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToSchool;
use Database\Factories\PklJournalFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property int $school_id
 * @property int $pkl_placement_id
 * @property Carbon $journal_date
 * @property string $activities
 * @property string|null $photo_path
 * @property string|null $location_name
 * @property string|null $latitude
 * @property string|null $longitude
 * @property string $industry_validation_status
 * @property Carbon|null $industry_validated_at
 * @property string|null $industry_notes
 * @property string $school_validation_status
 * @property string|null $school_notes
 * @property string|null $validation_token
 */
#[Fillable(['school_id', 'pkl_placement_id', 'journal_date', 'activities', 'photo_path', 'location_name', 'latitude', 'longitude', 'industry_validation_status', 'industry_validated_at', 'industry_notes', 'school_validation_status', 'school_notes', 'validation_token'])]
class PklJournal extends Model
{
    /** @use HasFactory<PklJournalFactory> */
    use Auditable, BelongsToSchool, HasFactory;

    protected static function booted(): void
    {
        static::creating(function (PklJournal $journal) {
            if (blank($journal->validation_token)) {
                $journal->validation_token = Str::random(48);
            }
        });
    }

    protected function casts(): array
    {
        return [
            'journal_date' => 'date',
            'industry_validated_at' => 'datetime',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    /** @return BelongsTo<PklPlacement, $this> */
    public function placement(): BelongsTo
    {
        return $this->belongsTo(PklPlacement::class, 'pkl_placement_id');
    }

    public function validationUrl(): ?string
    {
        return $this->validation_token ? route('pkl.journals.validate', $this->validation_token) : null;
    }
}
