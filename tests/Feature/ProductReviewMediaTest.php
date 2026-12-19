<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\CustomerFeedback;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ProductReviewMediaTest extends TestCase
{
    use RefreshDatabase;

    public function test_review_media_is_available_in_admin_and_only_public_after_approval(): void
    {
        Storage::fake('public');
        [$product, $order] = $this->createDeliveredProductOrder();
        $image = UploadedFile::fake()->createWithContent(
            'review.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADUlEQVR4nGP4z8AAAAMBAQDJ/pLvAAAAAElFTkSuQmCC'),
        );
        $video = UploadedFile::fake()->create('review.mp4', 100, 'video/mp4');

        $this->post('/avis-support', [
            'type' => 'review',
            'order_number' => $order->order_number,
            'phone' => $order->phone,
            'product_id' => $product->id,
            'rating' => 5,
            'message' => 'Très bon produit, conforme à mes attentes.',
            'media' => [$image, $video],
        ])->assertRedirect()->assertSessionHas('success');

        $review = CustomerFeedback::query()->firstOrFail();
        $this->assertCount(2, $review->media);
        $this->assertSame(['image', 'video'], array_column($review->media, 'type'));
        foreach ($review->media as $attachment) {
            Storage::disk('public')->assertExists($attachment['path']);
        }

        $admin = User::query()->create([
            'name' => 'Test Admin',
            'email' => 'admin@example.test',
            'password' => 'secret',
            'is_admin' => true,
        ]);
        $this->actingAs($admin)->get('/admin/avis-support')->assertInertia(fn (Assert $page) => $page
            ->component('Admin/Feedback/Index')
            ->where('feedback.0.media.0.type', 'image')
            ->where('feedback.0.media.1.type', 'video'));

        $this->get("/produits/{$product->slug}")->assertInertia(fn (Assert $page) => $page
            ->component('Catalog/Show')
            ->where('reviews', []));

        $review->update(['status' => 'approved']);
        $this->get("/produits/{$product->slug}")->assertInertia(fn (Assert $page) => $page
            ->component('Catalog/Show')
            ->where('reviews.0.media.0.type', 'image')
            ->where('reviews.0.media.1.type', 'video'));
    }

    public function test_review_rejects_unsupported_media(): void
    {
        [$product, $order] = $this->createDeliveredProductOrder();

        $this->post('/avis-support', [
            'type' => 'review',
            'order_number' => $order->order_number,
            'phone' => $order->phone,
            'product_id' => $product->id,
            'rating' => 4,
            'message' => 'Le produit correspond à la description.',
            'media' => [UploadedFile::fake()->create('review.txt', 10, 'text/plain')],
        ])->assertSessionHasErrors('media.0');

        $this->assertDatabaseCount('customer_feedback', 0);
    }

    private function createDeliveredProductOrder(): array
    {
        $category = Category::query()->create(['name' => 'Bureaux', 'slug' => 'bureaux']);
        $product = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Bureau test',
            'slug' => 'bureau-test',
            'price' => 10000,
            'image_path' => '/images/bureau.webp',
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
            'status' => 'delivered',
            'subtotal' => 10000,
            'delivery_fee' => 0,
            'total' => 10000,
        ]);
        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'unit_price' => $product->price,
            'quantity' => 1,
            'line_total' => $product->price,
        ]);

        return [$product, $order];
    }
}
