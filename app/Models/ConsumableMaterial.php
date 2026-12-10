<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToSchool;
use Database\Factories\ConsumableMaterialFactory;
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
 * @property string|null $unit
 * @property string $stock
 * @property string|null $minimum_stock
 */
#[Fillable(['school_id', 'workshop_id', 'code', 'name', 'unit', 'stock', 'minimum_stock'])]
class ConsumableMaterial extends Model
{
    /** @use HasFactory<ConsumableMaterialFactory> */
    use Auditable, BelongsToSchool, HasFactory;

    protected function casts(): array
    {
        return [
            'stock' => 'decimal:2',
            'minimum_stock' => 'decimal:2',
        ];
    }

    /** @return BelongsTo<Workshop, $this> */
    public function workshop(): BelongsTo
    {
        return $this->belongsTo(Workshop::class);
    }

    /** @return HasMany<ConsumableUsage, $this> */
    public function usages(): HasMany
    {
        return $this->hasMany(ConsumableUsage::class);
    }

    public function getIsLowStockAttribute(): bool
    {
        return $this->minimum_stock !== null && (float) $this->stock <= (float) $this->minimum_stock;
    }
}
