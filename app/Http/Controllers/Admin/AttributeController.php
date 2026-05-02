<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAttributeRequest;
use App\Models\Product;
use App\Models\ProductAttribute;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class AttributeController extends Controller
{
    public function index(Product $product): Response
    {
        $attributes = $product->attributes()
            ->with('options')
            ->get()
            ->map(fn (ProductAttribute $attr) => [
                'id' => $attr->id,
                'name' => $attr->name,
                'is_required' => $attr->is_required,
                'options' => $attr->options->map(fn ($opt) => [
                    'id' => $opt->id,
                    'label' => $opt->label,
                    'price_modifier' => (float) $opt->price_modifier,
                ])->values()->all(),
            ]);

        return Inertia::render('Admin/Attributes/Form', [
            'product' => [
                'id' => $product->id,
                'name' => $product->name,
                'brand' => $product->brand,
            ],
            'attributes' => $attributes,
        ]);
    }

    public function store(StoreAttributeRequest $request, Product $product): RedirectResponse
    {
        $validated = $request->validated();

        $attribute = $product->attributes()->create([
            'name' => $validated['name'],
            'is_required' => $validated['is_required'] ?? true,
        ]);

        foreach ($validated['options'] as $opt) {
            $attribute->options()->create([
                'label' => $opt['label'],
                'price_modifier' => $opt['price_modifier'],
            ]);
        }

        return redirect()   
            ->route('admin.products.attributes.index', $product)
            ->with('success', 'Attribute created.');
    }

    public function destroy(Product $product, ProductAttribute $attribute): RedirectResponse
    {
        abort_unless($attribute->product_id === $product->id, 404);

        $attribute->delete();

        return redirect()
            ->route('admin.products.attributes.index', $product)
            ->with('success', 'Attribute deleted.');
    }
}
