<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Setup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use RuntimeException;

class SetupController extends Controller
{
    private const PROFILES = ['Gamer', 'Trader', 'Créateur et monteur', 'Étudiant', 'Télétravail'];

    public function index(): Response
    {
        return Inertia::render('Admin/Setups/Index', [
            'setups' => Setup::query()->withCount('products')->orderBy('profile')->orderBy('name')->get(),
        ]);
    }

    public function create(): Response
    {
        return $this->form(null);
    }

    public function edit(Setup $setup): Response
    {
        return $this->form($setup->load('products'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $productIds = collect($data['items'])->pluck('product_id')->unique();
        $products = Product::query()->with('category')->where('is_active', true)->whereIn('id', $productIds)->get();

        if ($products->count() !== $productIds->count() || ! $products->contains(fn (Product $product) => $product->category->slug === 'bureaux') || ! $products->contains(fn (Product $product) => $product->category->slug === 'chaises')) {
            return back()->withErrors(['items' => 'Chaque setup doit contenir au moins un bureau et une chaise visibles dans la boutique.'])->withInput();
        }

        $imagePath = $request->hasFile('image') ? $this->storeImage($request) : null;
        DB::transaction(function () use ($data, $productIds, $request, $imagePath) {
            $setup = Setup::create([
                'name' => $data['name'],
                'slug' => $this->uniqueSlug($data['name']),
                'profile' => $data['profile'],
                'description' => $data['description'] ?? null,
                'discount_percent' => $data['discount_percent'],
                'image_path' => $imagePath,
                'is_demo' => false,
                'is_active' => $request->boolean('is_active', true),
            ]);
            $setup->products()->sync($this->pivotItems($data['items']));
        });

        return redirect()->route('admin.setups.index')->with('success', 'Setup créé.');
    }

    public function update(Request $request, Setup $setup): RedirectResponse
    {
        $data = $this->validated($request, $setup);
        $previousImage = $setup->image_path;
        $productIds = collect($data['items'])->pluck('product_id')->unique();
        $products = Product::query()->with('category')->where('is_active', true)->whereIn('id', $productIds)->get();

        if ($products->count() !== $productIds->count() || ! $products->contains(fn (Product $product) => $product->category->slug === 'bureaux') || ! $products->contains(fn (Product $product) => $product->category->slug === 'chaises')) {
            return back()->withErrors(['items' => 'Chaque setup doit contenir au moins un bureau et une chaise visibles dans la boutique.'])->withInput();
        }

        $imagePath = $request->hasFile('image') ? $this->storeImage($request) : $previousImage;
        DB::transaction(function () use ($data, $setup, $request, $imagePath) {
            $setup->update([
                'name' => $data['name'],
                'slug' => $this->uniqueSlug($data['name'], $setup->id),
                'profile' => $data['profile'],
                'description' => $data['description'] ?? null,
                'discount_percent' => $data['discount_percent'],
                'image_path' => $imagePath,
                'is_demo' => false,
                'is_active' => $request->boolean('is_active'),
            ]);
            $setup->products()->sync($this->pivotItems($data['items']));
        });

        if ($imagePath !== $previousImage && is_string($previousImage) && str_starts_with($previousImage, '/storage/')) {
            Storage::disk('public')->delete(substr($previousImage, strlen('/storage/')));
        }

        return redirect()->route('admin.setups.index')->with('success', 'Setup mis à jour.');
    }

    public function toggle(Setup $setup): RedirectResponse
    {
        $setup->update(['is_active' => ! $setup->is_active]);

        return back()->with('success', 'Visibilité du setup mise à jour.');
    }

    private function form(?Setup $setup): Response
    {
        return Inertia::render('Admin/Setups/Form', [
            'setup' => $setup ? [
                ...$setup->only(['id', 'name', 'profile', 'description', 'discount_percent', 'image_path', 'is_active']),
                'items' => $setup->products->map(fn (Product $product) => ['product_id' => $product->id, 'quantity' => $product->pivot->quantity]),
            ] : null,
            'profiles' => self::PROFILES,
            'products' => Product::query()->with('category')->where('is_active', true)->orderBy('name')->get()->map(fn (Product $product) => [
                'id' => $product->id,
                'name' => $product->name,
                'category' => $product->category->name,
                'category_slug' => $product->category->slug,
                'stock' => $product->stock,
            ]),
        ]);
    }

    private function validated(Request $request, ?Setup $setup = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'profile' => ['required', Rule::in(self::PROFILES)],
            'description' => ['nullable', 'string', 'max:5000'],
            'discount_percent' => ['required', 'integer', 'min:0', 'max:50'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'items' => ['required', 'array', 'min:2', 'max:15'],
            'items.*.product_id' => ['required', 'integer', 'distinct', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:10'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }

    private function storeImage(Request $request): string
    {
        $path = $request->file('image')->store('setups', 'public');
        if (! is_string($path) || $path === '') {
            throw new RuntimeException('Impossible d’enregistrer l’image du setup.');
        }

        return '/storage/'.$path;
    }

    private function pivotItems(array $items): array
    {
        return collect($items)->mapWithKeys(fn (array $item) => [$item['product_id'] => ['quantity' => $item['quantity']]])->all();
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'setup';
        $slug = $base;
        $suffix = 2;

        while (Setup::query()->where('slug', $slug)->when($ignoreId, fn ($query) => $query->where('id', '<>', $ignoreId))->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
