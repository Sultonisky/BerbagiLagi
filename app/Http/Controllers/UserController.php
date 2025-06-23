<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

/**
 * Controller untuk mengelola data pengguna
 * Berisi fitur: lihat, tambah, edit, hapus user dan profil
 */
class UserController extends Controller
{
    /**
     * Tampilkan semua data pengguna
     * Buat manggil tampilan index
     */
    public function index()
    {
        $users = User::latest()->get(); // Ambil model User/tabel users di DB untuk ditampilkan
        return view('backend.users.index', compact('users')); // Buat view yang menampilkan data dari model User
    }

   
    /**
     * Tampilkan form tambah pengguna
     * Untuk menampilkan form create untuk tabel users
     */
    public function create()
    {
        return view('backend.users.create'); // Buat tampilannya di view yang berisi form untuk create users
    }

    /**
     * Simpan data pengguna baru ke database
     * Buat simpan data dari form yang tadi sudah diisi
     */
    public function store(Request $request)
    {
        // Buat validasi dari form create (nama maksimal, email harus unik, gambar harus jpg,jpeg dll)
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'phone' => 'nullable|string',
            'role' => 'required|in:penerima,donatur',
            'address' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Jika user memasukkan foto di form create maka akan disimpan di folder storage/img-users
        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('img-users', 'public');
        }

        // Password otomatis dibuat hash di DB (agar tidak diketahui bahkan user admin)
        $validated['password'] = Hash::make($validated['password']);

        // Jika validasinya lolos semua maka simpan data users dari form yang disubmit ke DB
        User::create($validated);

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail pengguna
     * Untuk menampilkan detail user biasa (admin/donatur)
     */
    public function show(User $user)
    {
        return view('backend.users.show', compact('user')); // View untuk detail user biasa
    }

    

    /**
     * Tampilkan form edit pengguna
     */
    public function edit(User $user)
    {
        // Buat tampilan form edit di view yang ambil data dari model User di DB
        return view('backend.users.edit', compact('user'));
    }

    /**
     * Update data pengguna di database
     */
    public function update(Request $request, User $user)
    {
        // Buat validasi dari form edit (nama maksimal, email harus unik, gambar harus jpg,jpeg dll)
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'password' => 'nullable|string|min:6',
        ]);

        // Jika user memasukkan foto baru di form edit maka akan disimpan di folder storage/img-users
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($user->foto && Storage::disk('public')->exists($user->foto)) {
                Storage::disk('public')->delete($user->foto);
            }

            $validated['foto'] = $request->file('foto')->store('img-users', 'public');
        }

        // Validasi password yang dimasukkan jika ada
        if ($request->filled('password')) {
            $validated['password'] = Hash::make($request->password);
        } else {
            unset($validated['password']);
        }

        // Jika validasinya lolos semua maka simpan data users yang baru dari form yang disubmit ke DB
        $user->update($validated);

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('users.index')->with('success', 'User berhasil diperbarui.');
    }

    /**
     * Hapus data pengguna dari database
     */
    public function destroy(User $user)
    {
        // Jika user punya foto maka hapus foto tersebut
        if ($user->foto) {
            Storage::disk('public')->delete($user->foto);
        }
        $user->delete();
        
        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('users.index')->with('success', 'User berhasil dihapus.');
    }

    
}
