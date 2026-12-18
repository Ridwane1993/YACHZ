<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setup;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SetupImageManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_upload_a_setup_image_without_changing_its_products(): void
    {
        Storage::fake('public');
        $admin = User::query()->create([
            'name' => 'Test Admin',
            'email' => 'admin@example.test',
            'password' => 'secret',
            'is_admin' => true,
        ]);
        $deskCategory = Category::query()->create(['name' => 'Bureaux', 'slug' => 'bureaux']);
        $chairCategory = Category::query()->create(['name' => 'Chaises', 'slug' => 'chaises']);
        $desk = Product::query()->create([
            'category_id' => $deskCategory->id,
            'name' => 'Bureau',
            'slug' => 'bureau',
            'price' => 100,
            'image_path' => '/images/bureau.webp',
        ]);
        $chair = Product::query()->create([
            'category_id' => $chairCategory->id,
            'name' => 'Chaise',
            'slug' => 'chaise',
            'price' => 100,
            'image_path' => '/images/chaise.webp',
        ]);
        $setup = Setup::query()->create([
            'name' => 'Setup gamer',
            'slug' => 'setup-gamer',
            'profile' => 'Gamer',
            'discount_percent' => 10,
        ]);
        $setup->products()->sync([$desk->id => ['quantity' => 1], $chair->id => ['quantity' => 1]]);

        $response = $this->actingAs($admin)->put("/admin/setups/{$setup->id}", [
            'name' => $setup->name,
            'profile' => $setup->profile,
            'description' => $setup->description,
            'discount_percent' => $setup->discount_percent,
            'items' => [
                ['product_id' => $desk->id, 'quantity' => 1],
                ['product_id' => $chair->id, 'quantity' => 1],
            ],
            'is_active' => true,
            'image' => UploadedFile::fake()->createWithContent(
                'setup.png',
                base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADUlEQVR4nGP4z8AAAAMBAQDJ/pLvAAAAAElFTkSuQmCC'),
            ),
        ]);

        $response->assertRedirect('/admin/setups');
        $setup->refresh();
        $this->assertStringStartsWith('/storage/setups/', $setup->image_path);
        $this->assertSame([$desk->id, $chair->id], $setup->products()->orderBy('products.id')->pluck('products.id')->all());
        Storage::disk('public')->assertExists(substr($setup->image_path, strlen('/storage/')));
    }
}
