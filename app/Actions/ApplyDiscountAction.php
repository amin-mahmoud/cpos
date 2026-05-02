<?php

namespace App\Actions;

class ApplyDiscountAction
{
    /**
     * @return array{discount: float, total: float}
     */
    public function __invoke(float $subtotal, float $discount): array
    {
        $discount = round(min(max(0, $discount), $subtotal), 2);
        $total = round($subtotal - $discount, 2);

        return [
            'discount' => $discount,
            'total' => $total,
        ];
    }
}
