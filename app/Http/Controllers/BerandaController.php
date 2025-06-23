<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Claim;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Controller untuk mengelola halaman frontend (beranda, items, claim, contact, dll)
 * Berisi fitur: beranda, items, claim, about, history, contact
 */
class BerandaController extends Controller
{
    /**
     * Tampilkan halaman beranda
     * MENAMPILKAN HALAMAN BERANDA
     */
    public function beranda()
    {
        // Ambil 2 item secara acak dari model Item dan relasinya dengan model Category yang statusnya "tersedia"
        $items = Item::with(['category'])
            ->where('status', 'tersedia')
            ->inRandomOrder()
            ->take(2)
            ->get();

        // Kirim data ke view
        return view('frontend.beranda.beranda', compact('items'));
    }

    /**
     * Tampilkan halaman items (daftar barang tersedia)
     * MENAMPILKAN HALAMAN ITEMS
     */
    public function items()
    {
        // Ambil semua data item dari Model Item serta relasinya dengan model Category dan User yang statusnya "tersedia"
        $items = Item::with('category', 'user')->where('status', 'tersedia')->get();

        // Kirim data ke view
        return view('frontend.beranda.items', compact('items'));
    }

    /**
     * Tampilkan form claim untuk item tertentu
     * MENAMPILKAN HALAMAN FORM CLAIM YANG NGAMBIL DATA DARI MODEL ITEM BERDASARKAN ID
     */
    public function formClaim($itemId)
    {
        $item = Item::findOrFail($itemId); // Ambil item berdasarkan ID

        // Kirim data ke view
        return view('frontend.beranda.formClaim', compact('item'));
    }

    /**
     * Simpan data klaim dari form
     * MENYIMPAN DATA DARI FORM CLAIM
     */
    public function claimItems(Request $request)
    {
        // Validasi data dari inputan form
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'receiver_id' => 'required|exists:users,id',
            'name' => 'required|string|max:250',
            'email' => 'required|email',
            'address' => 'required|string|max:250',
        ]);

        // Simpan data ke database jika inputan form lolos validasi
        Claim::create([
            'item_id' => $request->item_id,
            'receiver_id' => $request->receiver_id,
            'name' => $request->name,
            'email' => $request->email,
            'address' => $request->address,
            'status' => 'menunggu', // Status awal adalah "menunggu"
            'claimed_at' => now(), // Tanggal dan waktu saat ini
        ]);

        // Update status item ke "proses"
        Item::where('id', $request->item_id)->update(['status' => 'proses']);

        // Kembali ke halaman sebelumnya dengan pesan sukses
        return redirect()->back()->with('success', 'Claim berhasil dibuat.');
    }

    /**
     * Tampilkan halaman about
     * MENAMPILKAN HALAMAN ABOUT
     */
    public function about()
    {
        // Buat view
        return view('frontend.beranda.about');
    }

    /**
     * Tampilkan halaman history (riwayat klaim)
     * MENAMPILKAN HALAMAN HISTORY
     */
    public function history()
    {
        // Ambil semua data claim dari Model Claim serta relasinya dengan model Item dan User
        $claims = Claim::with(['item', 'user'])->latest()->get();

        // Kirim data ke view
        return view('frontend.beranda.history', compact('claims'));
    }

    /**
     * Tampilkan halaman contact
     * MENAMPILKAN HALAMAN CONTACT
     */
    public function contact()
    {
        // Buat view
        return view('frontend.beranda.contact');
    }

    /**
     * Simpan data pesan/feedback dari form contact
     * MENYIMPAN DATA DARI FORM CONTACT
     */
    public function contactStore(Request $request)
    {
        // Validasi data dari inputan form
        $validatedData = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|max:255',
            'messages' => 'required|max:255|string',
        ]);

        // Ambil data user yang sedang login
        $validatedData['sender_id'] = auth()->id();

        // Simpan data ke database
        Message::create($validatedData);

        // Kembali ke halaman sebelumnya dengan pesan sukses
        return redirect()->back()->with('success', 'Data Saved Successfully');
    }
}
