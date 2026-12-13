<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Services\AdmerahCatalog;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        foreach (AdmerahCatalog::defaultProducts() as $item) {
            Product::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'name' => $item['name'],
                    'subtitle' => $item['subtitle'] ?? null,
                    'category' => $item['category'],
                    'category_label' => $item['category_label'],
                    'gender' => $item['gender'],
                    'price' => $item['price'],
                    'compare_price' => $item['compare_price'] ?? null,
                    'stock' => 25,
                    'badge' => $item['badge'] ?? null,
                    'featured' => (bool) ($item['featured'] ?? false),
                    'bestseller' => (bool) ($item['bestseller'] ?? false),
                    'is_active' => true,
                    'image' => $item['image'],
                    'gallery' => $item['gallery'] ?? [$item['image']],
                    'variants' => $item['variants'] ?? ['Standard'],
                    'short_description' => $item['short_description'],
                    'details' => $item['details'] ?? [],
                    'notes' => $item['notes'] ?? null,
                ]
            );
        }
    }
}
