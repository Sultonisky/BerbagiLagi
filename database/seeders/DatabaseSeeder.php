<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Item;
use App\Models\User;
use App\Models\Claim;
use App\Models\Category;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ==========================================
        // SEEDER USER (ADMIN & PENERIMA)
        // ==========================================
        User::create([
            'nama' => 'admin123',
            'email' => 'admin123@gmail.com',
            'phone' => '08236543211',
            'password' => bcrypt('admin123'),
            'address' => 'Jakarta',
            'role' => 'admin',
            'foto' => '',
        ]);

        User::create([
            'nama' => 'user123',
            'email' => 'user123@gmail.com',
            'phone' => '09876543211',
            'password' => bcrypt('user123'),
            'address' => 'Jakarta',
            'role' => 'penerima',
            'foto' => '',
        ]);

        User::create([
            'nama' => 'user_penerima',
            'email' => 'yayasanjakartaberkah@gmail.com',
            'phone' => '00816543211',
            'password' => bcrypt('yayasana123'),
            'address' => 'Jakarta',
            'role' => 'penerima',
            'foto' => '',
        ]);

        // User Penerima Tambahan (Dummy)
        User::create([
            'nama' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '081234567890',
            'password' => bcrypt('password'),
            'address' => 'Bandung',
            'role' => 'penerima',
            'foto' => '',
        ]);

        User::create([
            'nama' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'phone' => '081234567891',
            'password' => bcrypt('password'),
            'address' => 'Surabaya',
            'role' => 'penerima',
            'foto' => '',
        ]);

        // ==========================================
        // SEEDER CATEGORY
        // ==========================================
        Category::create(['name' => 'Celana']);
        Category::create(['name' => 'Baju']);
        Category::create(['name' => 'Jacket']);
        Category::create(['name' => 'Sepatu']);
        Category::create(['name' => 'Sandal']);

        // ==========================================
        // SEEDER ITEM (DENGAN GAMBAR ASSET)
        // ==========================================
        Item::create([
            'user_id' => '1',
            'category_id' => '1',
            'name' => 'Celana Jeans Denim Premium',
            'description' => 'Celana jeans denim dengan kualitas premium, masih sangat layak pakai.',
            'condition' => 'Sangat Bagus',
            'status' => 'tersedia',
            'foto' => 'jeans.jpg'
        ]);

        Item::create([
            'user_id' => '1',
            'category_id' => '2',
            'name' => 'Baju Batik Solo',
            'description' => 'Baju batik motif solo, ukuran L, bahan katun adem.',
            'condition' => 'Bagus',
            'status' => 'tersedia',
            'foto' => 'Rectangle (4).png'
        ]);

        Item::create([
            'user_id' => '1',
            'category_id' => '2',
            'name' => 'Kemeja Casual Pria',
            'description' => 'Kemeja casual warna biru muda, ukuran XL.',
            'condition' => 'Bagus',
            'status' => 'tersedia',
            'foto' => 'Rectangle (5).png'
        ]);

        Item::create([
            'user_id' => '1',
            'category_id' => '3',
            'name' => 'Jaket Bomber Hitam',
            'description' => 'Jaket bomber warna hitam, bahan tebal cocok untuk cuaca dingin.',
            'condition' => 'Sangat Bagus',
            'status' => 'proses', // Sedang dalam proses claim
            'foto' => 'jaket-hitam.jpg'
        ]);

        Item::create([
            'user_id' => '1',
            'category_id' => '4',
            'name' => 'Sepatu Sneakers Putih',
            'description' => 'Sepatu sneakers warna putih, ukuran 42, kondisi 90%.',
            'condition' => 'Bagus',
            'status' => 'tersedia',
            'foto' => 'sepatu-putih.jpg'
        ]);

        Item::create([
            'user_id' => '1',
            'category_id' => '5',
            'name' => 'Sandal Gunung Coklat',
            'description' => 'Sandal gunung warna coklat, kuat dan awet.',
            'condition' => 'Bagus',
            'status' => 'tersedia',
            'foto' => 'sandal-coklat.jpg'
        ]);

        // ==========================================
        // SEEDER CLAIM (DUMMY)
        // ==========================================
        // Claim untuk Jaket Bomber Hitam (Item ID 4) oleh Budi Santoso (User ID 4)
        Claim::create([
            'item_id' => 4,
            'receiver_id' => 4,
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'address' => 'Jl. Merdeka No. 10, Bandung',
            'status' => 'menunggu',
            'claimed_at' => now(),
        ]);

        // Claim tambahan untuk history (Sudah Disetujui)
        // Kita buat item baru yang statusnya sudah 'diterima'
        $itemHistory = Item::create([
            'user_id' => '1',
            'category_id' => '2',
            'name' => 'Kaos Polos Putih',
            'description' => 'Kaos polos putih ukuran M.',
            'condition' => 'Bagus',
            'status' => 'didonasikan',
            'foto' => 'Rectangle (4).png'
        ]);

        Claim::create([
            'item_id' => $itemHistory->id,
            'receiver_id' => 5, // Siti Aminah
            'name' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'address' => 'Jl. Pahlawan No. 5, Surabaya',
            'status' => 'disetujui',
            'claimed_at' => now()->subDays(2),
            'approved_at' => now()->subDay(),
        ]);
    }
}
