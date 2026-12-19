<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Courier;
use Illuminate\Database\DatabaseManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class OrderController extends Controller
{
    private const STATUSES = [
        'awaiting_payment', 'awaiting_confirmation', 'paid', 'preparing', 'out_for_delivery', 'delivered', 'cancelled',
    ];

    public function index(): Response
    {
        return Inertia::render('Admin/Orders/Index', [
            'orders' => Order::query()->with(['items:id,order_id,product_name,quantity'])->latest()->limit(100)->get(),
            'statusOptions' => [
                'awaiting_payment' => ['awaiting_payment', 'cancelled'],
                'awaiting_confirmation' => ['awaiting_confirmation', 'preparing', 'out_for_delivery', 'cancelled'],
                'paid' => ['paid', 'preparing', 'cancelled'],
                'preparing' => ['preparing', 'out_for_delivery', 'cancelled'],
                'out_for_delivery' => ['out_for_delivery', 'delivered', 'cancelled'],
                'delivered' => ['delivered'],
                'cancelled' => ['cancelled'],
            ],
        ]);
    }

    public function show(Order $order): Response
    {
        $order->load('items');

        return Inertia::render('Admin/Orders/Show', [
            'order' => [
                'id' => $order->id,
                'number' => $order->order_number,
                'customer_name' => $order->customer_name,
                'customer_email' => $order->customer_email,
                'phone' => $order->phone,
                'whatsapp_phone' => $order->whatsapp_phone,
                'city' => $order->city,
                'district' => $order->district,
                'landmark' => $order->landmark,
                'payment_method' => $order->payment_method,
                'cod_payment_type' => $order->cod_payment_type,
                'payment_status' => $order->payment_status,
                'payment_received_at' => $order->payment_received_at?->format('d/m/Y H:i'),
                'status' => $order->status,
                'internal_note' => $order->internal_note,
                'courier_name' => $order->courier_name,
                'courier_id' => $order->courier_id,
                'delivery_proof_url' => $order->delivery_proof_path ? route('admin.orders.delivery-proof', $order) : null,
                'courier_portal_url' => $order->courier_access_token ? route('courier.orders.show', ['token' => $order->courier_access_token]) : null,
                'subtotal' => $order->subtotal,
                'discount_amount' => $order->discount_amount,
                'delivery_fee' => $order->delivery_fee,
                'is_outside_coverage' => $order->is_outside_coverage,
                'delivery_quote_confirmed' => $order->delivery_quote_confirmed,
                'total' => $order->total,
                'created_at' => $order->created_at?->format('d/m/Y H:i'),
                'items' => $order->items->map(fn ($item) => [
                    'name' => $item->product_name,
                    'variant' => $item->variant,
                    'unit_price' => $item->unit_price,
                    'quantity' => $item->quantity,
                    'line_total' => $item->line_total,
                ]),
            ],
            'couriers' => Courier::query()->where('is_active', true)->orWhereKey($order->courier_id)->orderBy('name')->get(['id', 'name', 'phone']),
            'statusOptions' => [
                'awaiting_payment' => ['awaiting_payment', 'cancelled'],
                'awaiting_confirmation' => ['awaiting_confirmation', 'preparing', 'out_for_delivery', 'cancelled'],
                'paid' => ['paid', 'preparing', 'cancelled'],
                'preparing' => ['preparing', 'out_for_delivery', 'cancelled'],
                'out_for_delivery' => ['out_for_delivery', 'delivered', 'cancelled'],
                'delivered' => ['delivered'],
                'cancelled' => ['cancelled'],
            ],
        ]);
    }

    public function update(Request $request, Order $order, DatabaseManager $database): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(self::STATUSES)],
            'courier_name' => ['nullable', 'string', 'max:120'],
            'courier_id' => ['nullable', 'integer', 'exists:couriers,id'],
            'internal_note' => ['nullable', 'string', 'max:5000'],
            'mark_payment_received' => ['nullable', 'boolean'],
            'delivery_fee' => ['sometimes', 'integer', 'min:0', 'max:2000000000'],
            'delivery_quote_confirmed' => ['sometimes', 'boolean'],
        ]);
        $next = $data['status'];
        if (($data['mark_payment_received'] ?? false) && $order->payment_method !== 'cod') {
            return back()->withErrors(['mark_payment_received' => 'Le suivi d’encaissement du livreur concerne uniquement les paiements à la livraison.']);
        }

        $allowed = [
            'awaiting_payment' => ['awaiting_payment', 'cancelled'],
            'awaiting_confirmation' => ['awaiting_confirmation', 'preparing', 'out_for_delivery', 'cancelled'],
            'paid' => ['paid', 'preparing', 'cancelled'],
            'preparing' => ['preparing', 'out_for_delivery', 'cancelled'],
            'out_for_delivery' => ['out_for_delivery', 'delivered', 'cancelled'],
            'delivered' => ['delivered'],
            'cancelled' => ['cancelled'],
        ];

        $requestedQuoteConfirmation = (bool) ($data['delivery_quote_confirmed'] ?? $order->delivery_quote_confirmed);
        if ($order->is_outside_coverage && ! $requestedQuoteConfirmation && in_array($next, ['preparing', 'out_for_delivery', 'delivered'], true)) {
            return back()->withErrors(['status' => 'Confirme d’abord avec le client la possibilité et les frais de livraison hors zone.']);
        }

        if ($next === 'paid' && ! config('services.yachz.online_payments_enabled')) {
            return back()->withErrors(['status' => 'Le paiement en ligne ne peut pas être marqué comme reçu avant la configuration du prestataire.']);
        }

        $database->transaction(function () use ($order, $next, $data, $allowed) {
            $lockedOrder = Order::query()->with('items')->lockForUpdate()->findOrFail($order->id);
            abort_unless(in_array($next, $allowed[$lockedOrder->status] ?? [], true), 422, 'Cette transition de statut n’est pas autorisée.');
            $quoteConfirmed = (bool) ($data['delivery_quote_confirmed'] ?? $lockedOrder->delivery_quote_confirmed);
            if ($lockedOrder->is_outside_coverage && ! $quoteConfirmed && in_array($next, ['preparing', 'out_for_delivery', 'delivered'], true)) {
                abort(422, 'Confirme d’abord avec le client la possibilité et les frais de livraison hors zone.');
            }

            if (in_array($next, ['preparing', 'out_for_delivery'], true) && ! $lockedOrder->stock_reserved_at) {
                foreach ($lockedOrder->items as $item) {
                    if (! $item->product_id) {
                        continue;
                    }

                    $product = Product::query()->lockForUpdate()->find($item->product_id);
                    abort_if(! $product || $product->stock < $item->quantity, 422, 'Le stock disponible ne permet pas de préparer cette commande.');
                    $product->decrement('stock', $item->quantity);
                }
                $lockedOrder->stock_reserved_at = now();
            }

            if ($next === 'cancelled' && $lockedOrder->stock_reserved_at) {
                foreach ($lockedOrder->items as $item) {
                    if ($item->product_id) {
                        Product::whereKey($item->product_id)->increment('stock', $item->quantity);
                    }
                }
                $lockedOrder->stock_reserved_at = null;
            }

            $lockedOrder->status = $next;
            if ($lockedOrder->is_outside_coverage) {
                $lockedOrder->delivery_fee = $data['delivery_fee'] ?? $lockedOrder->delivery_fee;
                $lockedOrder->delivery_quote_confirmed = $quoteConfirmed;
            }
            $lockedOrder->total = $lockedOrder->subtotal - $lockedOrder->discount_amount + $lockedOrder->delivery_fee;
            if ($next === 'delivered' && ! $lockedOrder->delivered_at) {
                $lockedOrder->delivered_at = now();
            }
            if (array_key_exists('courier_name', $data)) {
                $lockedOrder->courier_name = $data['courier_name'];
            }
            if (array_key_exists('courier_id', $data)) {
                $courier = $data['courier_id'] ? Courier::query()->whereKey($data['courier_id'])->where('is_active', true)->first() : null;
                abort_if($data['courier_id'] && ! $courier, 422, 'Ce livreur n’est plus actif.');
                $courierChanged = $lockedOrder->courier_id !== $courier?->id;
                $lockedOrder->courier_id = $courier?->id;
                $lockedOrder->courier_name = $courier?->name;
                $lockedOrder->courier_phone = $courier?->phone;
                if ($courierChanged || ($courier && ! $lockedOrder->courier_access_token)) {
                    $lockedOrder->courier_access_token = $courier ? (string) Str::uuid() : null;
                }
            }
            if (array_key_exists('internal_note', $data)) {
                $lockedOrder->internal_note = $data['internal_note'];
            }
            if (($data['mark_payment_received'] ?? false) && $lockedOrder->payment_method === 'cod' && $lockedOrder->payment_status !== 'received') {
                $lockedOrder->payment_status = 'received';
                $lockedOrder->payment_received_at = now();
            }
            $lockedOrder->save();
        });

        return back()->with('success', 'Statut de la commande mis à jour.');
    }

    public function deliveryProof(Order $order)
    {
        abort_unless($order->delivery_proof_path, 404);
        $path = Storage::disk('local')->path($order->delivery_proof_path);
        abort_unless(is_file($path), 404);

        return response()->file($path);
    }
}
