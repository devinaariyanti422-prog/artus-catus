<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ProductVariantValue;
use App\Models\VariantOption;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductVariantController extends Controller
{
    public function index(Product $product)
    {
        $product->load(['category', 'variants.values.option', 'variants.inventory']);
        $options = VariantOption::orderBy('name')->get();

        return view('admin.variants.index', compact('product', 'options'));
    }

    public function store(Request $request, Product $product)
    {
        $data = $request->validate([
            'sku' => 'required|string|max:50|unique:product_variants,sku',
            'name' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'initial_stock' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
            'option_ids' => 'nullable|array',
            'option_ids.*' => 'nullable|exists:variant_options,id',
            'option_values' => 'nullable|array',
            'option_values.*' => 'nullable|string|max:100',
        ]);

        DB::transaction(function () use ($request, $product, $data) {
            // 1. Simpan varian baru
            $variant = ProductVariant::create([
                'product_id' => $product->id,
                'sku' => strtoupper(trim($data['sku'])),
                'name' => $data['name'],
                'price' => $data['price'],
                'is_active' => $request->boolean('is_active'),
            ]);

            // 2. Simpan pasangan jenis varian & nilainya (misal: Ukuran = 16cm)
            $this->saveOptionValues($variant, $request);

            // 3. Otomatis buatkan 1 record stok di tabel inventories
            $inventory = Inventory::create([
                'product_variant_id' => $variant->id,
                'name' => $product->name . ' - ' . $variant->name,
                'quantity' => (int) ($data['initial_stock'] ?? 10),
                'min_stock' => 5,
                'availability' => 'Tersedia',
            ]);
            $inventory->syncAvailability();
        });

        return redirect()->route('admin.products.variants.index', $product)
            ->with('success', 'Product variant and initial inventory added successfully.');
    }

    public function edit(Product $product, ProductVariant $variant)
    {
        if ($variant->product_id !== $product->id) {
            abort(404);
        }

        $variant->load('values.option');
        $options = VariantOption::orderBy('name')->get();

        return view('admin.variants.edit', compact('product', 'variant', 'options'));
    }

    public function update(Request $request, Product $product, ProductVariant $variant)
    {
        if ($variant->product_id !== $product->id) {
            abort(404);
        }

        $data = $request->validate([
            'sku' => 'required|string|max:50|unique:product_variants,sku,' . $variant->id,
            'name' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'is_active' => 'nullable|boolean',
            'option_ids' => 'nullable|array',
            'option_ids.*' => 'nullable|exists:variant_options,id',
            'option_values' => 'nullable|array',
            'option_values.*' => 'nullable|string|max:100',
        ]);

        DB::transaction(function () use ($request, $product, $variant, $data) {
            $variant->update([
                'sku' => strtoupper(trim($data['sku'])),
                'name' => $data['name'],
                'price' => $data['price'],
                'is_active' => $request->boolean('is_active'),
            ]);

            // Hapus nilai opsi lama lalu simpan ulang yang baru
            $variant->values()->delete();
            $this->saveOptionValues($variant, $request);

            // Sinkronkan nama stok di tabel inventories
            $variant->inventory?->update([
                'name' => $product->name . ' - ' . $variant->name,
            ]);
        });

        return redirect()->route('admin.products.variants.index', $product)
            ->with('success', 'Product variant updated successfully.');
    }

    public function destroy(Product $product, ProductVariant $variant)
    {
        if ($variant->product_id !== $product->id) {
            abort(404);
        }

        // Otomatis Soft Delete (mengisi deleted_at) karena Model memakai SoftDeletes
        $variant->delete();

        return redirect()->route('admin.products.variants.index', $product)
            ->with('success', 'Product variant archived (soft deleted).');
    }

    // Helper pribadi untuk menyimpan array pasangan option_ids[] & option_values[]
    private function saveOptionValues(ProductVariant $variant, Request $request): void
    {
        $optionIds = $request->input('option_ids', []);
        $optionValues = $request->input('option_values', []);

        foreach ($optionIds as $index => $optionId) {
            $value = trim((string) ($optionValues[$index] ?? ''));

            if ($optionId && $value !== '') {
                ProductVariantValue::updateOrCreate(
                    [
                        'product_variant_id' => $variant->id,
                        'variant_option_id' => $optionId,
                    ],
                    ['value' => $value]
                );
            }
        }
    }
}