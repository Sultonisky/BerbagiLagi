@extends('backend.layouts.app')
@section('title', 'Show Penerima')
@section('contents')
    <hr />
    <!-- Halaman untuk menampilkan detail data penerima -->
    <!-- $user adalah data yang dikirim dari PenerimaController::show() method -->
    <div class="row">
        <!-- Kolom gambar di sebelah kiri -->
        <div class="col-md-4">
            <!-- Menampilkan foto user dengan conditional logic -->
            <!-- Jika user memiliki foto, tampilkan foto tersebut -->
            <!-- Jika tidak ada foto, tampilkan foto default 'profile.png' -->
            <!-- asset('storage/img-users/' . $user->foto) akan mengambil foto dari folder storage/app/public/img-users -->
            <!-- asset('storage/img-users/profile.png') adalah foto default jika user tidak punya foto -->
            <img src="{{ $user->foto ? asset('storage/img-users/' . $user->foto) : asset('storage/img-users/profile.png') }}"
                class="foto-preview img-fluid mb-3" style="max-height: 250px; object-fit: cover;">
            <!-- Input file yang di-disable (tidak bisa diubah) -->
            <!-- Disabled karena ini hanya halaman view, bukan edit -->
            <input type="file" name="foto" class="form-control" value="{{ $user->foto }}" disabled>
        </div>

        <!-- Kolom informasi penerima di sebelah kanan -->
        <div class="col-md-8">
            <div class="row mb-3">
                <div class="col-md-6">
                    <!-- Input untuk nama penerima yang di-disable -->
                    <!-- placeholder="nama" memberikan petunjuk isi field -->
                    <!-- disabled membuat field tidak bisa diubah -->
                    <input type="text" name="nama" class="form-control" placeholder="nama" value="{{ $user->nama }}"
                        disabled>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <!-- Input untuk email penerima yang readonly -->
                    <!-- readonly membuat field tidak bisa diubah tapi bisa di-copy -->
                    <input type="text" name="email" class="form-control" placeholder="Email"
                        value="{{ $user->email }}" readonly>
                </div>
                <div class="col-md-6">
                    <!-- Input untuk nomor telepon penerima yang readonly -->
                    <input type="text" name="phone" class="form-control" placeholder="Phone"
                        value="{{ $user->phone }}" readonly>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <!-- Input untuk alamat penerima yang readonly -->
                    <input type="text" name="address" class="form-control" placeholder="Address"
                        value="{{ $user->address }}" readonly>
                </div>
            </div>

            <div class="row">
                <div class="col mb-3">
                    <!-- Link untuk kembali ke halaman index penerima -->
                    <!-- route('penerima.index') akan mengarahkan ke PenerimaController::index() -->
                    <a href="{{ route('penerima.index') }}" class="btn btn-success">back</a>
                </div>
            </div>
        </div>
    </div>
@endsection
