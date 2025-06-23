<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

/**
 * Controller untuk mengelola kategori barang donasi
 * Berisi fitur: lihat, tambah, edit, hapus kategori
 */
class CategoryController extends Controller
{
    /**
     * Tampilkan semua data kategori
     * Method index untuk menampilkan data kategori di halaman index
     */
    public function index()
    {
        $categories = Category::latest()->get(); // Ambil semua kategori, urut terbaru
        return view('backend.categories.index', compact('categories'));
    }

    /**
     * Tampilkan form tambah kategori
     * Untuk tampilan form create kategori baru
     */
    public function create()
    {
        return view('backend.categories.create'); // Tampilkan form create kategori
    }

    /**
     * Simpan data kategori baru ke database
     * Untuk menyimpan data / submit ke database dari form create
     */
    public function store(Request $request)
    {
        // Validasi input dari form terlebih dahulu
        $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
        ]);

        // Jika lolos validasi, data yang di-submit dari form create akan disimpan ke database
        Category::create([
            'name' => $request->name,
        ]);

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('categories.index')->with('success', 'Kategori berhasil ditambahkan');
    }

    /**
     * Tampilkan detail kategori berdasarkan id
     * Untuk menampilkan detail category
     */
    public function show($id)
    {
        $category = Category::findOrFail($id); // Ambil data model Category berdasarkan id
        return view('backend.categories.show', compact('category'));
    }

    /**
     * Tampilkan form edit kategori
     * Form untuk edit data category
     */
    public function edit($id)
    {
        $category = Category::findOrFail($id); // Ambil data model Category berdasarkan id
        return view('backend.categories.edit', compact('category'));
    }

    /**
     * Update data kategori di database
     * Jika form disubmit maka data akan disimpan
     */
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id); // Ambil data model Category berdasarkan id

        // Validasi input dari form edit
        $request->validate([
            'name' => 'required|string|max:100|unique:categories,name,' . $category->id,
        ]);

        // Jika inputan lolos validasi, data akan disimpan di database
        $category->update([
            'name' => $request->name,
        ]);

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('categories.index')->with('success', 'Kategori berhasil diperbarui');
    }

    /**
     * Hapus data kategori dari database
     * Untuk menghapus data category
     */
    public function destroy($id)
    {
        $category = Category::findOrFail($id); // Ambil data model Category berdasarkan id
        $category->delete(); // Jika ada datanya maka hapus

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('categories.index')->with('success', 'Kategori berhasil dihapus');
    }
}
