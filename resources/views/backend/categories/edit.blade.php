@extends('backend.layouts.app')
@section('title', 'Edit Category')
@section('contents')
    <!-- ========================================== -->
    <!-- HALAMAN EDIT CATEGORY - FORM UPDATE KATEGORI -->
    <!-- ========================================== -->
    <!-- 
    Halaman ini menampilkan form untuk mengedit kategori yang sudah ada
    Data $category dikirim dari CategoryController::edit() method
    Form ini akan mengirim data ke CategoryController::update() untuk diproses
    -->

    <hr />
    <!-- 
    Form untuk mengupdate data kategori
    action="{{ route('categories.update', $category->id) }}" akan mengirim data ke CategoryController::update() method
    method="POST" untuk mengirim data form ke server
    $category->id adalah ID kategori yang akan diupdate
    -->
    <form action="{{ route('categories.update', $category->id) }}" method="POST">
        <!-- 
        @csrf adalah directive Blade untuk menambahkan token keamanan CSRF
        Token ini mencegah serangan CSRF (Cross-Site Request Forgery)
        Laravel secara otomatis akan memvalidasi token ini di setiap request POST
        -->
        @csrf
        <!-- 
        @method('PUT') adalah directive Blade untuk mengubah method form menjadi PUT
        Laravel menggunakan PUT untuk operasi update data
        Ini adalah konvensi RESTful API
        -->
        @method('PUT')
        
        <div class="row">
            <div class="col mb-3">
                <!-- 
                Label untuk input nama kategori
                form-label adalah class Bootstrap untuk styling label
                -->
                <label class="form-label">Name</label>
                <!-- 
                Input untuk nama kategori
                name="name" adalah nama field yang akan dikirim ke controller
                type="text" untuk input teks biasa
                placeholder="Name" memberikan petunjuk kepada user apa yang harus diisi
                value="{{ $category->name }}" menampilkan nama kategori yang sudah ada di database
                form-control adalah class Bootstrap untuk styling input
                -->
                <input type="text" name="name" class="form-control" placeholder="Name" value="{{ $category->name }}">
            </div>
        </div>
        
        <div class="row">
            <div class="col mb-3">
                <!-- 
                Button untuk submit form update kategori
                type="submit" akan mengirim data form ke action yang sudah didefinisikan
                Saat diklik, data form akan dikirim ke CategoryController::update() untuk diproses
                Controller akan melakukan validasi, update database, dan redirect dengan pesan sukses
                btn-warning adalah class Bootstrap untuk tombol kuning
                -->
                <button class="btn btn-warning">Update</button>
            </div>
        </div>
    </form>
@endsection
