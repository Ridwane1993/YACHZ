<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ServiceRequest;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('Admin/Dashboard', [
            'counts' => [
                'products' => Product::count(),
                'categories' => Category::count(),
                'orders' => Order::count(),
                'requests' => ServiceRequest::where('status', 'new')->count(),
            ],
            'orders' => Order::query()->latest()->limit(8)->get(['id', 'order_number', 'customer_name', 'total', 'status', 'created_at']),
            'serviceRequests' => ServiceRequest::query()->latest()->limit(8)->get(['id', 'customer_name', 'service_type', 'city', 'status', 'created_at']),
        ]);
    }
}
