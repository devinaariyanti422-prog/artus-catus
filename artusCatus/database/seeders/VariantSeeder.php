<?php

namespace Database\Seeders;

use App\Models\Inventory;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ProductVariantValue;
use App\Models\VariantOption;
use Illuminate\Database\Seeder;

class VariantSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat jenis varian fleksibel
        $ukuran = VariantOption::firstOrCreate(['name' => 'Ukuran']);
        $warna = VariantOption::firstOrCreate(['name' => 'Warna']);
        $kait = VariantOption::firstOrCreate(['name' => 'Tipe Kait']);
        $frame = VariantOption::firstOrCreate(['name' => 'Frame']);

        $products = Product::with('category')->get();

        foreach ($products as $index => $product) {
            $catSlug = $product->category?->slug;

            // Tentukan 2 contoh varian sesuai kategori produk
            if ($catSlug === 'painting') {
                $variantDefs = [
                    ['suffix' => 'BLK', 'name' => 'Frame Hitam (13x18cm)', 'price' => $product->base_price, 'qty' => 10, 'opts' => [$frame->id => 'Hitam', $ukuran->id => '13x18cm']],
                    ['suffix' => 'WHT', 'name' => 'Frame Putih (13x18cm)', 'price' => $product->base_price + 10000, 'qty' => 3, 'opts' => [$frame->id => 'Putih', $ukuran->id => '13x18cm']],
                ];
            } elseif ($catSlug === 'bracelet') {
                $variantDefs = [
                    ['suffix' => '16', 'name' => 'Ukuran 16cm', 'price' => $product->base_price, 'qty' => 15, 'opts' => [$ukuran->id => '16cm']],
                    ['suffix' => '18', 'name' => 'Ukuran 18cm', 'price' => $product->base_price + 5000, 'qty' => ($index === 9 ? 0 : 4), 'opts' => [$ukuran->id => '18cm']],
                ];
            } else {
                // Phone Charm & Bag Charm
                $variantDefs = [
                    ['suffix' => 'SLV', 'name' => 'Kait Silver', 'price' => $product->base_price, 'qty' => 12, 'opts' => [$kait->id => 'Silver', $warna->id => 'Original']],
                    ['suffix' => 'GLD', 'name' => 'Kait Gold', 'price' => $product->base_price + 5000, 'qty' => 2, 'opts' => [$kait->id => 'Gold', $warna->id => 'Original']],
                ];
            }

            foreach ($variantDefs as $def) {
                $sku = sprintf('AC-%03d-%s', $product->id, $def['suffix']);

                $variant = ProductVariant::firstOrCreate(
                    ['sku' => $sku],
                    [
                        'product_id' => $product->id,
                        'name' => $def['name'],
                        'price' => $def['price'],
                        'is_active' => true,
                    ]
                );

                foreach ($def['opts'] as $optionId => $val) {
                    ProductVariantValue::firstOrCreate(
                        [
                            'product_variant_id' => $variant->id,
                            'variant_option_id' => $optionId,
                        ],
                        ['value' => $val]
                    );
                }

                $inventory = Inventory::firstOrCreate(
                    ['product_variant_id' => $variant->id],
                    [
                        'name' => $product->name . ' - ' . $def['name'],
                        'quantity' => $def['qty'],
                        'min_stock' => 5,
                        'availability' => 'Tersedia',
                    ]
                );

                // Hitung otomatis status: Tersedia / Hampir habis / Habis
                $inventory->syncAvailability();
            }
        }
    }
}