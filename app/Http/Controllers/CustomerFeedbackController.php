<?php

namespace App\Http\Controllers;

use App\Models\CustomerFeedback;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class CustomerFeedbackController extends Controller
{
    public function index(Request $request): Response
    {
        $data = $request->validate(['product_id' => ['nullable', 'integer', 'exists:products,id']]);

        return Inertia::render('Feedback/Index', [
            'products' => Product::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']),
            'selectedProductId' => $data['product_id'] ?? null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(['review', 'support'])],
            'order_number' => ['required', 'string', 'max:40'],
            'phone' => ['required', 'string', 'max:30'],
            'product_id' => ['nullable', 'integer', 'exists:products,id'],
            'rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ]);

        $order = Order::query()
            ->where('order_number', strtoupper(trim($data['order_number'])))
            ->where('phone', trim($data['phone']))
            ->first();

        if (! $order) {
            return back()->withErrors(['order_number' => 'Commande introuvable avec ce numéro et ce téléphone.'])->withInput();
        }

        if ($data['type'] === 'review') {
            $validator = Validator::make($data, [
                'product_id' => ['required', 'integer', Rule::exists('order_items', 'product_id')->where('order_id', $order->id)],
                'rating' => ['required', 'integer', 'min:1', 'max:5'],
            ]);
            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput();
            }
            if ($order->status !== 'delivered') {
                return back()->withErrors(['order_number' => 'Un avis peut être publié après la livraison de la commande.'])->withInput();
            }
            if (CustomerFeedback::query()->where('order_id', $order->id)->where('product_id', $data['product_id'])->where('type', 'review')->exists()) {
                return back()->withErrors(['product_id' => 'Un avis a déjà été envoyé pour ce produit et cette commande.'])->withInput();
            }
        }

        CustomerFeedback::create([
            'order_id' => $order->id,
            'product_id' => $data['type'] === 'review' ? $data['product_id'] : null,
            'type' => $data['type'],
            'customer_name' => $order->customer_name,
            'customer_email' => $order->customer_email,
            'phone' => $order->phone,
            'rating' => $data['type'] === 'review' ? $data['rating'] : null,
            'message' => $data['message'],
            'status' => 'new',
        ]);

        return back()->with('success', $data['type'] === 'review'
            ? 'Merci pour ton avis. Il sera publié après validation.'
            : 'Ta demande SAV a été transmise à l’équipe YACHZ.');
    }
}
