@extends('backend.layouts.app')
@section('title', 'Show Category')
@section('contents')
    <!-- ========================================== -->
    <!-- HALAMAN SHOW CATEGORY - DETAIL KATEGORI -->
    <!-- ========================================== -->
    <!-- 
    Halaman ini menampilkan detail lengkap dari satu kategori
    Data $category dikirim dari CategoryController::show() method
    Semua field bersifat readonly (hanya bisa dilihat, tidak bisa diubah)
    -->
    <hr />
    
    <!-- 
    Informasi detail kategori dalam bentuk grid
    row membuat baris dengan sistem grid Bootstrap
    col mb-3 membuat kolom dengan margin bottom 3
    -->
    <div class="row">
        <div class="col mb-3">
            <!-- 
            Label untuk nama kategori
            form-label adalah class Bootstrap untuk styling label
            -->
            <label class="form-label">Title</label>
            <!-- 
            Input untuk menampilkan nama kategori (readonly)
            name="title" adalah nama field (seharusnya "name" untuk konsistensi)
            type="text" untuk input teks biasa
            placeholder="Title" memberikan petunjuk kepada user
            value="{{ $category->name }}" menampilkan nama kategori dari database
            readonly berarti field ini tidak bisa diubah
            form-control adalah class Bootstrap untuk styling input
            -->
            <input type="text" name="title" class="form-control" placeholder="Title" value="{{ $category->name }}" readonly>
        </div>
    </div>
    
    <div class="row">
        <div class="col mb-3">
            <!-- 
            Label untuk tanggal pembuatan
            form-label adalah class Bootstrap untuk styling label
            -->
            <label class="form-label">Created At</label>
            <!-- 
            Input untuk menampilkan tanggal pembuatan kategori (readonly)
            name="created_at" adalah nama field
            type="text" untuk input teks biasa
            placeholder="Created At" memberikan petunjuk kepada user
            value="{{ $category->created_at }}" menampilkan timestamp pembuatan dari database
            readonly berarti field ini tidak bisa diubah
            form-control adalah class Bootstrap untuk styling input
            -->
            <input type="text" name="created_at" class="form-control" placeholder="Created At"
                value="{{ $category->created_at }}" readonly>
        </div>
        
        <div class="col mb-3">
            <!-- 
            Label untuk tanggal update terakhir
            form-label adalah class Bootstrap untuk styling label
            -->
            <label class="form-label">Updated At</label>
            <!-- 
            Input untuk menampilkan tanggal update terakhir kategori (readonly)
            name="updated_at" adalah nama field
            type="text" untuk input teks biasa
            placeholder="Updated At" memberikan petunjuk kepada user
            value="{{ $category->updated_at }}" menampilkan timestamp update terakhir dari database
            readonly berarti field ini tidak bisa diubah
            form-control adalah class Bootstrap untuk styling input
            -->
            <input type="text" name="updated_at" class="form-control" placeholder="Updated At"
                value="{{ $category->updated_at }}" readonly>
        </div>
    </div>
    
    <div class="row">
        <div class="col mb-3">
            <!-- 
            Tombol untuk kembali ke halaman index categories
            route('categories.index') akan mengarahkan ke CategoryController::index() method
            Method ini akan menampilkan daftar semua kategori
            btn-warning adalah class Bootstrap untuk tombol kuning
            -->
            <a href="{{ route('categories.index') }}" class="btn btn-warning">back</a>
        </div>
    </div>
@endsection
