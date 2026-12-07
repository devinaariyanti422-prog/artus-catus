<?php

use App\Http\Controllers\AboutUsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TestimonialController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/about', [AboutUsController::class, 'about'])->name('about');
Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/catalog/{catalog}', [CatalogController::class, 'show'])->name('catalog.show');
Route::get('/categories/{category:slug}', [CategoryController::class, 'show'])->name('categories.show');
Route::get('/contact', [ContactController::class, 'contact'])->name('contact');

// Login routes (sesuai PPT Login & Middleware)
Route::view('/login', 'login')->name('login');
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1');

// Protected routes (harus login)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/testimonials', [TestimonialController::class, 'store'])->name('testimonials.store');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Admin only routes (harus login & role === 'admin')
Route::middleware(['auth', AdminOnly::class])->group(function () {
    Route::get('/admin', [DashboardController::class, 'admin'])->name('admin');
    Route::resource('products', ProductController::class);
});
