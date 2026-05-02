<?php

namespace App\Http\Controllers\POS;

use App\Http\Controllers\Controller;
use App\Http\Requests\POS\StoreOrderRequest;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderService $orders,
    ) {}

    public function index(Request $request): Response
    {
        $user = $request->user();

        $query = Order::query()
            ->with('cashier')
            ->withCount('items');

        if (! Gate::allows('admin')) {
            $query->where('cashier_id', $user->id);
        }

        $orders = $query->latest('paid_at')->paginate(15)->through(fn ($order) => [
            'id' => $order->id,
            'status' => $order->status->value,
            'subtotal' => (float) $order->subtotal,
            'discount' => (float) $order->discount,
            'total' => (float) $order->total,
            'payment_method' => $order->payment_method,
            'paid_at' => $order->paid_at?->toIso8601String(),
            'items_count' => $order->items_count,
            'cashier' => ['name' => $order->cashier->name],
        ]);

        return Inertia::render('POS/Orders', [
            'orders' => $orders,
        ]);
    }

    public function store(StoreOrderRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $order = $this->orders->checkout(
            cashier: $request->user(),
            discount: (float) $validated['discount'],
            paymentMethod: $validated['payment_method'],
        );

        $request->session()->flash('success', 'Sale completed.');

        return redirect()->route('orders.receipt', [$order, 'print' => 1]);
    }

    public function receipt(Order $order): Response
    {
        $user = request()->user();
        abort_unless($order->cashier_id === $user->id || Gate::allows('admin'), 403);

        $order->load(['items.options.attributeOption.attribute', 'items.product', 'cashier']);

        return Inertia::render('POS/Receipt', [
            'order' => [
                'id' => $order->id,
                'status' => $order->status->value,
                'subtotal' => (float) $order->subtotal,
                'discount' => (float) $order->discount,
                'total' => (float) $order->total,
                'payment_method' => $order->payment_method,
                'paid_at' => $order->paid_at?->toIso8601String(),
                'cashier' => ['name' => $order->cashier->name],
                'items' => $order->items->map(fn ($item) => [
                    'quantity' => $item->quantity,
                    'unit_price' => (float) $item->unit_price,
                    'line_total' => (float) $item->line_total,
                    'product' => [
                        'name' => $item->product->name,
                        'brand' => $item->product->brand,
                        'base_price' => (float) $item->product->base_price,
                    ],
                    'options' => $item->options->map(fn ($o) => [
                        'label' => $o->attributeOption->label,
                        'attribute_name' => $o->attributeOption->attribute->name,
                        'price_modifier' => (float) $o->price_modifier,
                    ])->values()->all(),
                ])->values()->all(),
            ],
        ]);
    }
}
