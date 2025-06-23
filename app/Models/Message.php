<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model Message (Pesan/Feedback)
 *
 * Model ini digunakan untuk menyimpan pesan atau feedback dari pengguna.
 * Contoh: kritik, saran, atau pertanyaan dari user.
 */
class Message extends Model
{
    /**
     * Kolom yang bisa diisi langsung dari form (mass assignment)
     */
    protected $fillable = ['sender_id', 'name', 'email', 'messages'];

    /**
     * Relasi ke model User (Pengirim Pesan)
     *
     * Relasi: Many-to-One (Banyak ke Satu)
     * Artinya: Banyak pesan bisa dikirim oleh satu user
     *
     * Cara menggunakan di view:
     * - {{ $message->user->nama }} // Tampilkan nama pengirim pesan
     * - {{ $message->user->email }} // Tampilkan email pengirim
     *
     * Contoh di sistem:
     * - Di halaman messages: {{ $message->messages }} (isi pesan)
     * - Di form edit: {{ $message->messages }} (untuk textarea)
     * - Di halaman show: {{ old('description', $message->messages) }}
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }
}
