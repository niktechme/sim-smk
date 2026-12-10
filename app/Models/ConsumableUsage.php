<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToSchool;
use Database\Factories\ConsumableUsageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

/**
 * @property int $id
 * @property int $school_id
 * @property int $consumable_material_id
 * @property int|null $class_group_id
 * @property string $quantity_used
 * @property Carbon|null $used_at
 * @property string|null $used_by_name
 * @property string|null $notes
 */
#[Fillable(['school_id', 'consumable_material_id', 'class_group_id', 'quantity_used', 'used_at', 'used_by_name', 'notes'])]
class ConsumableUsage extends Model
{
    /** @use HasFactory<ConsumableUsageFactory> */
    use Auditable, BelongsToSchool, HasFactory;

    protected static function booted(): void
    {
        static::creating(function (ConsumableUsage $usage) {
            $material = $usage->material()->first();

            if ($material === null) {
                return;
            }

            if ((float) $usage->quantity_used > (float) $material->stock) {
                throw ValidationException::withMessages([
                    'quantity_used' => 'Jumlah pemakaian melebihi stok bahan yang tersedia.',
                ]);
            }

            $material->decrement('stock', (float) $usage->quantity_used);
        });

        static::updating(function (ConsumableUsage $usage) {
            if (! $usage->isDirty('quantity_used')) {
                return;
            }

            $material = $usage->material()->first();

            if ($material === null) {
                return;
            }

            $difference = (float) $usage->quantity_used - (float) $usage->getOriginal('quantity_used');

            if ((float) $material->stock < $difference) {
                throw ValidationException::withMessages([
                    'quantity_used' => 'Jumlah pemakaian melebihi stok bahan yang tersedia.',
                ]);
            }

            $difference >= 0
                ? $material->decrement('stock', $difference)
                : $material->increment('stock', abs($difference));
        });

        static::deleting(function (ConsumableUsage $usage) {
            $material = $usage->material()->first();

            $material?->increment('stock', (float) $usage->quantity_used);
        });
    }

    protected function casts(): array
    {
        return [
            'quantity_used' => 'decimal:2',
            'used_at' => 'date',
        ];
    }

    /** @return BelongsTo<ConsumableMaterial, $this> */
    public function material(): BelongsTo
    {
        return $this->belongsTo(ConsumableMaterial::class, 'consumable_material_id');
    }

    /** @return BelongsTo<ClassGroup, $this> */
    public function classGroup(): BelongsTo
    {
        return $this->belongsTo(ClassGroup::class);
    }
}
