<?php

namespace App\Http\Controllers\POS;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Inertia\Inertia;
use Inertia\Response;

class ProductController extends Controller
{
    public function __construct(
        private readonly ProductRepositoryInterface $products,
    ) {}

    public function index(): Response
    {
        $payload = $this->products->getActive()->map(function (Product $product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'brand' => $product->brand,
                'description' => $product->description,
                'base_price' => (float) $product->base_price,
                'attributes' => $product->attributes->map(fn ($attr) => [
                    'id' => $attr->id,
                    'name' => $attr->name,
                    'is_required' => $attr->is_required,
                    'options' => $attr->options->map(fn ($opt) => [
                        'id' => $opt->id,
                        'label' => $opt->label,
                        'price_modifier' => (float) $opt->price_modifier,
                    ])->values()->all(),
                ])->values()->all(),
            ];
        })->values()->all();

        return Inertia::render('POS/Index', [
            'products' => $payload,
        ]);
    }
}
