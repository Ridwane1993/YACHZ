<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setup;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProductDeletionTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_delete_a_product_and_its_stored_image(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('products/test.jpg', 'image');
        $product = $this->createProduct('/storage/products/test.jpg');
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

        $this->actingAs($this->createAdmin())
            ->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'))
            ->assertSessionHas('success', 'Produit supprimé.');

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => null,
            'product_name' => $product->name,
        ]);
        Storage::disk('public')->assertMissing('products/test.jpg');
    }

    public function test_product_used_in_a_setup_cannot_be_deleted(): void
    {
        $product = $this->createProduct();
        $setup = Setup::query()->create([
            'name' => 'Setup test',
            'slug' => 'setup-test',
            'profile' => 'Bureau',
        ]);
        $setup->products()->attach($product);

        $this->actingAs($this->createAdmin())
            ->delete(route('admin.products.destroy', $product))
            ->assertRedirect()
            ->assertSessionHas('notice', 'Ce produit est utilisé dans un setup et ne peut pas être supprimé. Retire-le d’abord des setups concernés.');

        $this->assertDatabaseHas('products', ['id' => $product->id]);
        $this->assertDatabaseHas('setup_items', [
            'setup_id' => $setup->id,
            'product_id' => $product->id,
        ]);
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

    private function createProduct(string $imagePath = '/images/test.jpg'): Product
    {
        $category = Category::query()->create(['name' => 'Bureaux', 'slug' => 'bureaux']);

        return Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Bureau test',
            'slug' => 'bureau-test',
            'price' => 10000,
            'image_path' => $imagePath,
            'stock' => 5,
        ]);
    }
}
