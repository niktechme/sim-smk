<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToSchool;
use Database\Factories\TefaProductFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $school_id
 * @property int|null $expertise_concentration_id
 * @property string $code
 * @property string $name
 * @property string $type
 * @property string|null $description
 * @property string $price
 * @property string|null $unit
 * @property string|null $photo_path
 * @property bool $is_active
 */
#[Fillable(['school_id', 'expertise_concentration_id', 'code', 'name', 'type', 'description', 'price', 'unit', 'photo_path', 'is_active'])]
class TefaProduct extends Model
{
    /** @use HasFactory<TefaProductFactory> */
    use Auditable, BelongsToSchool, HasFactory;

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    /** @return BelongsTo<ExpertiseConcentration, $this> */
    public function expertiseConcentration(): BelongsTo
    {
        return $this->belongsTo(ExpertiseConcentration::class);
    }

    /** @return HasMany<TefaOrderItem, $this> */
    public function orderItems(): HasMany
    {
        return $this->hasMany(TefaOrderItem::class);
    }
}
