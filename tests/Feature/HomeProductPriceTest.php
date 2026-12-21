<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class HomeProductPriceTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_includes_the_price_for_each_featured_product(): void
    {
        $category = Category::query()->create([
            'name' => 'Bureaux',
            'slug' => 'bureaux',
        ]);
        Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Bureau test',
            'slug' => 'bureau-test',
            'price' => 145000,
            'image_path' => '/images/bureau-test.jpg',
        ]);

        $this->get('/')
            ->assertInertia(fn (Assert $page) => $page
                ->component('Home')
                ->where('products.0.price', 145000));
    }
}
