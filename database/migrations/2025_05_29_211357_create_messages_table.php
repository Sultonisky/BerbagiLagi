<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

// Migrasi ini untuk membuat tabel messages (data pesan/feedback dari user)
return new class extends Migration
{
    /**
     * Jalankan migrasi: membuat tabel messages
     */
    public function up(): void
    {
        Schema::create('messages', function (Blueprint $table) {
            $table->id(); // Kolom id, primary key, auto increment
            $table->foreignId('sender_id')->constrained('users')->onDelete('cascade'); // Relasi ke user (pengirim pesan), jika user dihapus maka pesannya juga ikut terhapus
            $table->string('name'); // Nama pengirim pesan
            $table->string('email')->unique(); // Email pengirim, harus unik
            $table->text('messages'); // Isi pesan/feedback
            $table->timestamps(); // Kolom created_at & updated_at otomatis
        });
    }

    /**
     * Balikkan migrasi: hapus tabel messages
     */
    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
