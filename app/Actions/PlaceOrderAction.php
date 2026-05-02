<?php

namespace App\Actions;

use App\DTOs\PlaceOrderDTO;
use App\Enums\OrderStatus;
use App\Models\Order;

class PlaceOrderAction
{
    public function __invoke(
        PlaceOrderDTO $dto,
        string $subtotal,
        string $discount,
        string $total,
    ): Order {
        return Order::query()->create([
            'cashier_id' => $dto->cashierId,
            'status' => OrderStatus::Completed,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'total' => $total,
            'payment_method' => $dto->paymentMethod,
            'paid_at' => now(),
        ]);
    }
}
