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
                'image' => $product->image_path,
                'alt' => $product->name,
            ]);

        return Inertia::render('Home', [
            'slides' => SiteContent::get('slides', SiteContent::defaults()['slides']),
            'products' => $products,
            'services' => [
                ['number' => '01', 'title' => 'Setup clé en main', 'image' => '/images/products/photo_2026-12-14_19-27-17.webp'],
                ['number' => '02', 'title' => 'Aménagement de bureau', 'image' => '/images/products/photo_2026-12-14_19-28-09.webp'],
                ['number' => '03', 'title' => 'Coworking et salles de travail', 'image' => '/images/products/photo_2026-12-14_19-28-05.webp'],
                ['number' => '04', 'title' => 'Fabrication sur mesure', 'image' => '/images/products/photo_2026-12-14_19-28-41.webp'],
            ],
        ]);
    }
}
