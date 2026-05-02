<?php

namespace App\Services;

use App\Models\AttributeOption;
use App\Models\Product;

class PriceCalculatorService
{
    /**
     * @param  string[]  $selectedOptionIds
     */
    public function calculate(Product $product, array $selectedOptionIds): float
    {
        $modifiersSum = AttributeOption::query()
            ->whereIn('id', $selectedOptionIds)
            ->sum('price_modifier');

        return round((float) $product->base_price + (float) $modifiersSum, 2);
    }
}
