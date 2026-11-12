<?php

namespace App\Http\Controllers;

use App\Models\Catalog;
use App\Models\Testimonial;

class CatalogController extends Controller
{
    public function index(){
        //ambil 10 data produk dari tabel catalogs lewat model catalog
        $products = Catalog::take(10)->get();
        //ambil 6 data testimoni dari tabel testimonials lewat model testimonial
        $testimonials = Testimonial::take(6)->get();
        //kirim data produk dan testimoni ke view catalog.blade.php
        return view('catalog', [
            'title' => 'Catalog | Artus Catus',
            'pagetitle' => 'Our Catalog',
            'subtitle' => 'Discover our handmade creations, made with love and attention to every detail.',
            'products' => $products,
            'testimonials' => $testimonials
        ]);
    }
}