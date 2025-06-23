@extends('backend.layouts.app')
@section('title', 'Show Users')
@section('contents')
    <hr />
    <!-- Halaman untuk menampilkan detail data user -->
    <!-- $user adalah data yang dikirim dari UserController::show() method -->
    <div class="row">
        <!-- Kolom gambar di sebelah kiri -->
        <div class="col-md-4">
            <!-- Menampilkan foto user dari storage -->
            <!-- asset('storage/' . $user->foto) akan mengambil foto dari folder storage/app/public -->
            <!-- $user->foto adalah nama file foto yang tersimpan di database -->
            <!-- object-fit: cover memastikan gambar tetap proporsional -->
            <img src="{{ asset('storage/' . $user->foto) }}" class="foto-preview img-fluid mb-3"
                style="max-height: 250px; object-fit: cover;">
            <!-- Input file yang di-disable (tidak bisa diubah) -->
            <!-- Disabled karena ini hanya halaman view, bukan edit -->
            <input type="file" name="foto" class="form-control" value="{{ $user->foto }}" disabled>
        </div>

        <!-- Kolom informasi user di sebelah kanan -->
        <div class="col-md-8">
            <div class="row mb-3">
                <div class="col-md-6">
                    <!-- Input untuk nama user yang di-disable -->
                    <!-- placeholder="nama" memberikan petunjuk isi field -->
                    <!-- disabled membuat field tidak bisa diubah -->
                    <input type="text" name="nama" class="form-control" placeholder="nama" value="{{ $user->nama }}"
                        disabled>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <!-- Input untuk email user yang readonly -->
                    <!-- readonly membuat field tidak bisa diubah tapi bisa di-copy -->
                    <input type="text" name="email" class="form-control" placeholder="Email"
                        value="{{ $user->email }}" readonly>
                </div>
                <div class="col-md-6">
                    <!-- Input untuk nomor telepon user yang readonly -->
                    <input type="text" name="phone" class="form-control" placeholder="Phone"
                        value="{{ $user->phone }}" readonly>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <!-- Input untuk alamat user yang readonly -->
                    <input type="text" name="address" class="form-control" placeholder="Address"
                        value="{{ $user->address }}" readonly>
                </div>
            </div>

            <div class="row">
                <div class="col mb-3">
                    <!-- Link untuk kembali ke halaman index users -->
                    <!-- route('users.index') akan mengarahkan ke UserController::index() -->
                    <a href="{{ route('users.index') }}" class="btn btn-success">back</a>
                </div>
            </div>
        </div>
    </div>
    </form>

@endsection
