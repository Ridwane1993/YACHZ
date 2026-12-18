<?php

namespace Tests\Feature;

use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class OrderTrackingAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_cannot_be_found_by_sequential_number_and_phone(): void
    {
        $order = $this->createOrder();

        $this->get(route('orders.track', [
            'number' => $order->order_number,
            'phone' => $order->phone,
        ]))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Orders/Track')
                ->where('order', null)
                ->where('searched', false));
    }

    public function test_order_can_be_found_by_its_public_token(): void
    {
        $order = $this->createOrder();

        $this->get(route('orders.track.token', ['token' => $order->public_token]))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Orders/Track')
                ->where('order.number', $order->order_number)
                ->where('searched', true));
    }

    private function createOrder(): Order
    {
        return Order::create([
            'public_token' => '091d2f3e-6756-4d7f-9f4d-125a09e97d85',
            'order_number' => 'YZ-261218-00001',
            'customer_name' => 'Client Test',
            'phone' => '+22900000000',
            'whatsapp_phone' => '+22900000000',
            'city' => 'Cotonou',
            'district' => 'Test',
            'payment_method' => 'cod',
            'status' => 'awaiting_confirmation',
            'subtotal' => 1000,
            'delivery_fee' => 0,
            'total' => 1000,
            'is_demo' => false,
        ]);
    }
}
