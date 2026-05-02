<?php

namespace App\Services;

use App\Models\AttributeOption;
use App\Models\Product;
use Illuminate\Validation\ValidationException;

class CartService
{
    private const string SESSION_KEY = 'pos_cart';

    public function __construct(
        private readonly PriceCalculatorService $calculator,
    ) {}

    /**
     * @param  string[]  $selectedOptionIds
     */
    public function add(string $productId, array $selectedOptionIds, int $qty): void
    {
        if ($qty < 1) {
            throw ValidationException::withMessages(['quantity' => ['Quantity must be at least 1.']]);
        }

        $this->assertProductActive($productId);

        $key = $this->itemKey($productId, $selectedOptionIds);
        $cart = $this->raw();
        $cart[$key] = [
            'product_id' => $productId,
            'selected_option_ids' => $selectedOptionIds,
            'quantity' => ($cart[$key]['quantity'] ?? 0) + $qty,
        ];
        session()->put(self::SESSION_KEY, $cart);
    }

    public function remove(string $key): void
    {
        $cart = $this->raw();
        unset($cart[$key]);
        session()->put(self::SESSION_KEY, $cart);
    }

    public function update(string $key, int $qty): void
    {
        if ($qty < 1) {
            $this->remove($key);

            return;
        }

        $cart = $this->raw();
        if (isset($cart[$key])) {
            $cart[$key]['quantity'] = $qty;
            session()->put(self::SESSION_KEY, $cart);
        }
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    /**
     * @return array<string, array{product_id: string, selected_option_ids: string[], quantity: int}>
     */
    public function raw(): array
    {
        return session(self::SESSION_KEY, []);
    }

    /**
     * @return array{lines: list<array<string, mixed>>, subtotal: float}
     */
    public function get(): array
    {
        $lines = [];
        $subtotal = 0.0;

        foreach ($this->raw() as $key => $entry) {
            try {
                $product = Product::query()
                    ->where('is_active', true)
                    ->with('attributes.options')
                    ->findOrFail($entry['product_id']);
            } catch (\Illuminate\Database\Eloquent\ModelNotFoundException) {
                continue;
            }

            $selectedOptionIds = $entry['selected_option_ids'];
            $quantity = (int) $entry['quantity'];

            $unit = $this->calculator->calculate($product, $selectedOptionIds);
            $line = round($unit * $quantity, 2);
            $subtotal += $line;

            $options = AttributeOption::query()
                ->with('attribute')
                ->whereIn('id', $selectedOptionIds)
                ->get()
                ->map(fn ($opt) => [
                    'id' => $opt->id,
                    'label' => $opt->label,
                    'price_modifier' => (float) $opt->price_modifier,
                    'attribute_name' => $opt->attribute->name,
                ])->values()->all();

            $lines[] = [
                'key' => $key,
                'product_id' => $product->id,
                'product_name' => $product->name,
                'product_brand' => $product->brand,
                'selected_option_ids' => $selectedOptionIds,
                'selected_options' => $options,
                'quantity' => $quantity,
                'unit_price' => $unit,
                'line_total' => $line,
            ];
        }

        return [
            'lines' => $lines,
            'subtotal' => round($subtotal, 2),
        ];
    }

    public function total(): float
    {
        return $this->get()['subtotal'];
    }

    private function itemKey(string $productId, array $selectedOptionIds): string
    {
        sort($selectedOptionIds);

        return md5($productId.'|'.implode(',', $selectedOptionIds));
    }

    private function assertProductActive(string $productId): void
    {
        $exists = Product::query()
            ->where('is_active', true)
            ->whereKey($productId)
            ->exists();

        if (! $exists) {
            throw ValidationException::withMessages(['product_id' => ['Product not found or inactive.']]);
        }
    }
}
