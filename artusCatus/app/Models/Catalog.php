<?php

//Model berfungsi sebagai penghubung antara aplikasi dengan
//database untuk mengambil, menyimpan, mengubah, dan menghapus data.

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

//model catalog utk ngelola data produk & berinteraksi dgn table catalogs
class Catalog extends Model
{
    //utk nentuin kolom yg boleh diisi pake mass assignment
    protected $fillable = [
        'name',
        'description',
        'price',
        'image'
    ];
}

//mass assignment : ngisi beberapa kolom database sekaligus pke  satu array data
//lewat Eloquent Model di Laravel.
