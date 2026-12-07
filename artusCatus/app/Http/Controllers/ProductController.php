<?php

namespace App\Http\Controllers;

use App\Models\Catalog;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search', '');
        $products = Catalog::with('category')
            ->where('name', 'like', '%' . $search . '%')
            ->orderBy('id')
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
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'image' => 'required|image|max:2048',
        ]);

        $data['image'] = $request->file('image')
            ->store('products', 'public');

        Catalog::create($data);

        return redirect('/products')->with('success', 'Product added successfully.');
    }

    public function show(Catalog $product)
    {
        return redirect()->route('catalog.show', $product);
    }

    public function edit(Catalog $product)
    {
        $categories = Category::orderBy('name')->get();
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Catalog $product)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:2048',
        ]);

        $product->category_id = $data['category_id'];
        $product->name = $data['name'];
        $product->description = $data['description'];
        $product->price = $data['price'];

        if ($request->hasFile('image')) {
            $old = $product->image;
            $product->image = $request->file('image')
                ->store('products', 'public');
            $product->save();
            if ($old) {
                Storage::disk('public')->delete($old);
            }
        } else {
            $product->save();
        }

        return redirect('/products')->with('success', 'Product updated successfully.');
    }

    public function destroy(Catalog $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect('/products')->with('success', 'Product deleted successfully.');
    }
}
