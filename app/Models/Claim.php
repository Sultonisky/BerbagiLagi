<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model Claim (Klaim)
 * 
 * Model ini digunakan untuk mengelola klaim barang oleh penerima
 * Ketika seseorang ingin mengklaim barang, data klaim disimpan di sini
 */
class Claim extends Model
{
    /**
     * Kolom yang bisa diisi secara massal (mass assignment)
     * Artinya kolom ini bisa diisi langsung dari form atau array
     */
    protected $fillable = [
        'item_id',        // ID barang yang diklaim
        'receiver_id',    // ID penerima yang mengklaim
        'name',           // Nama penerima
        'email',          // Email penerima
        'address',        // Alamat penerima
        'status',         // Status klaim (menunggu, disetujui, ditolak)
        'claimed_at',     // Waktu klaim dibuat
        'approved_at'     // Waktu klaim disetujui
    ];

    /**
     * Konversi tipe data kolom
     * Mengubah string menjadi objek DateTime untuk kolom tanggal
     */
    protected $casts = [
        'claimed_at' => 'datetime',   // Waktu klaim dibuat
        'approved_at' => 'datetime',  // Waktu klaim disetujui
    ];

    /**
     * Relasi ke model Item (Barang)
     * 
     * Relasi: Many-to-One (Banyak ke Satu)
     * Artinya: Banyak klaim bisa mengacu ke 1 barang yang sama
     * 
     * Cara menggunakan di view:
     * - {{ $claim->item->name }} // Tampilkan nama barang yang diklaim
     * 
     * Contoh di sistem:
     * - Di halaman claims: {{ $claim->item->name }}
     * - Di notifikasi navbar: Item "{{ $notif->item->name }}" diklaim oleh {{ $notif->user->nama }}
     * - Di history: {{ $claim->item->name }}
     */
    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    /**
     * Relasi ke model User (Pengguna)
     * 
     * Relasi: Many-to-One (Banyak ke Satu)
     * Artinya: Banyak klaim bisa dibuat oleh 1 pengguna yang sama
     * 
     * Cara menggunakan di view:
     * - {{ $claim->user->nama }} // Tampilkan nama pengguna yang mengklaim
     * - {{ $claim->user->nama ?? '-' }} // Dengan fallback jika kosong
     * 
     * Contoh di sistem:
     * - Di halaman claims: {{ $claim->user->nama }}
     * - Di notifikasi navbar: Item "{{ $notif->item->name }}" diklaim oleh {{ $notif->user->nama }}
     * - Di history: {{ $claim->user->nama ?? '-' }}
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }
}
