<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\CustomerFeedback;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class OrderTrackingReviewLinkTest extends TestCase
{
    use RefreshDatabase;

    public function test_review_link_appears_after_delivery_until_a_review_is_submitted(): void
    {
        [$order, $product] = $this->createOrderWithProduct();

        $this->get(route('orders.track.token', ['token' => $order->public_token]))
            ->assertInertia(fn (Assert $page) => $page
                ->component('Orders/Track')
                ->where('order.review_items', []));

        $order->update(['status' => 'delivered', 'delivered_at' => now()]);

        $this->get(route('orders.track.token', ['token' => $order->public_token]))
            ->assertInertia(fn (Assert $page) => $page
                ->component('Orders/Track')
                ->where('filters.token', $order->public_token)
                ->where('order.review_items.0.product_id', $product->id)
                ->where('order.review_items.0.name', $product->name));

        $reviewUrl = route('feedback.index', ['product_id' => $product->id, 'token' => $order->public_token]);
        $this->assertStringNotContainsString($order->order_number, $reviewUrl);
        $this->assertStringNotContainsString($order->phone, $reviewUrl);

        $this->get($reviewUrl)
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Feedback/Index')
                ->where('selectedProductId', $product->id)
                ->where('products.0.id', $product->id)
                ->where('prefilledOrder.order_number', $order->order_number)
                ->where('prefilledOrder.phone', $order->phone));

        $unrelatedProduct = Product::query()->create([
            'category_id' => $product->category_id,
            'name' => 'Chaise test',
            'slug' => 'chaise-test',
            'price' => 5000,
            'image_path' => '/images/chaise.webp',
        ]);

        $this->get(route('feedback.index', ['product_id' => $unrelatedProduct->id, 'token' => $order->public_token]))
            ->assertInertia(fn (Assert $page) => $page
                ->component('Feedback/Index')
                ->where('selectedProductId', $unrelatedProduct->id)
                ->where('prefilledOrder', null));

        CustomerFeedback::query()->create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'type' => 'review',
            'customer_name' => $order->customer_name,
            'phone' => $order->phone,
            'rating' => 5,
            'message' => 'Produit reçu et conforme.',
            'status' => 'new',
        ]);

        $this->get(route('orders.track.token', ['token' => $order->public_token]))
            ->assertInertia(fn (Assert $page) => $page
                ->component('Orders/Track')
                ->where('order.review_items', []));
    }

    private function createOrderWithProduct(): array
    {
        $category = Category::query()->create(['name' => 'Bureaux', 'slug' => 'bureaux']);
        $product = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Bureau test',
            'slug' => 'bureau-test',
            'price' => 10000,
            'image_path' => '/images/bureau.webp',
            'is_active' => false,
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
            'subtotal' => $product->price,
            'delivery_fee' => 0,
            'total' => $product->price,
        ]);
        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'unit_price' => $product->price,
            'quantity' => 1,
            'line_total' => $product->price,
        ]);

        return [$order, $product];
    }
}
