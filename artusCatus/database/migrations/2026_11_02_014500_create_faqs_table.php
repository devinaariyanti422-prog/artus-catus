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
        //Membuat tabel faqs dan menentukan struktur kolomnya menggunakan Blueprint.
        Schema::create('faqs', function (Blueprint $table) {
            //definisikan kolom2 yg akan dibuat di table faqs
            $table->id();
            $table->string('question');
            $table->text('answer');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    //dijalankan saat migration di rollback
    public function down(): void
    {
        //akan hapus tabel faqs jika tabel nya ada
        Schema::dropIfExists('faqs');
    }
};
