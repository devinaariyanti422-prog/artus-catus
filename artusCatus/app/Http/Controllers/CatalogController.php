<?php

namespace App\Http\Controllers;

use App\Models\Catalog;
use App\Models\Category;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search', '');

        $products = Catalog::with('category')
            ->where('name', 'like', '%' . $search . '%')
            ->orderByDesc('id')
            ->paginate(5)
            ->withQueryString();

        $categories = Category::withCount('catalogs')->orderBy('name')->get();
        $testimonials = Testimonial::with(['user', 'catalog'])->latest()->take(6)->get();

        return view('catalog', [
            'title' => 'Catalog | Artus Catus',
            'pagetitle' => 'Our Catalog',
            'subtitle' => 'Discover our handmade creations, made with love and attention to every detail.',
            'products' => $products,
            'categories' => $categories,
            'testimonials' => $testimonials,
        ]);
    }

    // Route Model Binding: Laravel otomatis mengambil Catalog berdasarkan {catalog}
    public function show(Catalog $catalog)
    {
        $catalog->load(['category', 'testimonials.user', 'images']);

        return view('catalog-detail', [
            'title' => $catalog->name . ' | Artus Catus',
            'product' => $catalog,
        ]);
    }
}
