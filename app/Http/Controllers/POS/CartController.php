<?php

namespace App\Http\Controllers\POS;

use App\Http\Controllers\Controller;
use App\Http\Requests\POS\AddToCartRequest;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(
        private readonly CartService $cart,
    ) {}

    public function add(AddToCartRequest $request): RedirectResponse
    {
        $this->cart->add(
            $request->validated('product_id'),
            $request->validated('selected_option_ids') ?? [],
            (int) $request->validated('quantity'),
        );

        return back();
    }

    public function remove(Request $request): RedirectResponse
    {
        $request->validate(['key' => ['required', 'string']]);
        $this->cart->remove($request->input('key'));

        return back();
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'key' => ['required', 'string'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $this->cart->update($request->input('key'), (int) $request->input('quantity'));

        return back();
    }
}
