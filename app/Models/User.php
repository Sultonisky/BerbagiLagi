<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

/**
 * Model User (Pengguna)
 *
 * Model ini digunakan untuk menyimpan data user, baik admin, donatur, maupun penerima.
 *
 * Contoh kolom: nama, email, password, alamat, role, foto, dll.
 */
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Kolom yang bisa diisi langsung dari form (mass assignment)
     */
    protected $fillable = [
        'nama',      // Nama user
        'email',     // Email user
        'phone',     // Nomor telepon
        'password',  // Password user
        'address',   // Alamat user
        'role',      // Peran user (admin, donatur, penerima)
        'foto',      // Foto profil
    ];

    /**
     * Kolom yang disembunyikan saat data user diubah ke array/JSON
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Kolom yang otomatis diubah ke tipe data tertentu
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Relasi: User sebagai Donatur (barang yang didonasikan user ini)
     *
     * Relasi: One-to-Many (Satu ke Banyak)
     * Artinya: 1 user bisa mendonasikan banyak barang
     *
     * Cara menggunakan di controller:
     * - $user->donatedItems // Ambil semua barang yang didonasikan user
     * - $user->donatedItems()->where('status', 'tersedia')->get() // Barang yang masih tersedia
     *
     * Contoh di sistem:
     * - Untuk menampilkan barang yang didonasikan user tertentu
     * - Untuk dashboard admin melihat barang dari donatur tertentu
     */
    public function donatedItems()
    {
        return $this->hasMany(Item::class, 'user_id');
    }

    /**
     * Relasi: User sebagai Pengklaim (klaim yang pernah dibuat user ini)
     *
     * Relasi: One-to-Many (Satu ke Banyak)
     * Artinya: 1 user bisa mengklaim banyak barang
     *
     * Cara menggunakan di controller:
     * - $user->claims // Ambil semua klaim yang pernah dibuat user
     * - $user->claims()->where('status', 'menunggu')->get() // Klaim yang masih menunggu
     *
     * Contoh di sistem:
     * - Untuk menampilkan riwayat klaim user
     * - Untuk mengecek apakah user sudah pernah mengklaim barang tertentu
     */
    public function claims()
    {
        return $this->hasMany(Claim::class);
    }

    /**
     * Relasi: User ke Pesan/Feedback
     *
     * Relasi: One-to-Many (Satu ke Banyak)
     * Artinya: 1 user bisa mengirim banyak pesan/feedback
     *
     * Cara menggunakan di controller:
     * - $user->messages // Ambil semua pesan dari user
     * - $user->messages()->latest()->get() // Pesan terbaru dulu
     *
     * Contoh di sistem:
     * - Untuk menampilkan riwayat feedback dari user tertentu
     * - Untuk dashboard admin melihat feedback dari user
     */
    public function messages()
    {
        return $this->hasMany(Message::class);
    }
}
