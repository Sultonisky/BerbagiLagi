@extends('backend.layouts.app')
@section('title', 'Edit Users')
@section('contents')
    <hr />
    {{-- <!-- Form untuk mengedit data user -->
    <!-- action="{{ route('users.update', $user->id) }}" akan mengirim data ke UserController::update() method -->
    <!-- Method POST digunakan untuk mengirim data form ke server -->
    <!-- enctype="multipart/form-data" diperlukan untuk upload file foto --> --}}
    <form action="{{ route('users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
        <!-- csrf adalah directive Blade untuk menambahkan token keamanan CSRF -->
        <!-- Token ini mencegah serangan CSRF (Cross-Site Request Forgery) -->
        @csrf
        <!-- method('PUT') adalah directive Blade untuk mengubah method form menjadi PUT -->
        <!-- Laravel menggunakan PUT untuk operasi update data -->
        @method('PUT')

        <div class="row">
            <!-- Kolom gambar di sebelah kiri -->
            <div class="col-md-4">
                <!-- Menampilkan foto user yang sudah ada -->
                <!-- asset('storage/' . $user->foto) akan mengambil foto dari folder storage/app/public -->
                <!-- $user->foto adalah nama file foto yang tersimpan di database -->
                <!-- object-fit: cover memastikan gambar tetap proporsional -->
                <img class="foto-preview img-fluid mb-3" src="{{ asset('storage/' . $user->foto) }}"
                    style="max-height: 250px; object-fit: cover; object-position: center;">

                {{-- <!-- Input file untuk upload foto baru -->
                <!-- onchange="previewFoto()" akan menjalankan fungsi JavaScript untuk preview foto -->
                <!-- @error('foto') mengecek apakah ada error validasi untuk field foto -->
                <!-- is-invalid adalah class Bootstrap untuk styling error --> --}}
                <input type="file" name="foto" class="form-control @error('foto') is-invalid @enderror"
                    onchange="previewFoto()">
                <!-- Menampilkan pesan error validasi jika ada -->
                @error('foto')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <!-- Kolom form input di sebelah kanan -->
            <div class="col-md-8">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Name</label>
                        <!-- Input untuk nama user -->
                        <!-- old('nama', $user->nama) akan menampilkan nilai lama jika ada error, atau nilai dari database -->
                        <!-- old() adalah helper Laravel untuk mempertahankan nilai input setelah error -->
                        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                            value="{{ old('nama', $user->nama) }}">
                        <!-- Menampilkan pesan error validasi jika ada -->
                        @error('nama')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <!-- Input untuk email user -->
                        <!-- Type email akan memvalidasi format email secara otomatis -->
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email', $user->email) }}">
                        <!-- Menampilkan pesan error validasi jika ada -->
                        @error('email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">phone</label>
                        <!-- Input untuk nomor telepon user -->
                        <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                            value="{{ old('phone', $user->phone) }}">
                        <!-- Menampilkan pesan error validasi jika ada -->
                        @error('phone')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Address</label>
                        <!-- Input untuk alamat user -->
                        <input type="text" name="address" class="form-control @error('address') is-invalid @enderror"
                            value="{{ old('address', $user->address) }}">
                        <!-- Menampilkan pesan error validasi jika ada -->
                        @error('address')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <!-- Button untuk submit form update -->
                    <!-- Saat diklik, data form akan dikirim ke UserController::update() untuk diproses -->
                    <button type="submit" class="btn btn-warning">Update</button>
                </div>
            </div>
        </div>
    </form>
@endsection
