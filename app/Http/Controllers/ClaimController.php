<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\User;
use App\Models\Claim;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Controller untuk mengelola klaim barang donasi
 * Berisi fitur: lihat, tambah, edit, hapus klaim
 */
class ClaimController extends Controller
{
    /**
     * Tampilkan semua data klaim
     * Display a listing of the claims
     */
    public function index()
    {
        $claims = Claim::with(['item', 'user'])->latest()->get();
        return view('backend.claims.index', compact('claims'));
    }

    /**
     * Tampilkan form tambah klaim
     * Show the form for creating a new claim
     */
    public function create()
    {
        $items = Item::where('status', 'tersedia')->get(); // Ambil item yang tersedia untuk diklaim
        $users = User::where('role', 'penerima')->get(); // Ambil user dengan role penerima

        return view('backend.claims.create', compact('items', 'users'));
    }

    /**
     * Simpan data klaim baru ke database
     * Store a newly created claim in storage
     */
    public function store(Request $request)
    {
        // Validasi input dari form
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'receiver_id' => 'required|exists:users,id',
            'name' => 'required|string|max:250',
            'email' => 'required|email|max:250',
            'address' => 'required|string|max:250',
            'status' => 'required|in:menunggu,disetujui,ditolak',
        ]);

        // Buat klaim baru
        $claim = Claim::create([
            'item_id' => $request->item_id,
            'receiver_id' => $request->receiver_id,
            'name' => $request->name,
            'email' => $request->email,
            'address' => $request->address,
            'status' => $request->status,
            'claimed_at' => now(), // Catat waktu klaim dibuat
        ]);

        // Update status item menjadi 'proses'
        $claim->item->update([
            'status' => 'proses',
        ]);

        return redirect()->route('claims.index')->with('success', 'Claim berhasil dibuat.');
    }

    /**
     * Tampilkan detail klaim
     * Display the specified claim
     */
    public function show(Claim $claim)
    {
        return view('backend.claims.show', compact('claim'));
    }

    /**
     * Tampilkan form edit klaim
     * Show the form for editing the specified claim
     */
    public function edit(Claim $claim)
    {
        $items = Item::all(); // Ambil semua item untuk dropdown
        $users = User::where('role', 'penerima')->get(); // Ambil user dengan role penerima
        return view('backend.claims.edit', compact('claim', 'items', 'users'));
    }

    /**
     * Update data klaim di database
     * Update the specified claim in storage
     */
    public function update(Request $request, Claim $claim)
    {
        // Validasi input dari form
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'status' => 'required|in:menunggu,disetujui,ditolak',
        ]);

        // Update data klaim
        $claim->update([
            'item_id' => $request->item_id,
            'status' => $request->status,
            'approved_at' => in_array($request->status, ['disetujui', 'ditolak']) ? now()->toDateTimeString() : null,
        ]);

        // Jika klaim disetujui, update status item menjadi 'didonasikan'
        if ($request->status === 'disetujui') {
            $claim->item->update([
                'status' => 'didonasikan',
            ]);
        }

        // Jika klaim ditolak, kembalikan status item menjadi 'tersedia' dan hapus klaim
        if ($request->status === 'ditolak') {
            $claim->item->update([
                'status' => 'tersedia',
            ]);
            $claim->delete();
        }

        return redirect()->route('claims.index')->with('success', 'Claim berhasil diperbarui.');
    }

    /**
     * Hapus data klaim dari database
     */
    public function destroy(Claim $claim)
    {
        $claim->delete();

        return redirect()->route('claims.index')->with('success', 'Claim berhasil dihapus.');
    }
}
