<?php

namespace App\Http\Controllers;

use App\Models\Catalog;
use App\Models\Category;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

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
        return view('admin', [
            'title' => 'Admin Panel | Artus Catus',
            'totalProducts' => Catalog::count(),
            'totalCategories' => Category::count(),
            'totalUsers' => User::count(),
            'totalTestimonials' => Testimonial::count(),
            'recentProducts' => Catalog::with('category')->latest()->take(5)->get(),
        ]);
    }
}
