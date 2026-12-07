<?php

namespace Database\Seeders;

use App\Models\Catalog;
use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Painting',
                'slug' => 'painting',
                'description' => 'Hand-painted table ornaments and mini canvas art.',
            ],
            [
                'name' => 'Phone Charm',
                'slug' => 'phone-charm',
                'description' => 'Dainty handmade charms to elevate your phone case.',
            ],
            [
                'name' => 'Bag Charm',
                'slug' => 'bag-charm',
                'description' => 'Playful and elegant handmade charms for your bags.',
            ],
            [
                'name' => 'Bracelet',
                'slug' => 'bracelet',
                'description' => 'Handmade glass bead, crystal, and rosary bracelets.',
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }

        // Hubungkan produk yang sudah ada ke kategori yang sesuai
        $productCategoryMap = [
            'painting' => ['Strength within solitude'],
            'phone-charm' => ['Blue Cover', 'Observations of Strategy'],
            'bag-charm' => ['Lilas Whispers bag charm', 'Crimson Fantasy bag charm'],
            'bracelet' => [
                'Purple Labradorite Rosary Bracelet',
                'Rosie Mocha Rosary Bracelet',
                'Blue Coral Bracelet',
                'Matcha Beryl Bracelet',
                'Shadow Bracelet',
            ],
        ];

        foreach ($productCategoryMap as $slug => $names) {
            $category = Category::where('slug', $slug)->first();
            if ($category) {
                Catalog::whereIn('name', $names)
                    ->whereNull('category_id')
                    ->update(['category_id' => $category->id]);
            }
        }

        // Sesuaikan path gambar lama agar konsisten dengan storage:link ('products/...')
        foreach (Catalog::all() as $catalog) {
            if ($catalog->image && str_starts_with($catalog->image, 'images/products/')) {
                $catalog->image = str_replace('images/products/', 'products/', $catalog->image);
                $catalog->save();
            }
        }
    }
}
