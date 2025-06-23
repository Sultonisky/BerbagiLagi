<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class PenerimaController extends Controller
{
     /**
     * Tampilkan semua user dengan role penerima
     * Menampilkan daftar semua penerima untuk admin
     */
    public function penerima()
    {
        // Ambil dari Model/table users di DB yang rolenya penerima
        $users = User::where('role', 'penerima')->get();
        // View untuk penerima dan ambil data di model User tadi
        return view('backend.penerima.index', compact('users'));
    }


    // Tampilkan form create
    public function create() {}

    // Simpan user baru
    public function store(Request $request) {}


    /**
     * Tampilkan detail penerima
     * Untuk menampilkan detail user dengan role penerima
     */
    public function showPenerima(User $user)
    {
        // Pastikan user yang ditampilkan adalah penerima
        if ($user->role !== 'penerima') {
            abort(404, 'User bukan penerima');
        }
        
        return view('backend.penerima.show', compact('user')); // View khusus untuk detail penerima
    }

    // Tampilkan form edit
    public function edit(User $user) {}

    // Update user
    public function update(Request $request, User $user) {}


    // Hapus user
    public function destroy(User $user) {}
}
