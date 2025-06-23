<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migrasi ini untuk membuat tabel categories (data kategori barang)
return new class extends Migration
{
    /**
     * Jalankan migrasi: membuat tabel categories
     */
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id(); // Kolom id, primary key, auto increment
            $table->string('name'); // Nama kategori, misal: Baju, Sepatu, dll
            $table->timestamps(); // Kolom created_at & updated_at otomatis
        });
    }

    /**
     * Balikkan migrasi: hapus tabel categories
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
