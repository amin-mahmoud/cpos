<?php

namespace App\Http\Requests\POS;

use App\Models\AttributeOption;
use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;

class AddToCartRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_id' => [
                'required',
                'uuid',
                function (string $_attribute, mixed $value, \Closure $fail): void {
                    if (! Product::query()->where('is_active', true)->whereKey($value)->exists()) {
                        $fail('The selected product is invalid or inactive.');
                    }
                },
            ],
            'selected_option_ids' => ['present', 'array'],
            'selected_option_ids.*' => [
                'uuid',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $productId = $this->input('product_id');
                    $exists = AttributeOption::query()
                        ->whereKey($value)
                        ->whereHas('attribute', fn ($q) => $q->where('product_id', $productId))
                        ->exists();

                    if (! $exists) {
                        $fail('One or more selected options are invalid.');
                    }
                },
            ],
            'quantity' => ['required', 'integer', 'min:1'],
        ];
    }
}
