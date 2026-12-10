<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToSchool;
use Database\Factories\TefaOrderItemFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

/**
 * @property int $id
 * @property int $school_id
 * @property int $tefa_order_id
 * @property int $tefa_product_id
 * @property int $quantity
 * @property string $unit_price
 * @property string $subtotal
 */
#[Fillable(['school_id', 'tefa_order_id', 'tefa_product_id', 'quantity', 'unit_price', 'subtotal'])]
class TefaOrderItem extends Model
{
    /** @use HasFactory<TefaOrderItemFactory> */
    use Auditable, BelongsToSchool, HasFactory;

    protected static function booted(): void
    {
        static::saving(function (TefaOrderItem $item) {
            if ((float) $item->unit_price <= 0) {
                $item->unit_price = TefaProduct::query()->whereKey($item->tefa_product_id)->value('price') ?? '0';
            }

            $item->subtotal = (string) ((int) $item->quantity * (float) $item->unit_price);
        });

        static::saved(function (TefaOrderItem $item) {
            static::recalculateOrderTotal((int) $item->tefa_order_id);
        });

        static::deleted(function (TefaOrderItem $item) {
            static::recalculateOrderTotal((int) $item->tefa_order_id);
        });
    }

    protected static function recalculateOrderTotal(int $orderId): void
    {
        $total = DB::table('tefa_order_items')
            ->where('tefa_order_id', $orderId)
            ->sum('subtotal');

        DB::table('tefa_orders')
            ->where('id', $orderId)
            ->update(['total_amount' => $total]);
    }

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'decimal:2',
            'subtotal' => 'decimal:2',
        ];
    }

    /** @return BelongsTo<TefaOrder, $this> */
    public function order(): BelongsTo
    {
        return $this->belongsTo(TefaOrder::class, 'tefa_order_id');
    }

    /** @return BelongsTo<TefaProduct, $this> */
    public function product(): BelongsTo
    {
        return $this->belongsTo(TefaProduct::class, 'tefa_product_id');
    }
}
