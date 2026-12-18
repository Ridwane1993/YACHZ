<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\SiteContent;
use App\Models\Setup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class SetupController extends Controller
{
    public function index(): Response
    {
        $setups = Setup::query()->where('is_active', true)->with(['products.category'])->orderBy('profile')->get();

        return Inertia::render('Setups/Index', [
            'setups' => $setups->map(fn (Setup $setup) => $this->present($setup)),
        ]);
    }

    public function show(Setup $setup): Response
    {
        abort_unless($setup->is_active, 404);
        $setup->load(['products.category']);

        return Inertia::render('Setups/Show', ['setup' => $this->present($setup)]);
    }

    public function addToCart(Request $request, Setup $setup): RedirectResponse
    {
        $copy = SiteContent::get('copy', SiteContent::defaults()['copy']);
        abort_unless($setup->is_active, 404);
        $setup->load('products');
        $cart = $request->session()->get('cart', []);

        foreach ($setup->products as $product) {
            $quantity = (int) $product->pivot->quantity;
            $newQuantity = (int) ($cart[$product->id] ?? 0) + $quantity;

            if (! $product->is_active || $newQuantity > $product->stock || $newQuantity > 10) {
                return back()->withErrors(['setup' => str_replace('{name}', $setup->name, $copy['messages_setup_stock_unavailable'])]);
            }
            $cart[$product->id] = $newQuantity;
        }

        $request->session()->put('cart', $cart);
        $setupIds = $request->session()->get('cart_setup_ids', []);
        $setupIds[] = $setup->id;
        $request->session()->put('cart_setup_ids', array_values(array_unique($setupIds)));

        return redirect()->route('cart.index')->with('success', $copy['messages_setup_add_success']);
    }

    private function present(Setup $setup): array
    {
        $products = $setup->products->map(fn (Product $product) => [
            'id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'category' => $product->category->name,
            'image' => $product->image_path,
            'price' => $product->price,
            'stock' => $product->stock,
            'quantity' => (int) $product->pivot->quantity,
        ]);

        return [
            'id' => $setup->id,
            'name' => $setup->name,
            'slug' => $setup->slug,
            'profile' => $setup->profile,
            'description' => $setup->description,
            'discount_percent' => $setup->discount_percent,
            'image' => $setup->image_path ?: ($products->first()['image'] ?? null),
            'products' => $products,
            'total' => $products->sum(fn ($product) => $product['price'] * $product['quantity']),
        ];
    }
}
