@extends('backend.layouts.app')
@section('title', 'Create Message')
@section('contents')
    {{-- ========================================== --}}
    {{-- HALAMAN CREATE MESSAGE - FORM TAMBAH PESAN --}}
    {{-- ========================================== --}}
    {{-- 
    Halaman ini menampilkan form untuk membuat pesan baru
    Form ini akan mengirim data ke MessageController::store() untuk diproses
    Semua field kosong karena ini adalah form untuk membuat data baru
    --}}
    <hr>
    {{-- 
    Form untuk menyimpan data pesan baru
    action="{{ route('messages.store') }}" akan mengirim data ke MessageController::store() method
    method="POST" untuk mengirim data form ke server
    Method POST digunakan untuk operasi create/simpan data baru
    --}}
    <form action="{{ route('messages.store') }}" method="POST">
        {{-- 
        @csrf adalah directive Blade untuk menambahkan token keamanan CSRF
        Token ini mencegah serangan CSRF (Cross-Site Request Forgery)
        Laravel secara otomatis akan memvalidasi token ini di setiap request POST
        Jika token tidak valid atau tidak ada, request akan ditolak
        --}}
        @csrf
        
        <div class="mb-3">
            {{-- 
            Input untuk nama pengirim pesan
            name="name" adalah nama field yang akan dikirim ke controller
            @error('name') mengecek apakah ada error validasi untuk field name
            is-invalid adalah class Bootstrap untuk styling error (border merah)
            placeholder="Name" memberikan petunjuk kepada user apa yang harus diisi
            Field ini kosong karena untuk membuat data baru
            --}}
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="Name">
            {{-- 
            Menampilkan pesan error validasi jika ada
            @error('name') akan mengecek apakah ada error untuk field 'name'
            $message berisi pesan error yang dikirim dari controller
            d-block memastikan pesan error selalu terlihat
            --}}
            @error('name')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="mb-3">
            {{-- 
            Input untuk email pengirim pesan
            type="email" akan memvalidasi format email secara otomatis di browser
            name="email" adalah nama field yang akan dikirim ke controller
            placeholder="Email" memberikan petunjuk kepada user apa yang harus diisi
            Field ini kosong karena untuk membuat data baru
            --}}
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                placeholder="Email">
            {{-- Menampilkan pesan error validasi jika ada --}}
            @error('email')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="mb-3">
            {{-- 
            Textarea untuk isi pesan
            name="messages" adalah nama field yang akan dikirim ke controller
            rows="4" menentukan tinggi textarea (4 baris)
            placeholder="Your message" memberikan petunjuk kepada user apa yang harus diisi
            Field ini kosong karena untuk membuat data baru
            Textarea tidak memiliki value attribute, jadi isi langsung di dalam tag
            --}}
            <textarea name="messages" rows="4" class="form-control @error('messages') is-invalid @enderror"
                placeholder="Your message"></textarea>
            {{-- Menampilkan pesan error validasi jika ada --}}
            @error('messages')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
        
        {{-- 
        Button untuk submit form create pesan
        type="submit" akan mengirim data form ke action yang sudah didefinisikan
        Saat diklik, data form akan dikirim ke MessageController::store() untuk diproses
        Controller akan melakukan validasi, simpan ke database, dan redirect dengan pesan sukses
        --}}
        <button type="submit" class="btn btn-success">Submit</button>
    </form>
@endsection
