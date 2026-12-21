<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::pluck('id', 'slug');

        $items = [
            [
                'category_slug' => 'painting',
                'name' => 'Strength within solitude',
                'description' => 'A painting that represents strength and solitude, as a tree stands tall near a cliff. This painting could be used as a table ornament to accompany your assignments and work. Size: 13x18cm',
                'base_price' => 125000,
                'image' => 'products/product-1.jpeg',
            ],
            [
                'category_slug' => 'phone-charm',
                'name' => 'Blue Cover',
                'description' => 'A charm to elevate your phone case or even your bag, while keeping it simple and dainty for everyday accessory.',
                'base_price' => 30000,
                'image' => 'products/product-2.jpeg',
            ],
            [
                'category_slug' => 'phone-charm',
                'name' => 'Observations of Strategy',
                'description' => 'Inspired by Nefer from Genshin Impact, this phone charm elevates elegant and poised vibes to your phone case.',
                'base_price' => 39000,
                'image' => 'products/product-3.jpeg',
            ],
            [
                'category_slug' => 'bag-charm',
                'name' => 'Lilas Whispers bag charm',
                'description' => 'Inspired by Xavier from Love and Deepspace, this bag charm carries a soft and peaceful vibe that will fit with any bag you use it on.',
                'base_price' => 105000,
                'image' => 'products/product-4.jpeg',
            ],
            [
                'category_slug' => 'bag-charm',
                'name' => 'Crimson Fantasy bag charm',
                'description' => 'A bag charm that will elevate elegance and confidence as the red pops from the other colours that are present.',
                'base_price' => 55000,
                'image' => 'products/product-5.jpeg',
            ],
            [
                'category_slug' => 'bracelet',
                'name' => 'Purple Labradorite Rosary Bracelet',
                'description' => 'A combination of purple glass beads and Labradorite stone, creating a unique and calming sense for your prayers.',
                'base_price' => 45000,
                'image' => 'products/product-6.jpeg',
            ],
            [
                'category_slug' => 'bracelet',
                'name' => 'Rosie Mocha Rosary Bracelet',
                'description' => 'A mix of Mocha hued acrylic beads with rose pearl beads for an elegance and poised style to accompany you while you pray.',
                'base_price' => 45000,
                'image' => 'products/product-7.jpeg',
            ],
            [
                'category_slug' => 'bracelet',
                'name' => 'Blue Coral Bracelet',
                'description' => 'A simplistic design with a purple charm as the main eye attraction. Made with glass and acrylic beads, it will bring a sense of calmness and serenity as you wear it. (PSA: I do not recommend wearing this to showers)',
                'base_price' => 55000,
                'image' => 'products/product-8.jpeg',
            ],
            [
                'category_slug' => 'bracelet',
                'name' => 'Matcha Beryl Bracelet',
                'description' => 'A beautiful green themed bracelet that fits with any day to day outfit. Made with round Beryl stones, acrylic and gold lined beads. (PSA: I do not recommend wearing this to showers)',
                'base_price' => 85000,
                'image' => 'products/product-9.jpeg',
            ],
            [
                'category_slug' => 'bracelet',
                'name' => 'Shadow Bracelet',
                'description' => 'Made with 10mm glass beads, it suits those who keeps everything simple yet still stylish at the same time. (PSA: I do not recommend wearing this to showers)',
                'base_price' => 120000,
                'image' => 'products/product-10.jpeg',
            ],
        ];

        foreach ($items as $item) {
            $slug = Str::slug($item['name']);

            $product = Product::firstOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $categories[$item['category_slug']] ?? null,
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'base_price' => $item['base_price'],
                    'estimated_days' => 3,
                    'is_available' => true,
                    'image' => $item['image'],
                ]
            );

            ProductImage::firstOrCreate(
                [
                    'product_id' => $product->id,
                    'image_url' => $item['image'],
                ],
                [
                    'is_primary' => true,
                    'sort_order' => 1,
                ]
            );
        }
    }
}