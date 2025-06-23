<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migrasi ini untuk membuat tabel items (data barang donasi)
return new class extends Migration
{
    /**
     * Jalankan migrasi: membuat tabel items
     */
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id(); // Kolom id, primary key, auto increment
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Relasi ke user (donatur), jika user dihapus maka barangnya juga ikut terhapus
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete(); // Relasi ke kategori, jika kategori dihapus maka kolom ini jadi null
            $table->string('name'); // Nama barang
            $table->text('description')->nullable(); // Deskripsi barang, boleh kosong
            $table->string('condition')->nullable(); // Kondisi barang, boleh kosong
            $table->enum('status', ['tersedia', 'proses', 'didonasikan'])->default('tersedia'); // Status barang
            $table->string('foto')->nullable(); // Foto barang, boleh kosong
            $table->timestamps(); // Kolom created_at & updated_at otomatis
        });
    }

    /**
     * Balikkan migrasi: hapus tabel items
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
