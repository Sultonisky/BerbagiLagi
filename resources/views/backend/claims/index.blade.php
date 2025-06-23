@extends('backend.layouts.app')
@section('title', 'List Claims')
@section('contents')
    <!-- ========================================== -->
    <!-- HALAMAN INDEX CLAIMS - DAFTAR KLAIM -->
    <!-- ========================================== -->
    <!-- 
    Halaman ini menampilkan daftar semua klaim yang ada di database
    Data $claims dikirim dari ClaimController::index() method
    Admin bisa melihat, edit, dan hapus klaim dari sini
    -->
    
    <!-- Bagian Header dengan Tombol Tambah -->
    <!-- Tombol untuk menambah klaim baru -->
    <div class="d-flex align-items-center justify-content-between">
        <!-- 
        Tombol untuk menambah klaim baru
        route('claims.create') akan mengarahkan ke ClaimController::create() method
        Method ini akan menampilkan form untuk membuat klaim baru
        -->
        <a href="{{ route('claims.create') }}" class="btn btn-success">Add Claims</a>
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
    
    <!-- Tabel Daftar Claims -->
    <!-- Tabel responsive untuk menampilkan semua data klaim -->
    <div class="table-responsive">
        <table class="table table-hover">
            <!-- Header Tabel -->
            <thead class="table-success">
                <tr>
                    <th>No.</th>
                    <th>Item Name</th>
                    <th>Receiver Name</th>
                    <th>Email</th>
                    <th>Address</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <!-- Isi Tabel -->
            <tbody>
                <!-- 
                Cek apakah ada data claims
                $claims->count() > 0 mengecek jumlah data klaim
                Jika ada data, tampilkan dalam loop foreach
                -->
                @if ($claims->count() > 0)
                    <!-- 
                    Loop untuk menampilkan setiap claim
                    $claims adalah collection dari model Claim
                    $claim adalah object Claim untuk setiap iterasi
                    $loop->iteration adalah nomor urut (1, 2, 3, dst)
                    -->
                    @foreach ($claims as $claim)
                        <tr>
                            <!-- Nomor urut -->
                            <td class="align-middle">{{ $loop->iteration }}</td>
                            <!-- 
                            Nama barang yang diklaim
                            $claim->item->name mengambil nama barang melalui relasi
                            Relasi ini didefinisikan di model Claim
                            -->
                            <td class="align-middle">{{ $claim->item->name }}</td>
                            <!-- 
                            Nama penerima
                            $claim->user->nama mengambil nama user melalui relasi
                            Relasi ini didefinisikan di model Claim
                            -->
                            <td class="align-middle">{{ $claim->user->nama }}</td>
                            <!-- 
                            Email penerima
                            $claim->email mengambil data email dari object claim
                            -->
                            <td class="align-middle">{{ $claim->email }}</td>
                            <!-- 
                            Alamat penerima
                            $claim->address mengambil data alamat dari object claim
                            -->
                            <td class="align-middle">{{ $claim->address }}</td>
                            <!-- 
                            Status klaim dengan badge berwarna
                            Badge memberikan tampilan yang menarik untuk status
                            -->
                            <td class="align-middle">
                                @if ($claim->status == 'menunggu')
                                    <!-- 
                                    Badge kuning untuk klaim yang menunggu
                                    badge-warning adalah class Bootstrap untuk badge kuning
                                    -->
                                    <span class="badge badge-warning"></i>
                                        Menunggu</span>
                                @elseif($claim->status == 'disetujui')
                                    <!-- 
                                    Badge hijau untuk klaim yang disetujui
                                    badge-success adalah class Bootstrap untuk badge hijau
                                    -->
                                    <span class="badge badge-success"></i>
                                        Disetujui</span>
                                @elseif($claim->status == 'ditolak')
                                    <!-- 
                                    Badge merah untuk klaim yang ditolak
                                    badge-danger adalah class Bootstrap untuk badge merah
                                    -->
                                    <span class="badge badge-danger"></i>
                                        Ditolak</span>
                                @endif
                            </td>
                            <!-- Tombol Aksi -->
                            <td class="align-middle">
                                <!-- Grup tombol aksi -->
                                <div class="btn-group" role="group" aria-label="Aksi">
                                    <!-- 
                                    Tombol Detail: Mengarah ke halaman detail dengan ID yang diambil dari data claim pada baris yang sedang dipilih
                                    route('claims.show', $claim->id) akan mengarahkan ke ClaimController::show() method
                                    ID ini digunakan agar backend tahu claim mana yang akan ditampilkan detailnya
                                    -->
                                    <a href="{{ route('claims.show', $claim->id) }}" class="btn btn-secondary">Detail</a>
                                    <!-- 
                                    Tombol Edit: Mengarah ke halaman edit dengan ID yang diambil dari data claim pada baris yang sedang dipilih
                                    route('claims.edit', $claim->id) akan mengarahkan ke ClaimController::edit() method
                                    ID ini digunakan agar backend tahu claim mana yang akan diedit
                                    -->
                                    <a href="{{ route('claims.edit', $claim->id) }}" class="btn btn-warning">Edit</a>
                                    
                                    <!-- 
                                    Tombol Hapus: Membuka modal konfirmasi hapus untuk data dengan ID yang diambil dari baris yang sedang dipilih
                                    Modal ini dibuat unik berdasarkan ID agar tidak bentrok dengan data lain
                                    -->
                                    <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                                        data-bs-target="#deleteModal{{ $claim->id }}">
                                        Hapus
                                    </button>

                                    <!-- 
                                    Modal Konfirmasi Hapus: ID modal dibuat unik dengan $claim->id
                                    Modal yang muncul ketika tombol hapus diklik
                                    -->
                                    <div class="modal fade" id="deleteModal{{ $claim->id }}" tabindex="-1"
                                        aria-labelledby="deleteModalLabel{{ $claim->id }}" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <!-- Header Modal -->
                                                <div class="modal-header bg-success text-white">
                                                    <h5 class="modal-title" id="deleteModalLabel{{ $claim->id }}">
                                                        Konfirmasi Hapus</h5>
                                                </div>
                                                <!-- Isi Modal -->
                                                <div class="modal-body">
                                                    <!-- 
                                                    Pesan konfirmasi dengan nama penerima yang akan dihapus
                                                    {{ $claim->user->nama }} menampilkan nama penerima klaim
                                                    -->
                                                    Apakah kamu yakin ingin menghapus klaim dari
                                                    <strong>{{ $claim->user->nama }}</strong>?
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
                                                    Form untuk menghapus claim
                                                    action="{{ route('claims.destroy', $claim->id) }}" akan mengirim ke ClaimController::destroy() method
                                                    method="POST" untuk mengirim data form
                                                    @csrf untuk keamanan CSRF
                                                    @method('DELETE') untuk override method menjadi DELETE
                                                    -->
                                                    <form action="{{ route('claims.destroy', $claim->id) }}" method="POST"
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
                    <!-- 
                    Pesan jika tidak ada data claims
                    colspan="7" berarti cell ini akan mengambil 7 kolom
                    text-center membuat teks berada di tengah
                    -->
                    <tr>
                        <td class="text-center" colspan="7">Tidak ada data klaim.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
@endsection
