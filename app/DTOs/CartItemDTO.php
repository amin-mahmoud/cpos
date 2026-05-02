<?php

namespace App\DTOs;

readonly class CartItemDTO
{
    /**
     * @param  string[]  $selectedOptionIds
     */
    public function __construct(
        public string $productId,
        public array $selectedOptionIds,
        public int $quantity,
        public string $unitPrice,
    ) {}
}
