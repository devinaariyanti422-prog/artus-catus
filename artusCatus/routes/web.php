<?php

//mengatur URL atau alamat halaman website serta mengarahkan request dari pengguna ke Controller

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutUsController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\ContactController;

//waktu user akses url '/', maka akan memanggil method home di HomeController
Route::get('/', [HomeController::class, 'home']);
Route::get('/about', [AboutUsController::class, 'about']);
Route::get('/catalog', [CatalogController::class, 'index']);
Route::get('/contact', [ContactController::class, 'contact']);