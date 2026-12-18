<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

class CartContents
{
    public function fromSession(array $cart, array $assemblyChoices = [], array $productChoices = []): Collection
    {
        if ($cart === []) {
            return collect();
        }

        $products = Product::query()
            ->where('is_active', true)
            ->whereIn('id', array_keys($cart))
            ->get()
            ->keyBy('id');

        return collect($cart)->map(function (int $quantity, int $productId) use ($products, $assemblyChoices, $productChoices) {
            $product = $products->get($productId);

            if (! $product) {
                return null;
            }

            $assembly = (bool) ($assemblyChoices[$productId] ?? false) && $product->assembly_available;
            $unitPrice = $product->price + ($assembly ? $product->assembly_price : 0);

            return [
                'id' => $product->id,
                'slug' => $product->slug,
                'name' => $product->name,
                'image' => $product->image_path,
                'price' => $unitPrice,
                'product_price' => $product->price,
                'assembly' => $assembly,
                'assembly_price' => $assembly ? $product->assembly_price : 0,
                'options' => $productChoices[$productId] ?? [],
                'quantity' => $quantity,
                'stock' => $product->stock,
                'line_total' => $unitPrice * $quantity,
            ];
        })->filter()->values();
    }
}
