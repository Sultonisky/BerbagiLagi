@extends('backend.layouts.app')

@section('title', 'Profile')

@section('contents')
    <hr />

    <!-- ========================================== -->
    <!-- HALAMAN PROFILE ADMIN - TAMPILAN READ-ONLY -->
    <!-- ========================================== -->
    <!-- 
    Halaman ini menampilkan profil admin yang sedang login
    Data $user dikirim dari ProfileController::profile() method
    Semua field bersifat readonly (hanya bisa dilihat, tidak bisa diubah)
    Untuk mengubah data, user harus klik tombol "Edit Profil"
    -->
    <div class="row">
        <div class="col-md-12 border-right">
            <div class="p-3 py-5">
                <!-- Header halaman dengan tombol edit -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="text-right">Profile</h4>
                    <!-- 
                    Tombol untuk menuju halaman edit profile
                    route('profile.edit') akan mengarahkan ke ProfileController::editProfile() method
                    Method ini akan menampilkan form edit dengan data user yang sudah ada
                    -->
                    <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-primary">Edit Profil</a>
                </div>

                {{-- Foto Profil --}}
                <!-- 
                Menampilkan foto profil user yang sedang login
                Logic: Jika user punya foto di database, tampilkan foto tersebut
                Jika tidak ada foto, tampilkan foto default 'profile.png'
                asset('storage/') adalah helper Laravel untuk mengakses file di folder storage/app/public/
                File foto disimpan di storage/app/public/img-users/ sesuai dengan konfigurasi di controller
                -->
                <div class="text-center mb-3">
                    <img src="{{ $user->foto ? asset('storage/' . $user->foto) : asset('storage/img-users/profile.png') }}"
                        class="rounded-circle" width="120" height="120" alt="Foto Profil">
                </div>

                <!-- Informasi profil user dalam bentuk form readonly -->
                <div class="row mt-2">
                    <div class="col-md-6">
                        <label class="labels">Nama</label>
                        <!-- 
                        Input nama user dengan readonly
                        $user->nama mengambil data nama dari object user yang dikirim dari controller
                        readonly berarti user tidak bisa mengubah nilai ini di halaman ini
                        Untuk mengubah, user harus klik tombol "Edit Profil"
                        -->
                        <input type="text" class="form-control" value="{{ $user->nama }}" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="labels">Email</label>
                        <!-- 
                        Input email user dengan readonly
                        $user->email mengambil data email dari object user
                        Email biasanya tidak bisa diubah untuk keamanan
                        Jika email kosong, akan menampilkan string kosong
                        -->
                        <input type="text" class="form-control" value="{{ $user->email }}" readonly>
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col-md-6">
                        <label class="labels">Phone</label>
                        <!-- 
                        Input nomor telepon user dengan readonly
                        $user->phone mengambil data phone dari object user
                        Jika phone kosong, akan menampilkan string kosong
                        Field ini bisa diubah di halaman edit profile
                        -->
                        <input type="text" class="form-control" value="{{ $user->phone }}" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="labels">Alamat</label>
                        <!-- 
                        Input alamat user dengan readonly
                        $user->address mengambil data address dari object user
                        Jika address kosong, akan menampilkan string kosong
                        Field ini bisa diubah di halaman edit profile
                        -->
                        <input type="text" class="form-control" value="{{ $user->address }}" readonly>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
