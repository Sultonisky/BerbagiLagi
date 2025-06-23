<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model Category (Kategori)
 * 
 * Model ini digunakan untuk mengelola kategori barang donasi
 * Contoh kategori: Baju, Celanan, Sepatu, dll.
 */
class Category extends Model
{
    /**
     * Kolom yang bisa diisi secara massal (mass assignment)
     * Artinya kolom ini bisa diisi langsung dari form atau array
     */
    protected $fillable = ['name'];

    /**
     * Relasi ke model Item (Barang)
     * 
     * Relasi: One-to-Many (Satu ke Banyak)
     * Artinya: 1 kategori bisa memiliki banyak barang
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
    public function items()
    {
        return $this->hasMany(Item::class);
    }
}
