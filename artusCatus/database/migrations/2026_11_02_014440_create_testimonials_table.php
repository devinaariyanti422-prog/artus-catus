<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    //dijalankan saat migration dijalanin
    public function up(): void
    {
        //Membuat tabel testimonials dan menentukan struktur kolomnya menggunakan Blueprint.
        Schema::create('testimonials', function (Blueprint $table) {
            //definisikan kolom2 yg akan dibuat di table testimonials
            $table->id();
            $table->string('name');
            $table->text('message');
            $table->unsignedTinyInteger('rating')->max(5);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    //dijalankan saat migration di rollback
    public function down(): void
    {
        //akan hapus tabel testimonials jika tabel nya ada
        Schema::dropIfExists('testimonials');
    }
};
