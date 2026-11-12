<?php

namespace App\Http\Controllers;

//impor model catalog dan testimonial 
use App\Models\Catalog;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function home(){
        //mengambil data produk dari tabel catalogs melalui Model Catalog,
        $products = Catalog::orderBy('id', 'asc')->take(3)->get();
        $testimonials = Testimonial::orderBy('id', 'desc')->take(3)->get();

        //mengembalikan view home dengan kirim data produk dan testimonial
        return view('home', [
            'products' => $products,
            'testimonials' => $testimonials
        ]);
    }
}
