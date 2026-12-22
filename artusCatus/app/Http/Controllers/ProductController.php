<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search', '');

        $products = Product::with(['category', 'primaryImage'])
            ->withCount(['images', 'variants'])
            ->where('name', 'like', '%' . $search . '%')
            ->orderByDesc('id')
            ->paginate(5)
            ->withQueryString();

        return view('products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:150',
            'description' => 'required|string',
            'base_price' => 'required|numeric|min:0',
            'estimated_days' => 'required|integer|min:1|max:30',
            'is_available' => 'nullable|boolean',
            'images' => 'required|array|min:1',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        DB::transaction(function () use ($request, $data) {
            $product = Product::create([
                'category_id' => $data['category_id'],
                'name' => $data['name'],
                'slug' => $this->generateUniqueSlug($data['name']),
                'description' => $data['description'],
                'base_price' => $data['base_price'],
                'estimated_days' => $data['estimated_days'],
                'is_available' => $request->boolean('is_available'),
            ]);

            $firstImagePath = null;

            foreach ($request->file('images') as $index => $file) {
                $path = $file->store('products', 'public');

                if ($index === 0) {
                    $firstImagePath = $path;
                }

                ProductImage::create([
                    'product_id' => $product->id,
                    'image_url' => $path,
                    'is_primary' => $index === 0,
                    'sort_order' => $index + 1,
                ]);
            }

            // Sinkronkan juga ke kolom lama `products.image` agar view lama tetap aman
            if ($firstImagePath) {
                $product->update(['image' => $firstImagePath]);
            }
        });

        return redirect()->route('admin.products.index')
            ->with('success', 'Product and gallery images added successfully.');
    }

    public function show(Product $product)
    {
        return redirect()->route('catalog.show', $product->id);
    }

    public function edit(Product $product)
    {
        $product->load('images');
        $categories = Category::orderBy('name')->get();

        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:150',
            'description' => 'required|string',
            'base_price' => 'required|numeric|min:0',
            'estimated_days' => 'required|integer|min:1|max:30',
            'is_available' => 'nullable|boolean',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        DB::transaction(function () use ($request, $product, $data) {
            $product->update([
                'category_id' => $data['category_id'],
                'name' => $data['name'],
                'slug' => $this->generateUniqueSlug($data['name'], $product->id),
                'description' => $data['description'],
                'base_price' => $data['base_price'],
                'estimated_days' => $data['estimated_days'],
                'is_available' => $request->boolean('is_available'),
            ]);

            if ($request->hasFile('images')) {
                $hasPrimary = $product->images()->where('is_primary', true)->exists();
                $nextOrder = ((int) $product->images()->max('sort_order')) + 1;

                foreach ($request->file('images') as $index => $file) {
                    $path = $file->store('products', 'public');
                    $isPrimary = (! $hasPrimary && $index === 0);

                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_url' => $path,
                        'is_primary' => $isPrimary,
                        'sort_order' => $nextOrder + $index,
                    ]);

                    if ($isPrimary) {
                        $product->update(['image' => $path]);
                        $hasPrimary = true;
                    }
                }
            }
        });

        return redirect()->route('admin.products.edit', $product)
            ->with('success', 'Product updated successfully.');
    }

    public function setPrimaryImage(Product $product, ProductImage $image)
    {
        // Keamanan: pastikan foto ini benar-benar milik produk tersebut
        if ($image->product_id !== $product->id) {
            abort(404);
        }

        DB::transaction(function () use ($product, $image) {
            $product->images()->update(['is_primary' => false]);
            $image->update(['is_primary' => true]);
            $product->update(['image' => $image->image_url]);
        });

        return back()->with('success', 'Primary image updated.');
    }

    public function destroyImage(Product $product, ProductImage $image)
    {
        if ($image->product_id !== $product->id) {
            abort(404);
        }

        $wasPrimary = $image->is_primary;
        $pathToDelete = $image->image_url;

        $image->delete();
        Storage::disk('public')->delete($pathToDelete);

        // Kalau yang dihapus adalah foto utama, otomatis jadikan foto berikutnya sebagai utama
        if ($wasPrimary) {
            $nextImage = $product->images()->first();

            if ($nextImage) {
                $nextImage->update(['is_primary' => true]);
                $product->update(['image' => $nextImage->image_url]);
            } else {
                $product->update(['image' => null]);
            }
        }

        return back()->with('success', 'Gallery image deleted.');
    }

    public function destroy(Product $product)
    {
        $product->load('images');

        // Hapus semua file foto fisik di folder storage/app/public/products
        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->image_url);
        }

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Product and all its gallery images deleted.');
    }

    // Helper pribadi untuk membuat slug yang selalu unik (misal: blue-cover, blue-cover-2)
    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 2;

        while (
            Product::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}