<?php

namespace App\DTOs;

readonly class PlaceOrderDTO
{
    /**
     * @param  CartItemDTO[]  $items
     */
    public function __construct(
        public string $cashierId,
        public array $items,
        public float $discount,
        public string $paymentMethod,
    ) {}
}
