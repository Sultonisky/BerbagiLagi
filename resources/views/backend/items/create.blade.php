@extends('backend.layouts.app')
@section('title', 'Create Product')
@section('contents')
    {{-- ========================================== --}}
    {{-- HALAMAN CREATE ITEM - FORM TAMBAH BARANG --}}
    {{-- ========================================== --}}
    {{-- 
    Halaman ini menampilkan form untuk membuat barang baru
    Data kategori ($categories) dikirim dari ItemController::create() method
    Form ini akan mengirim data ke ItemController::store() untuk diproses
    --}}
    <hr />
    {{-- 
    Form untuk menyimpan data barang baru
    action="{{ route('items.store') }}" akan mengirim data ke ItemController::store() method
    method="POST" untuk mengirim data form ke server
    enctype="multipart/form-data" diperlukan untuk upload file foto
    --}}
    <form action="{{ route('items.store') }}" method="POST" enctype="multipart/form-data">
        {{-- 
        @csrf adalah directive Blade untuk menambahkan token keamanan CSRF
        Token ini mencegah serangan CSRF (Cross-Site Request Forgery)
        Laravel secara otomatis akan memvalidasi token ini di setiap request POST
        Jika token tidak valid atau tidak ada, request akan ditolak
        --}}
        @csrf
        <div class="row">
            {{-- Gambar di kiri --}}
            <div class="col-md-4">
                {{-- 
                Preview gambar barang yang akan diupload
                Foto akan muncul di sini setelah user memilih file
                --}}
                <img class="foto-preview img-fluid mb-3" style="max-height: 250px; object-fit: cover;">
                {{-- 
                Input file untuk upload foto barang
                name="foto" adalah nama field yang akan dikirim ke controller
                onchange="previewFoto()" akan menjalankan fungsi JavaScript untuk preview foto (jika ada)
                @error('foto') mengecek apakah ada error validasi untuk field foto
                is-invalid adalah class Bootstrap untuk styling error (border merah)
                --}}
                <input type="file" name="foto" class="form-control @error('foto') is-invalid @enderror"
                    onchange="previewFoto()">
                {{-- Menampilkan pesan error validasi jika ada --}}
                @error('foto')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            {{-- Form input di kanan --}}
            <div class="col-md-8">
                <div class="row mb-3">
                    <div class="col-md-6">
                        {{-- 
                        Input untuk nama barang
                        name="name" adalah nama field yang akan dikirim ke controller
                        @error('name') mengecek apakah ada error validasi untuk field name
                        --}}
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                            placeholder="Name">
                        @error('name')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        {{-- 
                        Dropdown untuk memilih kategori barang
                        name="category_id" adalah nama field yang akan dikirim ke controller
                        Data $categories dikirim dari controller
                        --}}
                        <select class="form-control @error('category_id') is-invalid @enderror" name="category_id">
                            <option value="" selected>-- Select Category --</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"> {{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        {{-- 
                        Input untuk kondisi barang
                        name="condition" adalah nama field yang akan dikirim ke controller
                        --}}
                        <input type="text" name="condition" class="form-control @error('condition') is-invalid @enderror"
                            placeholder="Condition">
                        @error('condition')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        {{-- 
                        Dropdown untuk memilih status barang
                        name="status" adalah nama field yang akan dikirim ke controller
                        --}}
                        <select class="form-control @error('status') is-invalid @enderror" name="status">
                            <option value="tersedia" selected>Tersedia</option>
                            <option value="proses">Proses</option>
                            <option value="didoonasikan">Didoonasikan</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    {{-- 
                    Textarea untuk deskripsi barang
                    name="description" adalah nama field yang akan dikirim ke controller
                    --}}
                    <textarea class="form-control @error('description') is-invalid @enderror" name="description" placeholder="Description"
                        rows="3"></textarea>
                    @error('description')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    {{-- 
                    Button untuk submit form create barang
                    type="submit" akan mengirim data form ke action yang sudah didefinisikan
                    Saat diklik, data form akan dikirim ke ItemController::store() untuk diproses
                    Controller akan melakukan validasi, simpan ke database, dan redirect dengan pesan sukses
                    --}}
                    <button type="submit" class="btn btn-success">Submit</button>
                </div>
            </div>
        </div>
    </form>

@endsection
