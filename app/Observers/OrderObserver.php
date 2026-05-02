<?php

namespace App\Observers;

use App\Models\Order;
use Illuminate\Support\Facades\Log;

class OrderObserver
{
    public function created(Order $order): void
    {
        Log::info('Order placed', [
            'order_id' => $order->id,
            'cashier_id' => $order->cashier_id,
            'total' => $order->total,
            'payment_method' => $order->payment_method,
        ]);
    }
}
