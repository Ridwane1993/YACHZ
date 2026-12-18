<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Inertia\Inertia;
use Inertia\Response;

class CustomerController extends Controller
{
    public function index(): Response
    {
        $customers = Order::query()
            ->select(['id', 'order_number', 'customer_name', 'phone', 'whatsapp_phone', 'city', 'district', 'status', 'total', 'created_at'])
            ->latest()
            ->get()
            ->groupBy(fn (Order $order) => preg_replace('/\D+/', '', $order->phone))
            ->map(function ($orders) {
                $latestOrder = $orders->first();

                return [
                    'name' => $latestOrder->customer_name,
                    'phone' => $latestOrder->phone,
                    'whatsapp_phone' => $latestOrder->whatsapp_phone,
                    'city' => $latestOrder->city,
                    'district' => $latestOrder->district,
                    'orders_count' => $orders->count(),
                    'delivered_count' => $orders->where('status', 'delivered')->count(),
                    'delivered_total' => $orders->where('status', 'delivered')->sum('total'),
                    'latest_order_number' => $latestOrder->order_number,
                    'latest_order_id' => $latestOrder->id,
                    'latest_order_at' => $latestOrder->created_at?->format('d/m/Y'),
                ];
            })
            ->values();

        return Inertia::render('Admin/Customers/Index', ['customers' => $customers]);
    }
}
