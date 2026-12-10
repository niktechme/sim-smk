<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToSchool;
use Database\Factories\WorkshopToolFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $school_id
 * @property int $workshop_id
 * @property string $code
 * @property string $name
 * @property string|null $brand
 * @property string $condition
 * @property int $quantity
 * @property int|null $purchase_year
 * @property string|null $notes
 */
#[Fillable(['school_id', 'workshop_id', 'code', 'name', 'brand', 'condition', 'quantity', 'purchase_year', 'notes'])]
class WorkshopTool extends Model
{
    /** @use HasFactory<WorkshopToolFactory> */
    use Auditable, BelongsToSchool, HasFactory;

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'purchase_year' => 'integer',
        ];
    }

    /** @return BelongsTo<Workshop, $this> */
    public function workshop(): BelongsTo
    {
        return $this->belongsTo(Workshop::class);
    }

    /** @return HasMany<ToolLoan, $this> */
    public function loans(): HasMany
    {
        return $this->hasMany(ToolLoan::class);
    }
}
