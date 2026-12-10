<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToSchool;
use Database\Factories\TefaOrderFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $school_id
 * @property string $code
 * @property string $customer_name
 * @property string|null $customer_phone
 * @property string $customer_type
 * @property Carbon|null $order_date
 * @property Carbon|null $due_date
 * @property string $status
 * @property string $total_amount
 * @property string|null $notes
 */
#[Fillable(['school_id', 'code', 'customer_name', 'customer_phone', 'customer_type', 'order_date', 'due_date', 'status', 'total_amount', 'notes'])]
class TefaOrder extends Model
{
    /** @use HasFactory<TefaOrderFactory> */
    use Auditable, BelongsToSchool, HasFactory;

    protected function casts(): array
    {
        return [
            'order_date' => 'date',
            'due_date' => 'date',
            'total_amount' => 'decimal:2',
        ];
    }

    /** @return HasMany<TefaOrderItem, $this> */
    public function items(): HasMany
    {
        return $this->hasMany(TefaOrderItem::class);
    }

    /** @return HasMany<ProductionAssignment, $this> */
    public function productionAssignments(): HasMany
    {
        return $this->hasMany(ProductionAssignment::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'produksi' => 'Produksi',
            'selesai' => 'Selesai',
            'diserahkan' => 'Diserahkan',
            'dibatalkan' => 'Dibatalkan',
            default => 'Baru',
        };
    }
}
