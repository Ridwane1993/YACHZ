<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $categories = collect([
            ['name' => 'Bureaux', 'slug' => 'bureaux', 'sort_order' => 1],
            ['name' => 'Chaises', 'slug' => 'chaises', 'sort_order' => 2],
            ['name' => 'Accessoires', 'slug' => 'accessoires', 'sort_order' => 3],
        ])->mapWithKeys(function (array $data) {
            $category = Category::updateOrCreate(['slug' => $data['slug']], $data + ['is_active' => true]);

            return [$data['slug'] => $category];
        });

        $products = [
            ['name' => 'Bureau noir essentiel', 'slug' => 'bureau-noir-essentiel-demo', 'category' => 'bureaux', 'price' => 145000, 'stock' => 8, 'image' => 'photo_2026-12-14_19-29-49.webp', 'gallery' => ['photo_2026-12-14_19-29-53.webp', 'photo_2026-12-14_19-29-58.webp'], 'short' => 'Bureau noir pour aménager un espace de travail ou de jeu.', 'featured' => true],
            ['name' => 'Bureau blanc', 'slug' => 'bureau-blanc-demo', 'category' => 'bureaux', 'price' => 139000, 'stock' => 6, 'image' => 'photo_2026-12-14_19-29-31.webp', 'gallery' => ['photo_2026-12-14_19-29-33.webp', 'photo_2026-12-14_19-29-37.webp'], 'short' => 'Bureau blanc pour aménager un espace de travail.', 'featured' => true],
            ['name' => 'Bureau gaming noir et rouge', 'slug' => 'bureau-gaming-noir-rouge-demo', 'category' => 'bureaux', 'price' => 179000, 'stock' => 5, 'image' => 'photo_2026-12-14_19-28-44.webp', 'gallery' => ['photo_2026-12-14_19-28-56.webp', 'photo_2026-12-14_19-28-59.webp'], 'short' => 'Bureau gaming noir avec une structure rouge.', 'featured' => true],
            ['name' => 'Bureau réglable blanc', 'slug' => 'bureau-reglable-blanc-demo', 'category' => 'bureaux', 'price' => 215000, 'stock' => 4, 'image' => 'photo_2026-12-14_19-29-39.webp', 'gallery' => ['photo_2026-12-14_19-29-44.webp', 'photo_2026-12-14_19-29-46.webp'], 'short' => 'Bureau blanc réglable pour un espace de travail adapté.', 'featured' => false],
            ['name' => 'Bureau gaming noir et turquoise', 'slug' => 'bureau-gaming-turquoise-demo', 'category' => 'bureaux', 'price' => 185000, 'stock' => 4, 'image' => 'photo_2026-12-14_19-29-05.webp', 'gallery' => ['photo_2026-12-14_19-29-14.webp', 'photo_2026-12-14_19-29-27.webp'], 'short' => 'Bureau gaming noir aux accents turquoise.', 'featured' => false],
            ['name' => 'Bureau gaming noir et rose', 'slug' => 'bureau-gaming-rose-demo', 'category' => 'bureaux', 'price' => 165000, 'stock' => 3, 'image' => 'photo_2026-12-14_19-28-37.webp', 'gallery' => ['photo_2026-12-14_19-27-54.webp', 'photo_2026-12-14_19-28-35.webp'], 'short' => 'Bureau gaming avec une structure rose.', 'featured' => false],
            ['name' => 'Chaise de setup noire', 'slug' => 'chaise-setup-noire-demo', 'category' => 'chaises', 'price' => 99000, 'stock' => 5, 'image' => 'photo_2026-12-14_19-27-21.webp', 'gallery' => ['photo_2026-12-14_19-28-20.webp', 'photo_2026-12-14_19-27-40.webp'], 'short' => 'Chaise noire pour compléter un setup de travail ou de jeu.', 'featured' => true],
            ['name' => 'Chaise de travail', 'slug' => 'chaise-travail-demo', 'category' => 'chaises', 'price' => 85000, 'stock' => 4, 'image' => 'photo_2026-12-14_19-28-11.webp', 'gallery' => ['photo_2026-12-14_19-28-05.webp'], 'short' => 'Chaise de travail pour aménager un espace de bureau.', 'featured' => false],
            ['name' => 'Accessoires de setup', 'slug' => 'accessoires-setup-demo', 'category' => 'accessoires', 'price' => 35000, 'stock' => 10, 'image' => 'photo_2026-12-14_19-27-08.webp', 'gallery' => ['photo_2026-12-14_19-28-27.webp', 'photo_2026-12-14_19-28-41.webp'], 'short' => 'Accessoires pour compléter un setup de bureau.', 'featured' => true],
            ['name' => 'Support et organisation de bureau', 'slug' => 'organisation-bureau-demo', 'category' => 'accessoires', 'price' => 25000, 'stock' => 10, 'image' => 'photo_2026-12-14_19-29-27.webp', 'gallery' => ['photo_2026-12-14_19-29-02.webp'], 'short' => 'Accessoires pour organiser un espace de travail.', 'featured' => false],
        ];

        foreach ($products as $data) {
            $category = $categories->get($data['category']);
            unset($data['category']);
            $image = $data['image'];
            $gallery = $data['gallery'];
            $featured = $data['featured'];
            $short = $data['short'];

            Product::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'category_id' => $category->id,
                    'name' => $data['name'],
                    'price' => $data['price'],
                    'stock' => $data['stock'],
                    'image_path' => "/images/products/{$image}",
                    'gallery' => array_map(fn (string $file) => "/images/products/{$file}", $gallery),
                    'short_description' => $short,
                    'description' => $short,
                    'options' => $category->slug === 'bureaux'
                        ? ['colors' => ['Noir', 'Blanc'], 'assembly' => true]
                        : [],
                    'is_featured' => $featured,
                    'is_demo' => false,
                    'is_active' => true,
                ],
            );
        }
    }
}
