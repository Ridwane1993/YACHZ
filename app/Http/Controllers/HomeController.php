<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\SiteContent;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __invoke(): Response
    {
        $products = Product::query()
            ->with('category')
            ->where('is_active', true)
            ->orderByDesc('is_featured')
            ->orderBy('name')
            ->limit(3)
            ->get()
            ->map(fn (Product $product) => [
                'name' => $product->name,
                'slug' => $product->slug,
                'category' => $product->category->name,
                'price' => $product->price,
                'image' => $product->image_path,
                'alt' => $product->name,
            ]);

        return Inertia::render('Home', [
            'slides' => SiteContent::get('slides', SiteContent::defaults()['slides']),
            'products' => $products,
        ]);
    }
}
