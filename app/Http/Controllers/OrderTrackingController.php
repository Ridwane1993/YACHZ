<?php

namespace App\Http\Controllers;

use App\Models\CustomerFeedback;
use App\Models\Order;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class OrderTrackingController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $data = $request->validate(['token' => ['nullable', 'uuid']]);
        $order = null;
        $searched = filled($data['token'] ?? null);

        if ($searched) {
            $order = Order::query()
                ->with(['items', 'courier'])
                ->where('public_token', $data['token'])
                ->first();
        }

        return Inertia::render('Orders/Track', [
            'order' => $order ? $this->orderDetails($order) : null,
            'searched' => $searched,
            'filters' => ['token' => $data['token'] ?? ''],
        ]);
    }

    public function byToken(string $token): Response
    {
        $order = Order::query()->with(['items', 'courier'])->where('public_token', $token)->firstOrFail();

        return Inertia::render('Orders/Track', [
            'order' => $this->orderDetails($order),
            'searched' => true,
            'filters' => ['token' => $token],
        ]);
    }

    private function orderDetails(Order $order): array
    {
        $order->loadMissing(['items', 'courier']);
        $reviewItems = collect();

        if ($order->status === 'delivered') {
            $reviewedProductIds = CustomerFeedback::query()
                ->where('order_id', $order->id)
                ->where('type', 'review')
                ->pluck('product_id')
                ->filter()
                ->map(fn ($productId) => (int) $productId)
                ->all();

            $reviewItems = $order->items
                ->filter(fn ($item) => $item->product_id && ! in_array((int) $item->product_id, $reviewedProductIds, true))
                ->unique('product_id')
                ->map(fn ($item) => [
                    'product_id' => (int) $item->product_id,
                    'name' => $item->product_name,
                ])
                ->values();
        }

        return [
                'number' => $order->order_number,
                'status' => $order->status,
                'city' => $order->city,
                'district' => $order->district,
                'total' => $order->total,
                'is_demo' => $order->is_demo,
                'is_outside_coverage' => $order->is_outside_coverage,
                'delivery_fee' => $order->delivery_fee,
                'delivery_quote_confirmed' => $order->delivery_quote_confirmed,
                'cod_payment_type' => $order->cod_payment_type,
                'created_at' => $order->created_at->format('d/m/Y H:i'),
                'delivered_at' => $order->delivered_at?->format('d/m/Y H:i'),
                'courier' => $order->courier
                    ? ['name' => $order->courier->name, 'phone' => $order->courier->phone]
                    : ($order->courier_name ? ['name' => $order->courier_name, 'phone' => $order->courier_phone] : null),
                'items' => $order->items->map(fn ($item) => ['name' => $item->product_name, 'quantity' => $item->quantity, 'variant' => $item->variant]),
                'review_items' => $reviewItems,
        ];
    }
}
