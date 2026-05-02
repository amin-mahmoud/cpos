<?php

namespace App\Repositories;

use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Collection;

class EloquentProductRepository implements ProductRepositoryInterface
{
    public function getActive(): Collection
    {
        return Product::query()
            ->where('is_active', true)
            ->with(['attributes.options'])
            ->orderBy('name')
            ->get();
    }

    public function findWithAttributes(string $id): Product
    {
        $product = Product::query()
            ->where('is_active', true)
            ->with(['attributes.options'])
            ->find($id);

        if (! $product) {
            throw (new ModelNotFoundException)->setModel(Product::class, [$id]);
        }

        return $product;
    }
}
