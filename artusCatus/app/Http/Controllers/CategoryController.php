<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // Route Model Binding + ORM Relationship ($category->catalogs())
    public function show(Request $request, Category $category)
    {
        $search = $request->query('search', '');

        $products = $category->catalogs()
            ->with('category')
            ->where('name', 'like', '%' . $search . '%')
            ->orderBy('id')
            ->paginate(5)
            ->withQueryString();

        $categories = Category::withCount('catalogs')->orderBy('name')->get();

        return view('category-show', [
            'title' => $category->name . ' | Artus Catus',
            'category' => $category,
            'categories' => $categories,
            'products' => $products,
        ]);
    }
}
