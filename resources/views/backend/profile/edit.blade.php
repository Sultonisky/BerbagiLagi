@extends('backend.layouts.app')

@section('title', 'Edit Profile')

@section('contents')
    <hr />

    <!-- ========================================== -->
    <!-- HALAMAN EDIT PROFILE ADMIN - FORM UPDATE -->
    <!-- ========================================== -->
    <!--
                    Halaman ini menampilkan form untuk mengedit profil admin yang sedang login
                    Data $user dikirim dari ProfileController::editProfile() method
                    Form ini akan mengirim data ke ProfileController::updateProfile() untuk diproses
                    -->
    <div class="row">
        <div class="col-md-12 border-right">
            <div class="p-3 py-5">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="text-right">Edit Profile</h4>
                </div>

                {{-- <!-- 
                Form untuk mengupdate data profil user
                action="{{ route('profile.update') }}" akan mengirim data ke ProfileController::updateProfile() method
                Method POST digunakan untuk mengirim data form ke server
                enctype="multipart/form-data" diperlukan untuk upload file foto
                Tanpa enctype ini, file foto tidak akan terkirim dengan benar
                --> --}}
                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                    <!--
                                    csrf adalah directive Blade untuk menambahkan token keamanan CSRF
                                    Token ini mencegah serangan CSRF (Cross-Site Request Forgery)
                                    Laravel secara otomatis akan memvalidasi token ini di setiap request POST
                                    Jika token tidak valid atau tidak ada, request akan ditolak
                                    -->
                    @csrf
                    <!--
                                    method('PUT') adalah directive Blade untuk mengubah method form menjadi PUT
                                    Laravel menggunakan PUT untuk operasi update data
                                    Ini adalah konvensi RESTful API
                                    -->
                    @method('PUT')

                    {{-- Foto Profil --}}
                    <!--
                                    Menampilkan foto profil user yang sedang ada
                                    Logic: Jika user punya foto di database, tampilkan foto tersebut
                                    Jika tidak ada foto, tampilkan foto default 'profile.png'
                                    asset('storage/') adalah helper Laravel untuk mengakses file di folder storage/app/public/
                                    -->
                    <div class="text-center mb-3">
                        <img src="{{ $user->foto ? asset('storage/' . $user->foto) : asset('storage/img-users/profile.png') }}"
                            class="rounded-circle" width="120" height="120" alt="Foto Profil">
                    </div>

                    <!--
                                    Input file untuk upload foto baru
                                    name="foto" adalah nama field yang akan dikirim ke controller
                                    onchange="previewFoto()" akan menjalankan fungsi JavaScript untuk preview foto (jika ada)
                                    error('foto') mengecek apakah ada error validasi untuk field foto
                                        is-invalid adalah class Bootstrap untuk styling error (border merah)
                                        -->
                    <div class="mb-3">
                        <label class="form-label">Upload Foto</label>
                        <input type="file" name="foto" class="form-control @error('foto') is-invalid @enderror"
                            onchange="previewFoto()">
                        <!--
     Menampilkan pesan error validasi jika ada
                                            error('foto') akan mengecek apakah ada error untuk field 'foto'
                                                $message berisi pesan error yang dikirim dari controller
        d-block memastikan pesan error selalu terlihat
                                                -->
                        @error('foto')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row mt-2">
                        <div class="col-md-6">
                            <label class="labels">Nama</label>
                            <!--
                                                    Input untuk nama user
                                                    name="nama" adalah nama field yang akan dikirim ke controller
                                                    old('nama', $user->nama) akan menampilkan:
                                                    - Nilai lama jika ada error validasi (untuk mempertahankan input user)
                                                    - Nilai dari database ($user->nama) jika tidak ada error
                                                    old() adalah helper Laravel untuk mempertahankan nilai input setelah error
                                                    -->
                            <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                                value="{{ old('nama', $user->nama) }}">
                            <!-- Menampilkan pesan error validasi jika ada -->
                            @error('nama')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="labels">Email</label>
                            <!--
                                                    Input untuk email user
                                                    type="email" akan memvalidasi format email secara otomatis di browser
                                                    Biasanya email tidak bisa diubah untuk keamanan, tapi ini tergantung kebutuhan
                                                    -->
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', $user->email) }}">
                            <!-- Menampilkan pesan error validasi jika ada -->
                            @error('email')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col-md-6">
                            <label class="labels">Phone</label>
                            <!--
                                                    Input untuk nomor telepon user
                                                    name="phone" adalah nama field yang akan dikirim ke controller
                                                    Validasi format nomor telepon biasanya dilakukan di controller
                                                    -->
                            <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                                value="{{ old('phone', $user->phone) }}">
                            <!-- Menampilkan pesan error validasi jika ada -->
                            @error('phone')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="labels">Alamat</label>
                            <!--
                                                    Input untuk alamat user
                                                    name="address" adalah nama field yang akan dikirim ke controller
                                                    Alamat biasanya berupa text panjang, bisa menggunakan textarea jika perlu
                                                    -->
                            <input type="text" name="address" class="form-control @error('address') is-invalid @enderror"
                                value="{{ old('address', $user->address) }}">
                            <!-- Menampilkan pesan error validasi jika ada -->
                            @error('address')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!--
                                            Button untuk submit form update profile
                                            type="submit" akan mengirim data form ke action yang sudah didefinisikan
                                            Saat diklik, data form akan dikirim ke ProfileController::updateProfile() untuk diproses
                                            Controller akan melakukan validasi, update database, dan redirect dengan pesan sukses
                                            -->
                    <div class="mt-5 text-center">
                        <button class="btn btn-primary profile-button" type="submit">Update Profile</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
