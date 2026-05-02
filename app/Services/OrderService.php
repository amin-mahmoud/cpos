<?php

namespace App\Services;

use App\Actions\ApplyDiscountAction;
use App\Actions\PlaceOrderAction;
use App\DTOs\CartItemDTO;
use App\DTOs\PlaceOrderDTO;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderItemOption;
use App\Models\AttributeOption;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function __construct(
        private readonly CartService $cart,
        private readonly PriceCalculatorService $calculator,
        private readonly PlaceOrderAction $placeOrderAction,
        private readonly ApplyDiscountAction $applyDiscountAction,
    ) {}

    public function checkout(
        User $cashier,
        float $discount,
        string $paymentMethod,
    ): Order {
        return DB::transaction(function () use ($cashier, $discount, $paymentMethod): Order {
            $raw = $this->cart->raw();

            if ($raw === []) {
                throw ValidationException::withMessages(['cart' => ['Your cart is empty.']]);
            }

            $itemDtos = [];
            $subtotal = 0.0;

            foreach ($raw as $entry) {
                $product = Product::query()
                    ->where('is_active', true)
                    ->lockForUpdate()
                    ->find($entry['product_id']);

                if (! $product) {
                    throw ValidationException::withMessages(['cart' => ['One or more items are no longer available.']]);
                }

                $qty = (int) $entry['quantity'];
                $selectedOptionIds = $entry['selected_option_ids'];

                $unit = $this->calculator->calculate($product, $selectedOptionIds);
                $line = round($unit * $qty, 2);
                $subtotal += $line;

                $itemDtos[] = new CartItemDTO(
                    productId: $product->id,
                    selectedOptionIds: $selectedOptionIds,
                    quantity: $qty,
                    unitPrice: (string) $unit,
                );
            }

            $subtotal = round($subtotal, 2);
            $discounts = ($this->applyDiscountAction)($subtotal, $discount);

            $dto = new PlaceOrderDTO(
                cashierId: $cashier->id,
                items: $itemDtos,
                discount: $discount,
                paymentMethod: $paymentMethod,
            );

            $order = ($this->placeOrderAction)(
                $dto,
                (string) $subtotal,
                (string) $discounts['discount'],
                (string) $discounts['total'],
            );

            foreach ($itemDtos as $item) {
                $lineTotal = round((float) $item->unitPrice * $item->quantity, 2);

                $orderItem = OrderItem::query()->create([
                    'order_id' => $order->id,
                    'product_id' => $item->productId,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unitPrice,
                    'line_total' => $lineTotal,
                ]);

                $options = AttributeOption::query()
                    ->whereIn('id', $item->selectedOptionIds)
                    ->get();

                foreach ($options as $opt) {
                    OrderItemOption::query()->create([
                        'order_item_id' => $orderItem->id,
                        'attribute_option_id' => $opt->id,
                        'price_modifier' => $opt->price_modifier,
                    ]);
                }
            }

            $this->cart->clear();

            return $order->fresh(['items.options.attributeOption', 'items.product', 'cashier']);
        });
    }
}
