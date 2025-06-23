@extends('backend.layouts.app')
@section('title', 'Create Claim')
@section('contents')
    {{-- ========================================== --}}
    {{-- HALAMAN CREATE CLAIM - FORM TAMBAH KLAIM --}}
    {{-- ========================================== --}}
    {{-- 
    Halaman ini menampilkan form untuk membuat klaim baru
    Data $items dan $users dikirim dari ClaimController::create() method
    Form ini akan mengirim data ke ClaimController::store() untuk diproses
    --}}

    <h5>Create New Claim</h5>
    <hr>

    {{-- 
    Form untuk menyimpan data klaim baru
    action="{{ route('claims.store') }}" akan mengirim data ke ClaimController::store() method
    method="POST" untuk mengirim data form ke server
    Method POST digunakan untuk operasi create/simpan data baru
    --}}
    <form action="{{ route('claims.store') }}" method="POST">
        {{-- 
        @csrf adalah directive Blade untuk menambahkan token keamanan CSRF
        Token ini mencegah serangan CSRF (Cross-Site Request Forgery)
        Laravel secara otomatis akan memvalidasi token ini di setiap request POST
        Jika token tidak valid atau tidak ada, request akan ditolak
        --}}
        @csrf

        <div class="mb-3">
            {{-- 
            Label untuk dropdown item
            for="item_id" menghubungkan label dengan input yang memiliki id="item_id"
            --}}
            <label for="item_id" class="form-label">Item</label>
            {{-- 
            Dropdown untuk memilih barang yang akan diklaim
            name="item_id" adalah nama field yang akan dikirim ke controller
            required berarti field ini wajib diisi
            Data $items dikirim dari controller
            --}}
            <select name="item_id" id="item_id" class="form-control" required>
                <option value="" selected disabled>-- Select Item --</option>
                @foreach ($items as $item)
                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                @endforeach
            </select>
            {{-- 
            Menampilkan pesan error validasi jika ada
            @error('item_id') akan mengecek apakah ada error untuk field 'item_id'
            $message berisi pesan error yang dikirim dari controller
            --}}
            @error('item_id')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            {{-- 
            Label untuk dropdown receiver
            for="receiver_id" menghubungkan label dengan input yang memiliki id="receiver_id"
            --}}
            <label for="receiver_id" class="form-label">Receiver</label>
            {{-- 
            Dropdown untuk memilih penerima klaim
            name="receiver_id" adalah nama field yang akan dikirim ke controller
            required berarti field ini wajib diisi
            Data $users dikirim dari controller
            --}}
            <select name="receiver_id" id="receiver_id" class="form-control" required>
                <option value="" selected disabled>-- Select User --</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}">{{ $user->nama }}</option>
                @endforeach
            </select>
            {{-- Menampilkan pesan error validasi jika ada --}}
            @error('receiver_id')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
        
        <div class="mb-3">
            {{-- 
            Label untuk input nama penerima
            --}}
            <label class="form-label">Name</label>
            {{-- 
            Input untuk nama penerima
            name="name" adalah nama field yang akan dikirim ke controller
            placeholder memberikan petunjuk kepada user apa yang harus diisi
            --}}
            <input type="text" name="name" class="form-control" placeholder="Name">
            {{-- Menampilkan pesan error validasi jika ada --}}
            @error('name')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="mb-3">
            {{-- 
            Label untuk input email penerima
            --}}
            <label class="form-label">Email</label>
            {{-- 
            Input untuk email penerima
            type="email" akan memvalidasi format email secara otomatis di browser
            name="email" adalah nama field yang akan dikirim ke controller
            --}}
            <input type="email" name="email" class="form-control" placeholder="email">
            {{-- Menampilkan pesan error validasi jika ada --}}
            @error('email')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="mb-3">
            {{-- 
            Label untuk input alamat penerima
            --}}
            <label class="form-label">Address</label>
            {{-- 
            Input untuk alamat penerima
            name="address" adalah nama field yang akan dikirim ke controller
            --}}
            <input type="text" name="address" class="form-control" placeholder="address">
            {{-- Menampilkan pesan error validasi jika ada --}}
            @error('address')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            {{-- 
            Label untuk dropdown status
            for="status" menghubungkan label dengan input yang memiliki id="status"
            --}}
            <label for="status" class="form-label">Status</label>
            {{-- 
            Dropdown untuk memilih status klaim
            name="status" adalah nama field yang akan dikirim ke controller
            required berarti field ini wajib diisi
            Default value adalah "menunggu"
            --}}
            <select name="status" id="status" class="form-control" required>
                <option value="menunggu" selected>Menunggu</option>
                <option value="disetujui">Disetujui</option>
                <option value="ditolak">Ditolak</option>
            </select>
            {{-- Menampilkan pesan error validasi jika ada --}}
            @error('status')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- 
        Button untuk submit form create klaim
        d-grid membuat button mengambil lebar penuh
        type="submit" akan mengirim data form ke action yang sudah didefinisikan
        Saat diklik, data form akan dikirim ke ClaimController::store() untuk diproses
        Controller akan melakukan validasi, simpan ke database, dan redirect dengan pesan sukses
        --}}
        <div class="d-grid">
            <button type="submit" class="btn btn-success">Submit</button>
        </div>

    </form>
@endsection
