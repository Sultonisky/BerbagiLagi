<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\User;
use App\Models\Claim;
use App\Models\Message;
use Illuminate\Http\Request;

/**
 * Dashboard Controller
 * 
 * Controller ini menangani semua logika yang berkaitan dengan halaman dashboard
 * seperti menampilkan statistik, data terbaru, dan ringkasan sistem
 */
class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard utama
     * 
     * Method ini akan menampilkan dashboard yang berbeda berdasarkan role user:
     * - Admin: melihat semua data sistem
     * - Penerima: hanya melihat data yang relevan untuk penerima
     * 
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Ambil user yang sedang login untuk menentukan role dan akses
        $user = auth()->user();

        // Hitung total user/penerima berdasarkan role user yang login
        // Jika admin, tampilkan semua user. Jika penerima, hanya tampilkan penerima
        $totalUsersOrPenerima = $user->role === 'admin'
            ? User::count() // Admin melihat semua user
            : User::where('role', 'penerima')->count(); // Penerima hanya melihat sesama penerima

        // Ambil 5 item terbaru yang dikelola oleh admin
        // Include relasi category dan user untuk efisiensi query
        $latestItems = Item::with(['category', 'user'])
            ->whereHas('user', function ($query) {
                $query->where('role', 'admin'); // Hanya item yang dikelola admin
            })
            ->latest() // Urutkan dari yang terbaru
            ->take(5) // Ambil 5 data teratas
            ->get();

        // Tampilkan halaman dashboard dengan data yang diperlukan
        return view('backend.dashboard.dashboard', [
            'totalUsersOrPenerima' => $totalUsersOrPenerima, // Total user/penerima dalam sistem
            'totalItems' => Item::count(), // Total semua item yang ada
            'totalClaims' => Claim::count(), // Total klaim yang telah dibuat
            'totalMessages' => Message::count(), // Total pesan/feedback dalam sistem
            'latestItems' => $latestItems, // 5 item terbaru untuk ditampilkan di tabel
        ]);
    }
}
