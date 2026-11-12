<?php

//File Migration ini digunakan untuk membuat tabel catalogs yang menyimpan informasi produk Artus Catus.

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    //dijalankan saat migration dijalanin
    //menjalankan perubahan pd database
    public function up(): void
    {
        //Membuat tabel catalogs dan menentukan struktur kolomnya menggunakan Blueprint.
        Schema::create('catalogs', function (Blueprint $table) {
        //definisikan kolom2 yg akan dibuat di table catalogs    
        //buat id sbg primary key yg berubah otomatis
            $table->id();
            $table->string('name');
            $table->text('description');
            $table->decimal('price', 8, 2);
            $table->string('image');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    //dijalankan saat migration di rollback (membatalkan perubahan)
    public function down(): void
    {
        //akan hapus tabel catalogs jika tabel nya ada
        Schema::dropIfExists('catalogs');
    }
};
