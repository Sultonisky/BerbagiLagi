@extends('backend.layouts.app')
@section('title', 'Create Users')
@section('contents')
    <hr />
    {{-- Form untuk membuat user baru --}}
    {{-- action="{{ route('users.store') }}" akan mengirim data ke UserController::store() method --}}
    {{-- Method POST digunakan untuk mengirim data form ke server --}}
    {{-- enctype="multipart/form-data" diperlukan untuk upload file foto --}}
    <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
        {{-- @csrf adalah directive Blade untuk menambahkan token keamanan CSRF --}}
        {{-- Token ini mencegah serangan CSRF (Cross-Site Request Forgery) --}}
        @csrf
        <div class="row">
            {{-- Kolom gambar di sebelah kiri --}}
            <div class="col-md-4">
                {{-- Preview foto yang akan diupload --}}
                {{-- Foto ini akan ditampilkan setelah user memilih file --}}
                <img class="foto-preview img-fluid mb-3" style="max-height: 250px; object-fit: cover;">
                {{-- Input file untuk upload foto --}}
                {{-- onchange="previewFoto()" akan menjalankan fungsi JavaScript untuk preview foto --}}
                {{-- @error('foto') mengecek apakah ada error validasi untuk field foto --}}
                {{-- is-invalid adalah class Bootstrap untuk styling error --}}
                <input type="file" name="foto" class="form-control @error('foto') is-invalid @enderror"
                    onchange="previewFoto()">
                {{-- Menampilkan pesan error validasi jika ada --}}
                @error('foto')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            {{-- Kolom form input di sebelah kanan --}}
            <div class="col-md-8">
                <div class="row mb-3">
                    <div class="col-md-6">
                        {{-- Input untuk nama user --}}
                        {{-- placeholder="Nama" memberikan petunjuk isi field --}}
                        {{-- old('nama') akan menampilkan nilai lama jika ada error validasi --}}
                        {{-- old() adalah helper Laravel untuk mempertahankan nilai input setelah error --}}
                        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                            placeholder="Nama" value="{{ old('nama') }}">
                        {{-- Menampilkan pesan error validasi jika ada --}}
                        @error('nama')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        {{-- Input untuk email user --}}
                        {{-- Type email akan memvalidasi format email secara otomatis --}}
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                            placeholder="Email" value="{{ old('email') }}">
                        {{-- Menampilkan pesan error validasi jika ada --}}
                        @error('email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        {{-- Select dropdown untuk memilih role user --}}
                        {{-- selected="selected" membuat "Penerima" menjadi pilihan default --}}
                        <select class="form-control @error('status') is-invalid @enderror" name="role">
                            <option value="penerima" selected>Penerima</option>
                            <option value="donatur">Donatur</option>
                        </select>
                        {{-- Menampilkan pesan error validasi jika ada --}}
                        @error('status')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        {{-- Input untuk password user --}}
                        {{-- Type password akan menyembunyikan karakter yang diketik --}}
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                            placeholder="Password">
                        {{-- Menampilkan pesan error validasi jika ada --}}
                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        {{-- Input untuk nomor telepon user --}}
                        <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                            placeholder="Phone" value="{{ old('phone') }}">
                        {{-- Menampilkan pesan error validasi jika ada --}}
                        @error('phone')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="mb-3">
                    {{-- Textarea untuk alamat user --}}
                    {{-- rows="3" menentukan tinggi textarea --}}
                    <textarea class="form-control @error('address') is-invalid @enderror" name="address" placeholder="Address"
                        rows="3">{{ old('address') }}</textarea>
                    {{-- Menampilkan pesan error validasi jika ada --}}
                    @error('address')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="mb-3">
            {{-- Button untuk submit form create --}}
            {{-- Saat diklik, data form akan dikirim ke UserController::store() untuk diproses --}}
            <button type="submit" class="btn btn-success">Submit</button>
        </div>
    </form>
@endsection
