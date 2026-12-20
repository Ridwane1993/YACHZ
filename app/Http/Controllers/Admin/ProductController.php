<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class ProductController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Products/Index', [
            'products' => Product::with('category')->orderBy('name')->get()->map(fn (Product $product) => [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'category' => $product->category->name,
                'price' => $product->price,
                'stock' => $product->stock,
                'is_active' => $product->is_active,
            ]),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Products/Form', [
            'categories' => Category::where('is_active', true)->orderBy('sort_order')->get(['id', 'name']),
            'product' => null,
        ]);
    }

    public function edit(Product $product): Response
    {
        return Inertia::render('Admin/Products/Form', [
            'categories' => Category::where('is_active', true)->orderBy('sort_order')->get(['id', 'name']),
            'product' => $product,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, true);
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['image_path'] = '/storage/'.$request->file('image')->store('products', 'public');
        $data['gallery'] = [];
        $data['is_demo'] = false;
        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'Produit créé.');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['name'], $product->id);
        $data['is_demo'] = false;

        if ($request->hasFile('image')) {
            if (Str::startsWith($product->image_path, '/storage/')) {
                Storage::disk('public')->delete(Str::after($product->image_path, '/storage/'));
            }
            $data['image_path'] = '/storage/'.$request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Produit mis à jour.');
    }

    public function toggle(Product $product): RedirectResponse
    {
        $product->update(['is_active' => ! $product->is_active]);

        return back()->with('success', 'Visibilité du produit mise à jour.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->setups()->exists()) {
            return back()->with('notice', 'Ce produit est utilisé dans un setup et ne peut pas être supprimé. Retire-le d’abord des setups concernés.');
        }

        $imagePath = Str::startsWith($product->image_path, '/storage/')
            ? Str::after($product->image_path, '/storage/')
            : null;

        $product->delete();

        if ($imagePath !== null) {
            Storage::disk('public')->delete($imagePath);
        }

        return redirect()->route('admin.products.index')->with('success', 'Produit supprimé.');
    }

    private function validated(Request $request, bool $requireImage = false): array
    {
        return $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:180'],
            'short_description' => ['nullable', 'string', 'max:280'],
            'description' => ['nullable', 'string', 'max:20000'],
            'options' => ['nullable', 'array'],
            'options.colors' => ['nullable', 'array', 'max:30'],
            'options.colors.*' => ['string', 'max:80'],
            'options.sizes' => ['nullable', 'array', 'max:30'],
            'options.sizes.*' => ['string', 'max:80'],
            'usages' => ['nullable', 'array', 'max:30'],
            'usages.*' => ['string', 'max:80'],
            'highlights' => ['nullable', 'array', 'max:20'],
            'highlights.*' => ['string', 'max:255'],
            'dimensions' => ['nullable', 'string', 'max:255'],
            'box_contents' => ['nullable', 'string', 'max:5000'],
            'assembly_video_url' => ['nullable', 'url', 'max:2048'],
            'assembly_available' => ['nullable', 'boolean'],
            'assembly_price' => ['required', 'integer', 'min:0', 'max:2000000000'],
            'price' => ['required', 'integer', 'min:0', 'max:2000000000'],
            'stock' => ['required', 'integer', 'min:0', 'max:1000000'],
            'image' => [$requireImage ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'produit';
        $slug = $base;
        $suffix = 2;

        while (Product::where('slug', $slug)->when($ignoreId, fn ($query) => $query->where('id', '<>', $ignoreId))->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
