@extends('backend.layouts.app')
@section('title', 'Create Category')
@section('contents')
    {{-- ========================================== --}}
    {{-- HALAMAN CREATE CATEGORY - FORM TAMBAH KATEGORI --}}
    {{-- ========================================== --}}
    {{-- 
    Halaman ini menampilkan form untuk membuat kategori baru
    Form ini akan mengirim data ke CategoryController::store() untuk diproses
    Form ini sederhana karena kategori hanya memiliki field nama
    --}}

    <hr />

    {{-- 
    Form untuk menyimpan data kategori baru
    action="{{ route('categories.store') }}" akan mengirim data ke CategoryController::store() method
    method="POST" untuk mengirim data form ke server
    Method POST digunakan untuk operasi create/simpan data baru
    --}}
    <form action="{{ route('categories.store') }}" method="POST">
        {{-- 
        @csrf adalah directive Blade untuk menambahkan token keamanan CSRF
        Token ini mencegah serangan CSRF (Cross-Site Request Forgery)
        Laravel secara otomatis akan memvalidasi token ini di setiap request POST
        Jika token tidak valid atau tidak ada, request akan ditolak
        --}}
        @csrf

        <div class="row mb-3">
            <div class="col">
                {{-- 
                Label untuk input nama kategori
                form-label adalah class Bootstrap untuk styling label
                --}}
                <label class="form-label">Name</label>
                {{-- 
                Input untuk nama kategori
                name="name" adalah nama field yang akan dikirim ke controller
                type="text" untuk input teks biasa
                placeholder="Name" memberikan petunjuk kepada user apa yang harus diisi
                form-control adalah class Bootstrap untuk styling input
                --}}
                <input type="text" name="name" class="form-control" placeholder="Name">
                {{-- 
                Menampilkan pesan error validasi jika ada
                @error('name') akan mengecek apakah ada error untuk field 'name'
                $message berisi pesan error yang dikirim dari controller
                text-danger adalah class Bootstrap untuk warna teks merah
                --}}
                @error('name')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="row">
            <div class="col mb-3">
                {{-- 
                Button untuk submit form create kategori
                type="submit" akan mengirim data form ke action yang sudah didefinisikan
                Saat diklik, data form akan dikirim ke CategoryController::store() untuk diproses
                Controller akan melakukan validasi, simpan ke database, dan redirect dengan pesan sukses
                btn-success adalah class Bootstrap untuk tombol hijau
                --}}
                <button type="submit" class="btn btn-success">Submit</button>
            </div>
        </div>
    </form>

@endsection
