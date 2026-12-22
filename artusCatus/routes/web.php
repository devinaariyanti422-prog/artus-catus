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
use App\Http\Middleware\CustomerOnly;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductVariantController;
use App\Http\Controllers\VariantOptionController;
use App\Http\Controllers\InventoryController;

// === Public Routes ===
Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/about', [AboutUsController::class, 'about'])->name('about');
Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/catalog/{catalog}', [CatalogController::class, 'show'])->name('catalog.show');
Route::get('/categories/{category:slug}', [CategoryController::class, 'show'])->name('categories.show');
Route::get('/contact', [ContactController::class, 'contact'])->name('contact');

// === Guest Auth Routes (hanya untuk yang belum login) ===
Route::middleware('guest')->group(function () {
    Route::view('/login', 'login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
});

// === Authenticated Routes ===
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// === Customer Only Routes (role = 'user') ===
Route::middleware(['auth', CustomerOnly::class])->group(function () {
    Route::post('/testimonials', [TestimonialController::class, 'store'])->name('testimonials.store');
    // Hari 2 & 3: Cart, Checkout, My Orders, Reviews akan ditaruh di sini
});

// === Admin Only Routes (role = 'admin') ===
Route::middleware(['auth', AdminOnly::class])->group(function () {
    Route::redirect('/products', '/admin/products');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [DashboardController::class, 'admin'])->name('dashboard');

        // CRUD Produk + Aksi Galeri Multi-Foto
        Route::resource('products', ProductController::class);
        Route::patch('products/{product}/images/{image}/primary', [ProductController::class, 'setPrimaryImage'])
            ->name('products.images.primary');
        Route::delete('products/{product}/images/{image}', [ProductController::class, 'destroyImage'])
            ->name('products.images.destroy');
        // CRUD Jenis Varian Fleksibel (W-11)
        Route::get('variant-options', [VariantOptionController::class, 'index'])->name('variant-options.index');
        Route::post('variant-options', [VariantOptionController::class, 'store'])->name('variant-options.store');
        Route::put('variant-options/{variantOption}', [VariantOptionController::class, 'update'])->name('variant-options.update');
        Route::delete('variant-options/{variantOption}', [VariantOptionController::class, 'destroy'])->name('variant-options.destroy');

        // CRUD Varian Produk per Produk (W-11)
        Route::get('products/{product}/variants', [ProductVariantController::class, 'index'])->name('products.variants.index');
        Route::post('products/{product}/variants', [ProductVariantController::class, 'store'])->name('products.variants.store');
        Route::get('products/{product}/variants/{variant}/edit', [ProductVariantController::class, 'edit'])->name('products.variants.edit');
        Route::put('products/{product}/variants/{variant}', [ProductVariantController::class, 'update'])->name('products.variants.update');
        Route::delete('products/{product}/variants/{variant}', [ProductVariantController::class, 'destroy'])->name('products.variants.destroy');   
        // Manajemen Stok Inventory (W-12)
        Route::get('inventories', [InventoryController::class, 'index'])->name('inventories.index');
        Route::patch('inventories/{inventory}', [InventoryController::class, 'update'])->name('inventories.update');              
    });
});