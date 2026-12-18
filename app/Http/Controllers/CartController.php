<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartContents;
use App\Services\SetupDiscount;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CartController extends Controller
{
    public function index(Request $request, CartContents $contents, SetupDiscount $setupDiscount): Response
    {
        $items = $contents->fromSession($request->session()->get('cart', []), $request->session()->get('cart_assembly', []), $request->session()->get('cart_options', []));

        return Inertia::render('Cart/Index', [
            'items' => $items,
            'subtotal' => $items->sum('line_total'),
            'bundleDiscount' => $setupDiscount->forCart($request->session()->get('cart', []), $request->session()->get('cart_setup_ids', [])),
        ]);
    }

    public function add(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:10'],
            'assembly' => ['nullable', 'boolean'],
            'color' => ['nullable', 'string', 'max:80'],
            'size' => ['nullable', 'string', 'max:80'],
        ]);

        $product = Product::query()->where('is_active', true)->findOrFail($data['product_id']);
        $cart = $request->session()->get('cart', []);
        $newQuantity = ($cart[$product->id] ?? 0) + $data['quantity'];

        if ($newQuantity > $product->stock) {
            return back()->withErrors(['quantity' => 'La quantité choisie dépasse le stock disponible.']);
        }

        if ($request->boolean('assembly') && ! $product->assembly_available) {
            return back()->withErrors(['assembly' => 'Le montage à domicile n’est pas proposé pour ce produit.']);
        }

        foreach (['color', 'size'] as $option) {
            if ($request->filled($option) && ! in_array($request->input($option), $product->options[$option === 'color' ? 'colors' : 'sizes'] ?? [], true)) {
                return back()->withErrors([$option => 'Cette option n’est pas disponible pour ce produit.']);
            }
        }

        $cart[$product->id] = $newQuantity;
        $request->session()->put('cart', $cart);
        if ($request->boolean('assembly')) {
            $assembly = $request->session()->get('cart_assembly', []);
            $assembly[$product->id] = true;
            $request->session()->put('cart_assembly', $assembly);
        }
        $choices = array_filter($request->only(['color', 'size']), fn ($value) => filled($value));
        $productChoices = $request->session()->get('cart_options', []);
        if ($choices !== []) {
            $productChoices[$product->id] = $choices;
            $request->session()->put('cart_options', $productChoices);
        }

        return redirect()->route('cart.index')->with('success', 'Article ajouté au panier.');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:10']]);
        abort_unless($product->is_active, 404);

        if ($data['quantity'] > $product->stock) {
            return back()->withErrors(['quantity' => 'La quantité choisie dépasse le stock disponible.']);
        }

        $cart = $request->session()->get('cart', []);
        $cart[$product->id] = $data['quantity'];
        $request->session()->put('cart', $cart);

        return back();
    }

    public function remove(Request $request, Product $product): RedirectResponse
    {
        $cart = $request->session()->get('cart', []);
        unset($cart[$product->id]);
        $request->session()->put('cart', $cart);
        $assembly = $request->session()->get('cart_assembly', []);
        unset($assembly[$product->id]);
        $request->session()->put('cart_assembly', $assembly);
        $choices = $request->session()->get('cart_options', []);
        unset($choices[$product->id]);
        $request->session()->put('cart_options', $choices);

        return back();
    }
}
