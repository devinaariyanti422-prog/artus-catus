<?php

namespace App\Http\Controllers;

use App\Models\Catalog;
use App\Models\Category;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Inventory;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return redirect('/admin');
        }

        $products = Catalog::orderBy('name')->get();
        $myTestimonials = $user->testimonials()->with('catalog')->latest()->get();

        return view('dashboard', [
            'title' => 'Dashboard | Artus Catus',
            'user' => $user,
            'products' => $products,
            'myTestimonials' => $myTestimonials,
        ]);
    }

    public function admin()
    {
        $lowStockQuery = Inventory::whereHas('variant')
            ->whereIn('availability', ['Hampir habis', 'Habis']);

        return view('admin', [
            'title' => 'Admin Panel | Artus Catus',
            'totalProducts' => Catalog::count(),
            'totalCategories' => Category::count(),
            'totalUsers' => User::count(),
            'totalTestimonials' => Testimonial::count(),
            'lowStockCount' => (clone $lowStockQuery)->count(),
            'lowStockItems' => $lowStockQuery
                ->with('variant.product')
                ->orderBy('quantity')
                ->take(5)
                ->get(),
            'recentProducts' => Catalog::with('category')->latest()->take(5)->get(),
        ]);
    }
}
