<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\CustomerFeedback;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class CatalogController extends Controller
{
    public function index(Request $request): Response
    {
        $filters = $request->validate([
            'category' => ['nullable', 'string', 'max:80'],
            'q' => ['nullable', 'string', 'max:120'],
            'sort' => ['nullable', 'in:recommended,price-asc,price-desc,name'],
            'min_price' => ['nullable', 'integer', 'min:0', 'max:2000000000'],
            'max_price' => ['nullable', 'integer', 'min:0', 'max:2000000000'],
            'color' => ['nullable', 'string', 'max:80'],
            'size' => ['nullable', 'string', 'max:80'],
            'usage' => ['nullable', 'string', 'max:80'],
            'available' => ['nullable', 'boolean'],
        ]);

        $query = Product::query()
            ->with('category')
            ->where('is_active', true);

        if (! empty($filters['category'])) {
            $query->whereHas('category', fn ($category) => $category->where('slug', $filters['category']));
        }

        if (! empty($filters['q'])) {
            $term = $filters['q'];
            $query->where(fn ($search) => $search
                ->where('name', 'like', "%{$term}%")
                ->orWhere('short_description', 'like', "%{$term}%"));
        }

        if (filled($filters['min_price'] ?? null)) {
            $query->where('price', '>=', $filters['min_price']);
        }

        if (filled($filters['max_price'] ?? null)) {
            $query->where('price', '<=', $filters['max_price']);
        }

        if (filled($filters['color'] ?? null)) {
            $query->whereJsonContains('options->colors', $filters['color']);
        }

        if (filled($filters['size'] ?? null)) {
            $query->whereJsonContains('options->sizes', $filters['size']);
        }

        if (filled($filters['usage'] ?? null)) {
            $query->whereJsonContains('usages', $filters['usage']);
        }

        if (isset($filters['available'])) {
            $filters['available']
                ? $query->where('stock', '>', 0)
                : $query->where('stock', 0);
        }

        match ($filters['sort'] ?? 'recommended') {
            'price-asc' => $query->orderBy('price'),
            'price-desc' => $query->orderByDesc('price'),
            'name' => $query->orderBy('name'),
            default => $query->orderByDesc('is_featured')->orderBy('name'),
        };

        $facetedProducts = Product::query()->where('is_active', true)->get(['options', 'usages']);

        return Inertia::render('Catalog/Index', [
            'products' => $query->get()->map(fn (Product $product) => $this->productCard($product)),
            'categories' => Category::query()->where('is_active', true)->orderBy('sort_order')->get(['name', 'slug']),
            'facets' => [
                'colors' => $facetedProducts->flatMap(fn (Product $product) => $product->options['colors'] ?? [])->unique()->sort()->values(),
                'sizes' => $facetedProducts->flatMap(fn (Product $product) => $product->options['sizes'] ?? [])->unique()->sort()->values(),
                'usages' => $facetedProducts->flatMap(fn (Product $product) => $product->usages ?? [])->unique()->sort()->values(),
            ],
            'filters' => [
                'category' => $filters['category'] ?? '',
                'q' => $filters['q'] ?? '',
                'sort' => $filters['sort'] ?? 'recommended',
                'min_price' => $filters['min_price'] ?? '',
                'max_price' => $filters['max_price'] ?? '',
                'color' => $filters['color'] ?? '',
                'size' => $filters['size'] ?? '',
                'usage' => $filters['usage'] ?? '',
                'available' => $filters['available'] ?? '',
            ],
        ]);
    }

    public function suggestions(Request $request): JsonResponse
    {
        $data = $request->validate(['q' => ['required', 'string', 'min:2', 'max:80']]);
        $term = trim($data['q']);

        $products = Product::query()
            ->with('category')
            ->where('is_active', true)
            ->where(fn ($query) => $query
                ->where('name', 'like', "%{$term}%")
                ->orWhere('short_description', 'like', "%{$term}%"))
            ->orderByDesc('is_featured')
            ->limit(6)
            ->get();

        return response()->json($products->map(fn (Product $product) => [
            'name' => $product->name,
            'slug' => $product->slug,
            'category' => $product->category->name,
            'image' => $product->image_path,
            'price' => $product->price,
        ]));
    }

    public function show(Product $product): Response
    {
        abort_unless($product->is_active, 404);
        $product->load('category');

        $gallery = collect([$product->image_path, ...($product->gallery ?? [])])->unique()->values();
        $related = Product::query()
            ->with('category')
            ->where('is_active', true)
            ->where('category_id', $product->category_id)
            ->where('id', '<>', $product->id)
            ->limit(4)
            ->get()
            ->map(fn (Product $item) => $this->productCard($item));

        return Inertia::render('Catalog/Show', [
            'product' => [
                ...$this->productCard($product),
                'description' => $product->description,
                'gallery' => $gallery,
                'options' => $product->options ?? [],
                'usages' => $product->usages ?? [],
                'highlights' => $product->highlights ?? [],
                'dimensions' => $product->dimensions,
                'box_contents' => $product->box_contents,
                'assembly_video_url' => $product->assembly_video_url,
                'assembly_available' => $product->assembly_available,
                'assembly_price' => $product->assembly_price,
            ],
            'related' => $related,
            'reviews' => CustomerFeedback::query()
                ->where('product_id', $product->id)
                ->where('type', 'review')
                ->where('status', 'approved')
                ->latest()
                ->limit(20)
                ->get(['customer_name', 'rating', 'message', 'media', 'created_at'])
                ->map(fn (CustomerFeedback $review) => [
                    'name' => $review->customer_name,
                    'rating' => $review->rating,
                    'message' => $review->message,
                    'date' => $review->created_at?->format('d/m/Y'),
                    'media' => collect($review->media ?? [])->map(fn (array $attachment) => [
                        'url' => Storage::disk('public')->url($attachment['path']),
                        'type' => $attachment['type'],
                        'mime_type' => $attachment['mime_type'],
                    ])->values()->all(),
                ]),
        ]);
    }

    private function productCard(Product $product): array
    {
        return [
            'id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'category' => $product->category->name,
            'category_slug' => $product->category->slug,
            'short_description' => $product->short_description,
            'image' => $product->image_path,
            'price' => $product->price,
            'stock' => $product->stock,
            'assembly_available' => $product->assembly_available,
            'assembly_price' => $product->assembly_price,
        ];
    }
}
