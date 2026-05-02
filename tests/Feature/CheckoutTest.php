<?php

use App\Enums\OrderStatus;
use App\Models\AttributeOption;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\User;
use App\Services\PriceCalculatorService;

test('checkout creates order with correct price and saves selected options', function () {
    $cashier = User::factory()->create();

    $product = Product::factory()->create([
        'is_active' => true,
        'base_price' => 10.00,
    ]);

    $attribute = ProductAttribute::query()->create([
        'product_id' => $product->id,
        'name' => 'الحجم',
        'is_required' => true,
    ]);

    $option = AttributeOption::query()->create([
        'attribute_id' => $attribute->id,
        'label' => '500ml',
        'price_modifier' => 5.00,
    ]);

    $calculator = app(PriceCalculatorService::class);
    $computedPrice = $calculator->calculate($product, [$option->id]);
    expect($computedPrice)->toEqual(15.00);

    $this->actingAs($cashier);

    $this->post(route('cart.add'), [
        'product_id' => $product->id,
        'selected_option_ids' => [$option->id],
        'quantity' => 1,
    ])->assertRedirect();

    $response = $this->post(route('orders.store'), [
        'discount' => 0,
        'payment_method' => 'cash',
    ]);

    $order = Order::query()->firstOrFail();

    $response->assertRedirect(route('orders.receipt', ['order' => $order->id], absolute: false));

    expect($order->status->value)->toBe(OrderStatus::Completed->value);

    $orderItem = OrderItem::query()->where('order_id', $order->id)->firstOrFail();

    $this->assertDatabaseHas('order_item_options', [
        'order_item_id' => $orderItem->id,
        'attribute_option_id' => $option->id,
    ]);

    expect((float) $orderItem->line_total)->toEqual(15.00);
    expect((float) $order->total)->toEqual(15.00);
});
