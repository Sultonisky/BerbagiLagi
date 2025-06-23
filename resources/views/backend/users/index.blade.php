@extends('backend.layouts.app')
@section('title', 'List Users')
@section('contents')

    <!-- Bagian Header dengan Tombol Tambah -->
    <!-- Tombol untuk menambah user baru -->
    <div class="d-flex align-items-center justify-content-between">
        <a href="{{ route('users.create') }}" class="btn btn-success">Add Users</a>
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

    <!-- Tabel Daftar Users -->
    <!-- Tabel responsive untuk menampilkan semua data user -->
    <div class="table-responsive">
        <table class="table table-hover">
            <!-- Header Tabel -->
            <thead class="table-success">
                <tr>
                    <th>No.</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <!-- Isi Tabel -->
            <tbody>
                <!-- Cek apakah ada data users -->
                @if ($users->count() > 0)
                    <!-- Loop untuk menampilkan setiap user -->
                    @foreach ($users as $user)
                        <tr>
                            <!-- Nomor urut -->
                            <td class="align-middle">{{ $loop->iteration }}</td>
                            <!-- Nama user -->
                            <td class="align-middle">{{ $user->nama }}</td>
                            <!-- Email user -->
                            <td class="align-middle">{{ $user->email }}</td>
                            <!-- Nomor telepon user -->
                            <td class="align-middle">{{ $user->phone }}</td>
                            <!-- Alamat user -->
                            <td class="align-middle">{{ $user->address }}</td>
                            <!-- Role user dengan badge berwarna -->
                            <td class="align-middle">
                                @if ($user->role == 'admin')
                                    <!-- Badge merah untuk admin -->
                                    <span class="badge badge-danger">
                                        Admin</span>
                                @elseif($user->role == 'donatur')
                                    <!-- Badge biru untuk donatur -->
                                    <span class="badge badge-primary">
                                        Donatur</span>
                                @elseif($user->role == 'penerima')
                                    <!-- Badge hijau untuk penerima -->
                                    <span class="badge badge-success">
                                        Penerima</span>
                                @endif
                            </td>
                            <!-- Tombol Aksi -->
                            <td class="align-middle">
                                <!-- Grup tombol aksi -->
                                <div class="btn-group" role="group" aria-label="Aksi">
                                    <!-- Tombol Detail: Mengarah ke halaman detail dengan ID yang diambil dari data user pada baris yang sedang dipilih -->
                                    <!-- ID ini digunakan agar backend tahu user mana yang akan ditampilkan detailnya -->
                                    <a href="{{ route('users.show', $user->id) }}" class="btn btn-secondary">Detail</a>
                                    <!-- Tombol Edit: Mengarah ke halaman edit dengan ID yang diambil dari data user pada baris yang sedang dipilih -->
                                    <!-- ID ini digunakan agar backend tahu user mana yang akan diedit -->
                                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning">Edit</a>
                                    
                                    <!-- Tombol Hapus: Membuka modal konfirmasi hapus untuk data dengan ID yang diambil dari baris yang sedang dipilih -->
                                    <!-- Modal ini dibuat unik berdasarkan ID agar tidak bentrok dengan data lain -->
                                    <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                                        data-bs-target="#deleteModal{{ $user->id }}">
                                        Hapus
                                    </button>

                                    <!-- Modal Konfirmasi Hapus: ID modal dibuat unik dengan $user->id -->
                                    <!-- Modal yang muncul ketika tombol hapus diklik -->
                                    <div class="modal fade" id="deleteModal{{ $user->id }}" tabindex="-1"
                                        aria-labelledby="deleteModalLabel{{ $user->id }}" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <!-- Header Modal -->
                                                <div class="modal-header bg-success text-white">
                                                    <h5 class="modal-title" id="deleteModalLabel{{ $user->id }}">
                                                        Konfirmasi Hapus</h5>
                                                </div>
                                                <!-- Isi Modal -->
                                                <div class="modal-body">
                                                    <!-- Pesan konfirmasi dengan nama user yang akan dihapus -->
                                                    Apakah kamu yakin ingin menghapus user
                                                    <strong>{{ $user->nama }}</strong>?
                                                </div>
                                                <!-- Footer Modal dengan Tombol Aksi -->
                                                <div class="modal-footer">
                                                    <!-- Tombol Batal -->
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Batal</button>
                                                    <!-- Form untuk menghapus user -->
                                                    <!-- Menggunakan method DELETE untuk soft delete atau hard delete -->
                                                    <!-- ID user dikirim ke controller agar backend tahu user mana yang akan dihapus -->
                                                    <form action="{{ route('users.destroy', $user->id) }}" method="POST"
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
                    <!-- Pesan jika tidak ada data users -->
                    <tr>
                        <td class="text-center" colspan="7">Tidak ada data user.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
@endsection
