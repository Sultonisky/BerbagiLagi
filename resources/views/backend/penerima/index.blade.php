@extends('backend.layouts.app')
@section('title', 'Lists Penerima')
@section('contents')

    <!-- Tabel untuk menampilkan daftar penerima -->
    <!-- table-responsive membuat tabel bisa di-scroll horizontal di layar kecil -->
    <div class="table-responsive">
        <!-- Tabel dengan hover effect (baris akan berubah warna saat mouse di atasnya) -->
        <table class="table table-hover">
            <!-- Header tabel dengan background hijau -->
            <thead class="table-success">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <!-- Body tabel untuk menampilkan data -->
            <tbody>
                <!-- Loop untuk menampilkan data users yang dikirim dari PenerimaController -->
                <!-- forelse adalah directive Blade untuk loop dengan kondisi empty -->
                <!-- $users adalah variable yang dikirim dari PenerimaController::index() method -->
                <!-- Data diambil dari database dengan filter role 'penerima' -->
                @forelse ($users as $user)
                    <tr>
                        <!-- Menampilkan nomor urut menggunakan $loop->iteration -->
                        <!-- $loop adalah variable otomatis Laravel untuk informasi loop -->
                        <td>{{ $loop->iteration }}</td>
                        <!-- Menampilkan nama user dari database -->
                        <td>{{ $user->nama }}</td>
                        <!-- Menampilkan email user dari database -->
                        <td>{{ $user->email }}</td>
                        <!-- Menampilkan nomor telepon user dari database -->
                        <!-- ?? '-' artinya jika phone kosong/null, tampilkan '-' -->
                        <td>{{ $user->phone ?? '-' }}</td>
                        <!-- Menampilkan alamat user dari database -->
                        <!-- ?? '-' artinya jika address kosong/null, tampilkan '-' -->
                        <td>{{ $user->address ?? '-' }}</td>
                        <td>
                            <!-- Link untuk melihat detail penerima -->
                            <!-- route('penerima.show', $user->id) akan mengirim ID user ke PenerimaController::show() -->
                            <!-- btn-sm adalah class Bootstrap untuk button kecil -->
                            <a href="{{ route('penerima.show', $user->id) }}" class="btn btn-sm btn-secondary">Detail</a>


                        </td>
                    </tr>
                <!-- empty adalah bagian yang akan ditampilkan jika data kosong -->
                @empty
                    <tr>
                        <!-- colspan="6" artinya cell ini akan mengambil 6 kolom sesuai jumlah header -->
                        <!-- text-center adalah class Bootstrap untuk text center -->
                        <td colspan="6" class="text-center">Belum ada Penerima.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
