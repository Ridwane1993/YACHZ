<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Courier;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class DeliveryController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Deliveries/Index', [
            'couriers' => Courier::query()->orderBy('name')->get(),
            'collections' => Order::query()
                ->where('payment_method', 'cod')
                ->where('payment_status', 'received')
                ->whereNotNull('courier_name')
                ->selectRaw("courier_id, courier_name, COUNT(*) as orders_count, SUM(CASE WHEN cod_payment_type = 'cash' THEN total ELSE 0 END) as cash_amount, SUM(CASE WHEN cod_payment_type = 'mobile_money' THEN total ELSE 0 END) as mobile_money_amount, SUM(total) as amount")
                ->groupBy('courier_id', 'courier_name')
                ->orderByDesc('amount')
                ->get(),
        ]);
    }

    public function storeCourier(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
        ]);
        Courier::create($data + ['is_active' => true]);

        return back()->with('success', 'Livreur ajouté.');
    }

    public function updateCourier(Request $request, Courier $courier): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'is_active' => ['required', 'boolean'],
        ]);
        $courier->update($data);

        return back()->with('success', 'Fiche livreur mise à jour.');
    }

    public function destroyCourier(Courier $courier): RedirectResponse
    {
        DB::transaction(function () use ($courier) {
            $courier->orders()->update(['courier_access_token' => null]);
            $courier->delete();
        });

        return back()->with('success', 'Livreur supprimé. Les commandes affectées restent enregistrées.');
    }

}
