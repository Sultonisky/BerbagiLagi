@extends('backend.layouts.app')
@section('title', 'List Category')
@section('contents')
    <!-- ========================================== -->
    <!-- HALAMAN INDEX CATEGORIES - DAFTAR KATEGORI -->
    <!-- ========================================== -->
    <!-- 
    Halaman ini menampilkan daftar semua kategori yang ada di database
    Data $categories dikirim dari CategoryController::index() method
    Admin bisa melihat, edit, dan hapus kategori dari sini
    -->
    
    <!-- Tombol untuk menambah kategori baru -->
    <div class="d-flex align-items-center justify-content-between">
        <!-- 
        Tombol untuk menambah kategori baru
        route('categories.create') akan mengarahkan ke CategoryController::create() method
        Method ini akan menampilkan form untuk membuat kategori baru
        -->
        <a href="{{ route('categories.create') }}" class="btn btn-success">Add Category</a>
    </div>

    <hr />
    
    <!-- Menampilkan pesan sukses dari session flash message -->
    <!-- Digunakan untuk feedback setelah operasi CRUD berhasil -->
    @if (Session::has('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ Session::get('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    
    <!-- Tabel untuk menampilkan data kategori dari database -->
    <table class="table table-hover">
        <!-- Header Tabel -->
        <thead class="table-success">
            <tr>
                <th>No.</th>
                <th>Category Name</th>
                <th>Action</th>
            </tr>
        </thead>
        <!-- Isi Tabel -->
        <tbody>
            <!-- 
            Cek apakah ada data kategori di database
            $categories->count() > 0 mengecek jumlah data kategori
            Jika ada data, tampilkan dalam loop foreach
            -->
            @if ($categories->count() > 0)
                <!-- 
                Loop untuk menampilkan setiap kategori dari collection $categories
                $categories adalah collection dari model Category
                $category adalah object Category untuk setiap iterasi
                $loop->iteration adalah nomor urut (1, 2, 3, dst)
                -->
                @foreach ($categories as $category)
                    <tr>
                        <!-- 
                        Nomor urut menggunakan $loop->iteration dari Laravel
                        $loop->iteration otomatis menghitung nomor urut dalam loop
                        -->
                        <td class="align-middle">{{ $loop->iteration }}</td>
                        <!-- 
                        Nama kategori dari model Category
                        $category->name mengambil data nama dari object category
                        -->
                        <td class="align-middle">{{ $category->name }}</td>
                        <!-- Tombol Aksi -->
                        <td class="align-middle">
                            <!-- 
                            Grup tombol aksi untuk setiap kategori
                            role="group" untuk accessibility
                            aria-label="Basic example" untuk screen reader
                            -->
                            <div class="btn-group" role="group" aria-label="Basic example">
                                <!-- 
                                Tombol Detail: Mengarah ke halaman detail dengan ID yang diambil dari data kategori pada baris yang sedang dipilih
                                route('categories.show', $category->id) akan mengarahkan ke CategoryController::show() method
                                ID ini digunakan agar backend tahu kategori mana yang akan ditampilkan detailnya
                                -->
                                <a href="{{ route('categories.show', $category->id) }}" type="button"
                                    class="btn btn-secondary">Detail</a>
                                <!-- 
                                Tombol Edit: Mengarah ke halaman edit dengan ID yang diambil dari data kategori pada baris yang sedang dipilih
                                route('categories.edit', $category->id) akan mengarahkan ke CategoryController::edit() method
                                ID ini digunakan agar backend tahu kategori mana yang akan diedit
                                -->
                                <a href="{{ route('categories.edit', $category->id) }}" type="button"
                                    class="btn btn-warning">Edit</a>
                                
                                <!-- 
                                Tombol Hapus: Membuka modal konfirmasi hapus untuk data dengan ID yang diambil dari baris yang sedang dipilih
                                Modal ini dibuat unik berdasarkan ID agar tidak bentrok dengan data lain
                                data-bs-toggle="modal" akan membuka modal Bootstrap
                                data-bs-target="#deleteModal{{ $category->id }}" menentukan modal mana yang akan dibuka
                                -->
                                <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                                    data-bs-target="#deleteModal{{ $category->id }}">
                                    Hapus
                                </button>

                                <!-- 
                                Modal Konfirmasi Hapus: ID modal dibuat unik dengan $category->id
                                Modal yang muncul ketika tombol hapus diklik
                                -->
                                <div class="modal fade" id="deleteModal{{ $category->id }}" tabindex="-1"
                                    aria-labelledby="deleteModalLabel{{ $category->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <!-- Header Modal -->
                                            <div class="modal-header bg-success text-white">
                                                <h5 class="modal-title" id="deleteModalLabel{{ $category->id }}">
                                                    Konfirmasi Hapus</h5>
                                            </div>
                                            <!-- Isi Modal -->
                                            <div class="modal-body">
                                                <!-- 
                                                Pesan konfirmasi dengan nama kategori yang akan dihapus
                                                {{ $category->name }} menampilkan nama kategori yang akan dihapus
                                                -->
                                                Apakah kamu yakin ingin menghapus kategori
                                                <strong>{{ $category->name }}</strong>?
                                            </div>
                                            <!-- Footer Modal dengan Tombol Aksi -->
                                            <div class="modal-footer">
                                                <!-- 
                                                Tombol Batal
                                                data-bs-dismiss="modal" akan menutup modal tanpa melakukan apa-apa
                                                -->
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Batal</button>
                                                <!-- 
                                                Form untuk menghapus kategori
                                                action="{{ route('categories.destroy', $category->id) }}" akan mengirim ke CategoryController::destroy() method
                                                method="POST" untuk mengirim data form
                                                @csrf untuk keamanan CSRF
                                                @method('DELETE') untuk override method menjadi DELETE
                                                -->
                                                <form action="{{ route('categories.destroy', $category->id) }}"
                                                    method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-success">Ya, Hapus</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforeach
            @else
                <!-- 
                Pesan jika tidak ada data kategori di database
                colspan="3" berarti cell ini akan mengambil 3 kolom
                text-center membuat teks berada di tengah
                -->
                <tr>
                    <td class="text-center" colspan="3">Category not found</td>
                </tr>

            @endif
        </tbody>
    </table>
@endsection
