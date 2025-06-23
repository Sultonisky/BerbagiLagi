@extends('backend.layouts.app')
@section('title', 'List Items')
@section('contents')
    <!-- ========================================== -->
    <!-- HALAMAN INDEX ITEMS - DAFTAR BARANG -->
    <!-- ========================================== -->
    <!-- 
    Halaman ini menampilkan daftar semua barang (items) yang ada di database
    Data $items dikirim dari ItemController::index() method
    Admin bisa melihat, edit, dan hapus barang dari sini
    -->
    <!-- Bagian Header dengan Tombol Tambah -->
    <!-- Tombol untuk menambah item/barang baru -->
    <div class="d-flex align-items-center justify-content-between">
        <!-- 
        Tombol untuk menambah barang baru
        route('items.create') akan mengarahkan ke ItemController::create() method
        Method ini akan menampilkan form untuk membuat barang baru
        -->
        <a href="{{ route('items.create') }}" class="btn btn-success">Add Items</a>
    </div>

    <hr />
    
    <!-- Pesan Sukses -->
    <!-- Menampilkan pesan sukses jika ada operasi yang berhasil -->
    @if (Session::has('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ Session::get('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    
    <!-- Tabel Daftar Items -->
    <!-- Tabel responsive untuk menampilkan semua data barang -->
    <div class="table-responsive">
        <table class="table table-hover">
            <!-- Header Tabel -->
            <thead class="table-success">
                <tr>
                    <th>No.</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Condition</th>
                    <th>Alamat</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <!-- Isi Tabel -->
            <tbody>
                <!-- 
                Cek apakah ada data items
                $items->count() > 0 mengecek jumlah data barang
                Jika ada data, tampilkan dalam loop foreach
                -->
                @if ($items->count() > 0)
                    <!-- 
                    Loop untuk menampilkan setiap item
                    $items adalah collection dari model Item
                    $item adalah object Item untuk setiap iterasi
                    $loop->iteration adalah nomor urut (1, 2, 3, dst)
                    -->
                    @foreach ($items as $item)
                        <tr>
                            <!-- Nomor urut -->
                            <td class="align-middle">{{ $loop->iteration }}</td>
                            <!-- Nama barang -->
                            <td class="align-middle">{{ $item->name }}</td>
                            <!-- Kategori barang (dengan fallback jika kosong) -->
                            <td class="align-middle">{{ $item->category->name ?? '-' }}</td>
                            <!-- Kondisi barang -->
                            <td class="align-middle">{{ $item->condition }}</td>
                            <!-- Alamat donatur -->
                            <td class="align-middle">{{ $item->user->address }}</td>
                            <!-- Status barang dengan badge berwarna -->
                            <td class="align-middle">
                                @if ($item->status == 'tersedia')
                                    <!-- Badge biru untuk item yang tersedia -->
                                    <span class="badge badge-primary"></i>
                                        Tersedia</span>
                                @elseif($item->status == 'proses')
                                    <!-- Badge kuning untuk item yang sedang diproses -->
                                    <span class="badge badge-warning"></i>
                                        Proses</span>
                                @elseif($item->status == 'didonasikan')
                                    <!-- Badge hijau untuk item yang sudah didonasikan -->
                                    <span class="badge badge-success"></i>
                                        Didonasikan</span>
                                @endif
                            </td>
                            <!-- Tombol Aksi -->
                            <td class="align-middle">
                                <!-- Grup tombol aksi -->
                                <div class="btn-group" role="group" aria-label="Aksi">
                                    <!-- 
                                    Tombol Detail: Mengarah ke halaman detail dengan ID yang diambil dari data item pada baris yang sedang dipilih
                                    route('items.show', $item->id) akan mengarahkan ke ItemController::show() method
                                    ID ini digunakan agar backend tahu item mana yang akan ditampilkan detailnya
                                    -->
                                    <a href="{{ route('items.show', $item->id) }}" class="btn btn-secondary">Detail</a>
                                    <!-- 
                                    Tombol Edit: Mengarah ke halaman edit dengan ID yang diambil dari data item pada baris yang sedang dipilih
                                    route('items.edit', $item->id) akan mengarahkan ke ItemController::edit() method
                                    ID ini digunakan agar backend tahu item mana yang akan diedit
                                    -->
                                    <a href="{{ route('items.edit', $item->id) }}" class="btn btn-warning">Edit</a>
                                    
                                    <!-- 
                                    Tombol Hapus: Membuka modal konfirmasi hapus untuk data dengan ID yang diambil dari baris yang sedang dipilih
                                    Modal ini dibuat unik berdasarkan ID agar tidak bentrok dengan data lain
                                    -->
                                    <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                                        data-bs-target="#deleteModal{{ $item->id }}">
                                        Hapus
                                    </button>

                                    <!-- 
                                    Modal Konfirmasi Hapus: ID modal dibuat unik dengan $item->id
                                    Modal yang muncul ketika tombol hapus diklik
                                    -->
                                    <div class="modal fade" id="deleteModal{{ $item->id }}" tabindex="-1"
                                        aria-labelledby="deleteModalLabel{{ $item->id }}" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <!-- Header Modal -->
                                                <div class="modal-header bg-success text-white">
                                                    <h5 class="modal-title" id="deleteModalLabel{{ $item->id }}">
                                                        Konfirmasi Hapus</h5>
                                                </div>
                                                <!-- Isi Modal -->
                                                <div class="modal-body">
                                                    <!-- Pesan konfirmasi dengan nama barang yang akan dihapus -->
                                                    Apakah kamu yakin ingin menghapus barang
                                                    <strong>{{ $item->name }}</strong>?
                                                </div>
                                                <!-- Footer Modal dengan Tombol Aksi -->
                                                <div class="modal-footer">
                                                    <!-- Tombol Batal -->
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Batal</button>
                                                    <!-- Form untuk menghapus item -->
                                                    <!-- Menggunakan method DELETE untuk soft delete atau hard delete -->
                                                    <!-- ID item dikirim ke controller agar backend tahu item mana yang akan dihapus -->
                                                    <form action="{{ route('items.destroy', $item->id) }}" method="POST"
                                                        class="d-inline">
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
                    <!-- Pesan jika tidak ada data items -->
                    <tr>
                        <td class="text-center" colspan="7">Tidak ada data barang.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
@endsection
