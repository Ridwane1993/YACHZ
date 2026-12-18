<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\SiteContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class CourierPortalController extends Controller
{
    public function show(string $token): Response
    {
        $order = $this->findOrder($token);

        return Inertia::render('Courier/Show', [
            'token' => $token,
            'order' => [
                'number' => $order->order_number,
                'status' => $order->status,
                'customer_name' => $order->customer_name,
                'phone' => $order->phone,
                'whatsapp_phone' => $order->whatsapp_phone,
                'city' => $order->city,
                'district' => $order->district,
                'landmark' => $order->landmark,
                'total' => $order->total,
                'cod_payment_type' => $order->cod_payment_type,
                'payment_status' => $order->payment_status,
                'delivered_at' => $order->delivered_at?->format('d/m/Y H:i'),
                'items' => $order->items->map(fn ($item) => [
                    'name' => $item->product_name,
                    'quantity' => $item->quantity,
                    'variant' => $item->variant,
                ]),
            ],
        ]);
    }

    public function delivered(Request $request, string $token): RedirectResponse
    {
        $copy = SiteContent::get('copy', SiteContent::defaults()['copy']);
        $request->validate([
            'proof' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'confirmation' => ['accepted'],
            'payment_received' => ['accepted'],
        ]);

        $order = $this->findOrder($token);
        abort_unless($order->status === 'out_for_delivery', 422, 'Cette commande n’est pas encore en cours de livraison.');

        $path = $request->file('proof')->store('delivery-proofs', 'local');

        try {
            DB::transaction(function () use ($order, $token, $path) {
                $lockedOrder = Order::query()->where('courier_access_token', $token)->lockForUpdate()->firstOrFail();
                abort_unless($lockedOrder->status === 'out_for_delivery', 422, 'Cette commande ne peut plus être confirmée comme livrée.');
                abort_unless($lockedOrder->payment_method === 'cod', 422, 'Le paiement de cette commande ne peut pas être encaissé à la livraison.');

                $lockedOrder->status = 'delivered';
                $lockedOrder->delivered_at = now();
                $lockedOrder->delivery_proof_path = $path;
                if ($lockedOrder->payment_status !== 'received') {
                    $lockedOrder->payment_status = 'received';
                    $lockedOrder->payment_received_at = now();
                }
                $lockedOrder->save();
            });
        } catch (\Throwable $exception) {
            Storage::disk('local')->delete($path);
            throw $exception;
        }

        return back()->with('success', $copy['messages_courier_delivery_success']);
    }

    private function findOrder(string $token): Order
    {
        return Order::query()
            ->with(['items', 'courier'])
            ->where('courier_access_token', $token)
            ->whereNotNull('courier_id')
            ->firstOrFail();
    }
}
