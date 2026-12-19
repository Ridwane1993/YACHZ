<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class AdminOrderDeliveryStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_send_a_confirmed_order_directly_to_delivery_and_mark_it_delivered(): void
    {
        [$order, $product] = $this->createOrderWithProduct(stock: 5, quantity: 2);
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->get(route('admin.orders.index'))
            ->assertInertia(fn (Assert $page) => $page
                ->where('statusOptions.awaiting_confirmation', [
                    'awaiting_confirmation',
                    'preparing',
                    'out_for_delivery',
                    'cancelled',
                ]));

        $this->actingAs($admin)
            ->patch(route('admin.orders.update', $order), ['status' => 'out_for_delivery'])
            ->assertRedirect();

        $order->refresh();
        $this->assertSame('out_for_delivery', $order->status);
        $this->assertNotNull($order->stock_reserved_at);
        $this->assertSame(3, $product->fresh()->stock);

        $this->actingAs($admin)
            ->patch(route('admin.orders.update', $order), ['status' => 'delivered'])
            ->assertRedirect();

        $order->refresh();
        $this->assertSame('delivered', $order->status);
        $this->assertNotNull($order->delivered_at);
        $this->assertSame(3, $product->fresh()->stock);
    }

    public function test_direct_delivery_transition_requires_sufficient_stock(): void
    {
        [$order, $product] = $this->createOrderWithProduct(stock: 1, quantity: 2);
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->patch(route('admin.orders.update', $order), ['status' => 'out_for_delivery'])
            ->assertStatus(422);

        $this->assertSame('awaiting_confirmation', $order->fresh()->status);
        $this->assertNull($order->fresh()->stock_reserved_at);
        $this->assertSame(1, $product->fresh()->stock);
    }

    public function test_admin_can_cancel_an_order_in_delivery_and_restore_its_stock(): void
    {
        [$order, $product] = $this->createOrderWithProduct(stock: 5, quantity: 2);
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->patch(route('admin.orders.update', $order), ['status' => 'out_for_delivery'])
            ->assertRedirect();
        $this->assertSame(3, $product->fresh()->stock);

        $this->actingAs($admin)
            ->patch(route('admin.orders.update', $order), ['status' => 'cancelled'])
            ->assertRedirect();

        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertNull($order->fresh()->stock_reserved_at);
        $this->assertSame(5, $product->fresh()->stock);
    }

    private function createAdmin(): User
    {
        return User::query()->create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'password',
            'is_admin' => true,
        ]);
    }

    private function createOrderWithProduct(int $stock, int $quantity): array
    {
        $category = Category::query()->create(['name' => 'Bureaux', 'slug' => 'bureaux']);
        $product = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Bureau test',
            'slug' => 'bureau-test',
            'price' => 10000,
            'image_path' => '/images/bureau.webp',
            'stock' => $stock,
        ]);
        $order = Order::query()->create([
            'public_token' => '091d2f3e-6756-4d7f-9f4d-125a09e97d85',
            'order_number' => 'YZ-261219-00001',
            'customer_name' => 'Client Test',
            'phone' => '+22900000000',
            'whatsapp_phone' => '+22900000000',
            'city' => 'Cotonou',
            'district' => 'Test',
            'payment_method' => 'cod',
            'status' => 'awaiting_confirmation',
            'subtotal' => $quantity * $product->price,
            'delivery_fee' => 0,
            'total' => $quantity * $product->price,
        ]);
        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'unit_price' => $product->price,
            'quantity' => $quantity,
            'line_total' => $quantity * $product->price,
        ]);

        return [$order, $product];
    }
}
