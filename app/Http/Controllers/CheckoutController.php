<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\SiteContent;
use App\Services\CartContents;
use App\Services\SetupDiscount;
use Illuminate\Database\DatabaseManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class CheckoutController extends Controller
{
    public function show(Request $request, CartContents $contents, SetupDiscount $setupDiscount): Response|RedirectResponse
    {
        $items = $contents->fromSession($request->session()->get('cart', []), $request->session()->get('cart_assembly', []), $request->session()->get('cart_options', []));

        if ($items->isEmpty()) {
            return redirect()->route('catalog.index')->with('notice', SiteContent::get('copy', SiteContent::defaults()['copy'])['messages_checkout_empty_start']);
        }

        return Inertia::render('Checkout/Index', [
            'items' => $items,
            'subtotal' => $items->sum('line_total'),
            'bundleDiscount' => $setupDiscount->forCart($request->session()->get('cart', []), $request->session()->get('cart_setup_ids', [])),
            'cities' => array_keys(config('yachz.delivery_zones')),
        ]);
    }

    public function store(Request $request, DatabaseManager $database, SetupDiscount $setupDiscount): RedirectResponse
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'city' => ['required', 'string', Rule::in([...array_keys(config('yachz.delivery_zones')), 'Autre ville / commune'])],
            'other_city' => ['nullable', Rule::requiredIf($request->input('city') === 'Autre ville / commune'), 'string', 'max:120'],
            'district' => ['required', 'string', 'max:120'],
            'landmark' => ['nullable', 'string', 'max:255'],
            'payment_method' => ['required', Rule::in(['cod'])],
            'cod_payment_type' => ['required', Rule::in(['cash', 'mobile_money'])],
            'terms' => ['accepted'],
        ]);

        $cart = $request->session()->get('cart', []);

        if ($cart === []) {
            return redirect()->route('catalog.index')->with('notice', SiteContent::get('copy', SiteContent::defaults()['copy'])['messages_checkout_empty_submit']);
        }

        $assemblyChoices = $request->session()->get('cart_assembly', []);
        $productChoices = $request->session()->get('cart_options', []);
        $setupIds = $request->session()->get('cart_setup_ids', []);
        $city = $data['city'] === 'Autre ville / commune' ? trim($data['other_city']) : $data['city'];
        foreach (array_keys(config('yachz.delivery_zones')) as $coveredCity) {
            if (strcasecmp($city, $coveredCity) === 0) {
                $city = $coveredCity;
                break;
            }
        }
        $isOutsideCoverage = ! in_array($city, array_keys(config('yachz.delivery_zones')), true);

        $order = $database->transaction(function () use ($cart, $data, $city, $isOutsideCoverage, $assemblyChoices, $productChoices, $setupIds, $setupDiscount) {
            $products = Product::query()
                ->where('is_active', true)
                ->whereIn('id', array_keys($cart))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $orderLines = [];
            $subtotal = 0;

            foreach ($cart as $productId => $quantity) {
                $product = $products->get($productId);

                if (! $product || $quantity < 1 || $quantity > 10 || $quantity > $product->stock) {
                    abort(422, 'Un article de ton panier n’est plus disponible dans la quantité choisie.');
                }

                $assembly = (bool) ($assemblyChoices[$product->id] ?? false);
                $choices = $productChoices[$product->id] ?? [];

                foreach (['color' => 'colors', 'size' => 'sizes'] as $choice => $optionKey) {
                    if (isset($choices[$choice]) && ! in_array($choices[$choice], $product->options[$optionKey] ?? [], true)) {
                        abort(422, 'Une option choisie n’est plus disponible pour un produit du panier.');
                    }
                }

                if ($assembly && ! $product->assembly_available) {
                    abort(422, 'Le montage à domicile n’est plus disponible pour un produit du panier.');
                }

                $unitPrice = $product->price + ($assembly ? $product->assembly_price : 0);
                $lineTotal = $unitPrice * $quantity;
                $subtotal += $lineTotal;
                $orderLines[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'variant' => collect([
                        $choices['color'] ?? null,
                        $choices['size'] ?? null,
                        $assembly ? 'Montage à domicile' : null,
                    ])->filter()->implode(' · ') ?: null,
                    'unit_price' => $unitPrice,
                    'quantity' => $quantity,
                    'line_total' => $lineTotal,
                ];
            }

            $deliveryFee = 0;
            $discountAmount = $setupDiscount->forCart($cart, $setupIds, $products)['amount'];
            $order = Order::create([
                'public_token' => (string) Str::uuid(),
                'customer_name' => $data['customer_name'],
                'customer_email' => $data['customer_email'],
                'phone' => $data['phone'],
                'whatsapp_phone' => $data['phone'],
                'delivery_zone_id' => null,
                'city' => $city,
                'district' => $data['district'],
                'is_outside_coverage' => $isOutsideCoverage,
                'delivery_quote_confirmed' => ! $isOutsideCoverage,
                'landmark' => $data['landmark'] ?? null,
                'payment_method' => $data['payment_method'],
                'cod_payment_type' => $data['cod_payment_type'],
                'status' => $data['payment_method'] === 'cod' ? 'awaiting_confirmation' : 'awaiting_payment',
                'subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'delivery_fee' => $deliveryFee,
                'total' => $subtotal + $deliveryFee - $discountAmount,
                'is_demo' => false,
            ]);

            $order->order_number = 'YZ-'.now()->format('ymd').'-'.str_pad((string) $order->id, 5, '0', STR_PAD_LEFT);
            $order->save();
            $order->items()->createMany($orderLines);

            return $order;
        });

        $request->session()->forget(['cart', 'cart_assembly', 'cart_options', 'cart_setup_ids']);

        try {
            Mail::to($order->customer_email)->send(new \App\Mail\OrderReceived(
                $order,
                route('orders.track.token', ['token' => $order->public_token]),
            ));
        } catch (\Throwable $exception) {
            Log::error('Impossible d’envoyer l’e-mail de confirmation de commande.', [
                'order_id' => $order->id,
                'exception' => $exception->getMessage(),
            ]);
        }

        $adminEmail = config('yachz.admin_email');
        if (filled($adminEmail)) {
            try {
                Mail::to($adminEmail)->send(new \App\Mail\OrderPlacedForAdmin(
                    $order->load('items'),
                    route('admin.orders.show', ['order' => $order->id]),
                ));
            } catch (\Throwable $exception) {
                Log::error('Impossible d’envoyer l’e-mail de nouvelle commande à l’administration.', [
                    'order_id' => $order->id,
                    'exception' => $exception->getMessage(),
                ]);
            }
        }

        return redirect()->route('checkout.confirmation', ['token' => $order->public_token]);
    }

    public function confirmation(string $token): Response
    {
        $order = Order::query()->with('items')->where('public_token', $token)->firstOrFail();
        $whatsappSetting = SiteContent::get('whatsapp_number');
        $whatsappNumber = preg_replace('/\D+/', '', (string) (filled($whatsappSetting) ? $whatsappSetting : config('yachz.whatsapp_number')));
        $message = "Bonjour YACHZ, je souhaite confirmer la commande {$order->order_number}.";

        return Inertia::render('Checkout/Confirmation', [
            'order' => [
                'number' => $order->order_number,
                'name' => $order->customer_name,
                'email' => $order->customer_email,
                'city' => $order->city,
                'district' => $order->district,
                'payment_method' => $order->payment_method,
                'cod_payment_type' => $order->cod_payment_type,
                'status' => $order->status,
                'subtotal' => $order->subtotal,
                'discount_amount' => $order->discount_amount,
                'delivery_fee' => $order->delivery_fee,
                'total' => $order->total,
                'is_outside_coverage' => $order->is_outside_coverage,
                'delivery_quote_confirmed' => $order->delivery_quote_confirmed,
                'is_demo' => $order->is_demo,
                'items' => $order->items->map(fn ($item) => [
                    'name' => $item->product_name,
                    'quantity' => $item->quantity,
                    'total' => $item->line_total,
                    'variant' => $item->variant,
                ]),
            ],
            'whatsappUrl' => $whatsappNumber !== ''
                ? 'https://wa.me/'.$whatsappNumber.'?text='.urlencode($message)
                : null,
            'trackingUrl' => route('orders.track.token', ['token' => $order->public_token]),
        ]);
    }
}
