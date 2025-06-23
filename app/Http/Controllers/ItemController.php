<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use App\Models\ItemImage;
use Illuminate\Support\Str;
use App\Helpers\ImageHelper;
use Illuminate\Http\Request;
use App\Models\ItemStatusLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

/**
 * Controller untuk mengelola barang donasi
 * Berisi fitur: lihat, tambah, edit, hapus barang
 */
class ItemController extends Controller
{
    /**
     * Tampilkan semua data barang
     * Menampilkan halaman index item
     */
    public function index()
    {
        // Ambil data dari Model Item sekaligus dengan model User, Category, Claims melalui relasi
        $items = Item::with(['user', 'category', 'claims'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('backend.items.index', compact('items')); // Buat view dan kirim data ke view
    }

    /**
     * Tampilkan form tambah barang
     * Untuk menampilkan form create
     */
    public function create()
    {
        // Ambil data dari model Category untuk dropdown
        $categories = Category::all();
        return view('backend.items.create', compact('categories')); // Buat view dan kirim data ke view
    }

    /**
     * Simpan data barang baru ke database
     * Untuk menyimpan data dan inputan di form create
     */
    public function store(Request $request)
    {
        // Validasi inputan di form create
        $validatedData = $request->validate([
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'condition' => 'nullable|string|max:255',
            'status' => 'required|in:tersedia,proses,didonasikan',
            'description' => 'nullable|string',
        ]);

        // Jika ada input foto, simpan foto ke folder storage/img-items
        if ($request->hasFile('foto')) {
            // Simpan dan masukkan ke array validatedData
            $validatedData['foto'] = $request->file('foto')->store('img-items', 'public');
        }

        // Set data tambahan untuk item
        $validatedData['user_id'] = auth()->id(); // Catat user yang membuat item
        $validatedData['status'] = 'tersedia';     // Atur default status dengan tersedia

        // Simpan item ke database jika lolos dari validasi
        Item::create($validatedData);

        // Kembali ke halaman index dengan pesan sukses
        return redirect()->route('items.index')->with('success', 'Item berhasil disimpan!');
    }

    /**
     * Tampilkan detail barang
     * Untuk menampilkan detail item
     */
    public function show(Item $item)
    {
        // Ambil data dari model Category untuk dropdown
        $categories = Category::all();
        return view('backend.items.show', compact('item', 'categories')); // Buat view dan kirim data ke view
    }

    /**
     * Tampilkan form edit barang
     * Untuk menampilkan form edit
     */
    public function edit(Item $item)
    {
        // Ambil data dari model Category untuk dropdown
        $categories = Category::all();
        return view('backend.items.edit', compact('item', 'categories')); // Buat view dan kirim data ke view
    }

    /**
     * Update data barang di database
     * Untuk menyimpan data dan inputan di form edit
     */
    public function update(Request $request, Item $item)
    {
        // Validasi input dari form edit
        $validatedData = $request->validate([
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'condition' => 'nullable|string|max:255',
            'status' => 'required|in:tersedia,proses,didonasikan',
            'description' => 'nullable|string',
        ]);

        // Jika ada foto baru, hapus yang lama dan simpan yang baru
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($item->foto && Storage::disk('public')->exists($item->foto)) {
                Storage::disk('public')->delete($item->foto);
            }

            // Simpan foto baru ke storage
            $validatedData['foto'] = $request->file('foto')->store('img-items', 'public');
        }

        // Update data item
        $item->update($validatedData);

        // Kembali ke halaman index dengan pesan sukses
        return redirect()->route('items.index')->with('success', 'Item berhasil diperbarui!');
    }

    /**
     * Hapus data barang dari database
     * Untuk menghapus item
     */
    public function destroy(Item $item)
    {
        // Hapus item dari database
        $item->delete();
        
        // Kembali ke halaman index dengan pesan sukses
        return redirect()->route('items.index')->with('success', 'Barang berhasil dihapus.');
    }
}
