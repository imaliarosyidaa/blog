<?php

use App\Models\Order;
use App\Models\OrderItem;

it('recalculates the order total from its line items', function () {
    $order = Order::factory()->create(['total' => 0]);

    OrderItem::factory()->for($order)->create(['quantity' => 2, 'price' => 10]);
    OrderItem::factory()->for($order)->create(['quantity' => 3, 'price' => 5]);

    $order->recalculateTotal();

    expect((float) $order->fresh()->total)->toBe(35.0);
});

it('casts order totals to a decimal string', function () {
    $order = Order::factory()->create(['total' => 12.5]);

    expect($order->fresh()->total)->toBe('12.50');
});
