<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migrasi ini untuk membuat tabel users (data semua pengguna)
return new class extends Migration
{
    /**
     * Jalankan migrasi: membuat tabel users
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id(); // Kolom id, primary key, auto increment
            $table->string('nama'); // Nama lengkap user
            $table->string('email')->unique(); // Email user, harus unik
            $table->string('phone')->nullable(); // Nomor telepon, boleh kosong
            $table->string('password'); // Password user (disimpan dalam bentuk hash)
            $table->text('address')->nullable(); // Alamat user, boleh kosong
            $table->enum('role', ['admin', 'penerima'])->default('penerima'); // Peran user, default penerima
            $table->string('foto')->nullable(); // Foto profil user, boleh kosong
            $table->rememberToken(); // Token untuk fitur "remember me" saat login
            $table->timestamps(); // Kolom created_at & updated_at otomatis
        });
    }

    /**
     * Balikkan migrasi: hapus tabel users
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
