@extends('backend.layouts.app')
@section('title', 'Edit Claim')
@section('contents')
    <!-- ========================================== -->
    <!-- HALAMAN EDIT CLAIM - FORM UPDATE KLAIM -->
    <!-- ========================================== -->
    <!--
            Halaman ini menampilkan form untuk mengedit klaim yang sudah ada
            Data $claim, $items, dan $users dikirim dari ClaimController::edit() method
            Form ini akan mengirim data ke ClaimController::update() untuk diproses
            -->

    <!-- Bagian Header -->
    <div class="d-flex align-items-center justify-content-between">
        <!--
                Judul halaman edit klaim
                h3 mb-0 adalah class Bootstrap untuk heading level 3 tanpa margin bottom
                text-gray-800 adalah class untuk warna teks abu-abu gelap
                -->
        <h1 class="h3 mb-0 text-gray-800">Edit Claim</h1>
        <!--
                Tombol untuk kembali ke halaman index claims
                route('claims.index') akan mengarahkan ke ClaimController::index() method
                -->
        <a href="{{ route('claims.index') }}" class="btn btn-secondary">Back to List</a>
    </div>

    <hr />

    <!--
            Form untuk mengupdate data klaim
            action="{{ route('claims.update', $claim->id) }}" akan mengirim data ke ClaimController::update() method
            method="POST" untuk mengirim data form ke server
            $claim->id adalah ID klaim yang akan diupdate
            -->
    <form action="{{ route('claims.update', $claim->id) }}" method="POST">
        <!--
                csrf adalah directive Blade untuk menambahkan token keamanan CSRF
                Token ini mencegah serangan CSRF (Cross-Site Request Forgery)
                Laravel secara otomatis akan memvalidasi token ini di setiap request POST
                -->
        @csrf
        <!--
                method('PUT') adalah directive Blade untuk mengubah method form menjadi PUT
                Laravel menggunakan PUT untuk operasi update data
                Ini adalah konvensi RESTful API
                -->
        @method('PUT')

        <div class="row mb-3">
            <div class="col-md-6">
                <!--
                        Label untuk dropdown item
                        for="item_id" menghubungkan label dengan input yang memiliki id="item_id"
                        -->
                <label for="item_id" class="form-label">Item</label>
                <!--
                        Dropdown untuk memilih barang yang diklaim
                        name="item_id" adalah nama field yang akan dikirim ke controller
                        required berarti field ini wajib diisi
                        Data $items dikirim dari controller
                        {{-- {{ $claim->item_id == $item->id ? 'selected' : '' }} menandai item yang sudah dipilih --}}
                        -->
                <select name="item_id" id="item_id" class="form-control" required>
                    @foreach ($items as $item)
                        <option value="{{ $item->id }}" {{ $claim->item_id == $item->id ? 'selected' : '' }}>
                            {{ $item->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <!--
                        Label untuk dropdown receiver
                        for="receiver_id" menghubungkan label dengan input yang memiliki id="receiver_id"
                        -->
                <label for="receiver_id" class="form-label">Receiver</label>
                <!--
                        Dropdown untuk memilih penerima klaim
                        name="receiver_id" adalah nama field yang akan dikirim ke controller
                        required berarti field ini wajib diisi
                        Data $users dikirim dari controller
                        {{-- {{ $claim->receiver_id == $user->id ? 'selected' : '' }} menandai user yang sudah dipilih --}}
                        -->
                <select name="receiver_id" id="receiver_id" class="form-control" required>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" {{ $claim->receiver_id == $user->id ? 'selected' : '' }}>
                            {{ $user->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <!--
                        Label untuk input nama penerima
                        -->
                <label class="form-label">Name</label>
                <!--
                        Input untuk nama penerima
                        name="name" adalah nama field yang akan dikirim ke controller
                        {{-- value="{{ $user->name }}" menampilkan nama user yang dipilih --}}
                        -->
                <input type="text" name="name" class="form-control" placeholder="Name" value="{{ $user->name }}">
            </div>

            <div class="col-md-6">
                <!--
                        Label untuk input email penerima
                        -->
                <label class="form-label">Email</label>
                <!--
                        Input untuk email penerima
                        type="text" seharusnya type="email" untuk validasi otomatis
                        name="email" adalah nama field yang akan dikirim ke controller
                        {{-- value="{{ $user->email }}" menampilkan email user yang dipilih --}}
                        -->
                <input type="text" name="email" class="form-control" placeholder="email" value="{{ $user->email }}">
            </div>

            <div class="col-md-6">
                <!--
                        Label untuk input alamat penerima
                        -->
                <label class="form-label">Address</label>
                <!--
                        Input untuk alamat penerima
                        name="address" adalah nama field yang akan dikirim ke controller
                        {{-- value="{{ $user->address }}" menampilkan alamat user yang dipilih --}}
                        -->
                <input type="text" name="address" class="form-control" placeholder="address"
                    value="{{ $user->address }}">
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <!--
                        Label untuk dropdown status
                        for="status" menghubungkan label dengan input yang memiliki id="status"
                        -->
                <label for="status" class="form-label">Status</label>
                <!--
                        Dropdown untuk memilih status klaim
                        name="status" adalah nama field yang akan dikirim ke controller
                        {{-- {{ $claim->status == 'menunggu' ? 'selected' : '' }} menandai status yang sudah dipilih --}}
                        -->
                <select name="status" id="status" class="form-control">
                    <option value="menunggu" {{ $claim->status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                    <option value="disetujui" {{ $claim->status == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="ditolak" {{ $claim->status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>

            <div class="col-md-6">
                <!--
                        Label untuk input tanggal klaim
                        for="claimed_at" menghubungkan label dengan input yang memiliki id="claimed_at"
                        -->
                <label for="claimed_at" class="form-label">Claimed At</label>
                <!--
                        Input datetime-local untuk tanggal klaim
                        name="claimed_at" adalah nama field yang akan dikirim ke controller
                        type="datetime-local" memungkinkan user memilih tanggal dan waktu
                        {{-- value="{{ $claim->claimed_at ? $claim->claimed_at->format('Y-m-d\TH:i') : '' }}" menampilkan tanggal yang sudah ada --}}
                        format('Y-m-d\TH:i') mengubah format tanggal menjadi format yang diterima input datetime-local
                        -->
                <input type="datetime-local" name="claimed_at" class="form-control"
                    value="{{ $claim->claimed_at ? $claim->claimed_at->format('Y-m-d\TH:i') : '' }}">
            </div>
        </div>

        <div class="mb-3">
            <!--
                    Button untuk submit form update klaim
                    type="submit" akan mengirim data form ke action yang sudah didefinisikan
                    Saat diklik, data form akan dikirim ke ClaimController::update() untuk diproses
                    Controller akan melakukan validasi, update database, dan redirect dengan pesan sukses
                    -->
            <button type="submit" class="btn btn-primary">Update</button>
        </div>
    </form>
@endsection
