<?php

namespace Database\Factories;

use App\Models\TefaOrder;
use App\Models\TefaOrderItem;
use App\Models\TefaProduct;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TefaOrderItem>
 */
class TefaOrderItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_id' => null,
            'tefa_order_id' => TefaOrder::factory(),
            'tefa_product_id' => TefaProduct::factory(),
            'quantity' => 1,
            'unit_price' => '0.00',
            'subtotal' => '0.00',
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (TefaOrderItem $item) {
            $item->school_id = $item->order->school_id;
        });
    }
}
