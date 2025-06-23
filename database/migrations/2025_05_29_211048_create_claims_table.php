<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migrasi ini untuk membuat tabel claims (data klaim barang donasi)
return new class extends Migration
{
    /**
     * Jalankan migrasi: membuat tabel claims
     */
    public function up(): void
    {
        Schema::create('claims', function (Blueprint $table) {
            $table->id(); // Kolom id, primary key, auto increment
            $table->foreignId('item_id')->constrained('items')->onDelete('cascade'); // Relasi ke barang, jika barang dihapus maka klaimnya juga ikut terhapus
            $table->foreignId('receiver_id')->constrained('users')->onDelete('cascade'); // Relasi ke user (penerima), jika user dihapus maka klaimnya juga ikut terhapus
            $table->string('name'); // Nama penerima
            $table->string('email')->unique(); // Email penerima, harus unik
            $table->string('address'); // Alamat penerima
            $table->enum('status', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu'); // Status klaim
            $table->timestamp('claimed_at')->nullable(); // Waktu klaim dibuat, boleh kosong
            $table->timestamp('approved_at')->nullable(); // Waktu klaim disetujui, boleh kosong
            $table->timestamps(); // Kolom created_at & updated_at otomatis
        });
    }

    /**
     * Balikkan migrasi: hapus tabel claims
     */
    public function down(): void
    {
        Schema::dropIfExists('claims');
    }
};
