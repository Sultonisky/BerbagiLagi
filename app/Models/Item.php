<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\ItemStatusLog;

/**
 * Model Item (Barang Donasi)
 *
 * Model ini digunakan untuk menyimpan data barang yang akan didonasikan.
 * Contoh: baju, sepatu, buku, dll.
 */
class Item extends Model
{
    /**
     * Kolom yang bisa diisi langsung dari form (mass assignment)
     */
    protected $fillable = [
        'name',         // Nama barang
        'description',  // Deskripsi barang
        'condition',    // Kondisi barang
        'category_id',  // Kategori barang
        'user_id',      // Donatur (yang menginput barang)
        'status',       // Status barang (tersedia, proses, didonasikan)
        'foto',         // Foto barang
    ];

    /**
     * Relasi ke model Category (Kategori)
     *
     * Relasi: Many-to-One (Banyak ke Satu)
     * Artinya: Banyak barang bisa punya 1 kategori
     *
     * Cara menggunakan di view:
     * - {{ $item->category->name }} // Tampilkan nama kategori barang
     * - {{ $item->category->name ?? '-' }} // Dengan fallback jika kosong
     *
     * Contoh di sistem:
     * - Di dashboard: {{ $item->category->name }}
     * - Di halaman items: {{ $item->category->name ?? '-' }}
     * - Di form claim: {{ $item->category->name }}
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relasi ke model User (Donatur)
     *
     * Relasi: Many-to-One (Banyak ke Satu)
     * Artinya: Banyak barang bisa dimiliki/didonasikan oleh 1 user
     *
     * Cara menggunakan di view:
     * - {{ $item->user->nama }} // Tampilkan nama donatur
     * - {{ $item->user->nama ?? '-' }} // Dengan fallback jika kosong
     * - {{ $item->user->address }} // Tampilkan alamat donatur
     *
     * Contoh di sistem:
     * - Di dashboard: {{ $item->user->nama ?? '-' }}
     * - Di halaman items: {{ $item->user->address }}
     * - Di form claim: {{ $item->user->phone }} (untuk WhatsApp)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi ke model Claim (Klaim)
     *
     * Relasi: One-to-Many (Satu ke Banyak)
     * Artinya: 1 barang bisa diklaim oleh banyak orang (tapi biasanya hanya satu yang disetujui)
     *
     * Cara menggunakan di controller:
     * - $item->claims // Ambil semua klaim untuk barang ini
     * - $item->claims()->where('status', 'menunggu')->get() // Klaim yang menunggu
     *
     * Contoh di sistem:
     * - Untuk mengecek apakah barang sudah diklaim
     * - Untuk menampilkan riwayat klaim barang
     */
    public function claims()
    {
        return $this->hasMany(Claim::class);
    }

    /**
     * Accessor untuk mendapatkan URL foto barang
     * Mendukung foto dari seeder (admin_assets) dan upload manual (storage)
     */
    public function getFotoUrlAttribute()
    {
        // Jika tidak ada foto
        if (!$this->foto) {
            return asset('admin_assets/img/undraw_posting_photo.svg');
        }

        // Cek apakah foto ada di folder admin_assets/img/barang (Data Seeder)
        if (file_exists(public_path('admin_assets/img/barang/' . $this->foto))) {
            return asset('admin_assets/img/barang/' . $this->foto);
        }

        // Cek apakah foto ada di folder admin_assets/img (Data Seeder alternative path)
        if (file_exists(public_path('admin_assets/img/' . $this->foto))) {
            return asset('admin_assets/img/' . $this->foto);
        }

        // Jika tidak ada di assets, maka ambil dari storage (Upload Manual)
        return asset('storage/' . $this->foto);
    }
}
