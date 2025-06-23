<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Tampilkan profil admin yang sedang login
     * Menampilkan view profile untuk admin di dashboard
     */
    public function profile()
    {
        $user = auth()->user(); // Ambil data dari admin yang login
        return view('backend.profile.profile', compact('user')); // View untuk profile dan ambil data dari admin yang login
    }

    /**
     * Tampilkan form edit profil admin
     * Form untuk admin edit profilnya
     */
    public function editProfile()
    {
        $user = auth()->user(); // Ambil data dari admin yang login
        return view('backend.profile.edit', compact('user')); // View untuk edit profile admin dan ambil data dari admin yang login
    }

    /**
     * Update profil admin yang sedang login
     * Update untuk admin yang edit profile
     */
    public function updateProfile(Request $request)
    {
        $user = User::findOrFail(Auth::id());

        // Validasi input dari form
        $request->validate([
            'nama' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = [
            'nama' => $request->nama,
            'phone' => $request->phone,
            'address' => $request->address,
        ];

        // Jika ada foto baru, hapus yang lama dan simpan yang baru
        if ($request->hasFile('foto')) {
            if ($user->foto && Storage::disk('public')->exists($user->foto)) {
                Storage::disk('public')->delete($user->foto);
            }

            $data['foto'] = $request->file('foto')->store('img-users', 'public');
        }

        // Update data profil
        $user->update($data);

        return redirect()->route('profile.show')->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Tampilkan profil penerima yang sedang login
     * Menampilkan view profile untuk penerima di frontend
     */
    public function penerimaProfile()
    {
        $user = auth()->user(); // Ambil data dari penerima yang login
        return view('frontend.penerima.profile', compact('user')); // View untuk profile penerima
    }

    /**
     * Tampilkan form edit profil penerima
     * Form untuk penerima edit profilnya
     */
    public function editPenerimaProfile()
    {
        $user = auth()->user(); // Ambil data dari penerima yang login
        return view('frontend.penerima.edit-profile', compact('user')); // View untuk edit profile penerima
    }

    /**
     * Update profil penerima yang sedang login
     * Update untuk penerima yang edit profile
     */
    public function updatePenerimaProfile(Request $request)
    {
        $user = User::findOrFail(Auth::id());

        // Validasi input dari form
        $request->validate([
            'nama' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = [
            'nama' => $request->nama,
            'phone' => $request->phone,
            'address' => $request->address,
        ];

        // Jika ada foto baru, hapus yang lama dan simpan yang baru
        if ($request->hasFile('foto')) {
            if ($user->foto && Storage::disk('public')->exists($user->foto)) {
                Storage::disk('public')->delete($user->foto);
            }

            $data['foto'] = $request->file('foto')->store('img-users', 'public');
        }

        // Update data profil
        $user->update($data);

        return redirect()->route('penerima.profile')->with('success', 'Profil berhasil diperbarui.');
    }
}
