<?php

namespace App\Http\Requests\POS;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'discount' => ['sometimes', 'numeric', 'min:0'],
            'payment_method' => ['required', 'string', 'in:cash,card,transfer'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'discount' => $this->input('discount', 0),
            'payment_method' => $this->input('payment_method', 'cash'),
        ]);
    }
}
