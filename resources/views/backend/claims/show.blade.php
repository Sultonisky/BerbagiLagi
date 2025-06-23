@extends('backend.layouts.app')
@section('title', 'Detail Claim')

@section('contents')
    <!-- ========================================== -->
    <!-- HALAMAN SHOW CLAIM - DETAIL KLAIM -->
    <!-- ========================================== -->
    <!-- 
    Halaman ini menampilkan detail lengkap dari satu klaim
    Data $claim dikirim dari ClaimController::show() method
    Semua field bersifat readonly (hanya bisa dilihat, tidak bisa diubah)
    -->
    <hr />
    
    <!-- 
    Informasi detail klaim dalam bentuk grid
    row mb-3 membuat baris dengan margin bottom 3
    col-md-6 membuat kolom dengan lebar 6 dari 12 (setengah layar)
    -->
    <div class="row mb-3">
        <div class="col-md-6">
            <!-- 
            Nama barang yang diklaim
            $claim->item->name mengambil nama barang melalui relasi
            Relasi ini didefinisikan di model Claim
            -->
            <strong>Item:</strong> {{ $claim->item->name }}
        </div>
        <div class="col-md-6">
            <!-- 
            Nama penerima klaim
            $claim->user->nama mengambil nama user melalui relasi
            Relasi ini didefinisikan di model Claim
            -->
            <strong>Receiver:</strong> {{ $claim->user->nama }}
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <!-- 
            Status klaim
            ucfirst($claim->status) mengubah huruf pertama menjadi kapital
            Contoh: "menunggu" menjadi "Menunggu"
            -->
            <strong>Status:</strong> {{ ucfirst($claim->status) }}
        </div>
        <div class="col-md-6">
            <!-- 
            Tanggal klaim dibuat
            $claim->claimed_at adalah timestamp kapan klaim dibuat
            format('d M Y H:i') mengubah format tanggal menjadi "dd MMM yyyy HH:mm"
            Jika claimed_at kosong, tampilkan '-'
            -->
            <strong>Claimed At:</strong>
            {{ $claim->claimed_at ? $claim->claimed_at->format('d M Y H:i') : '-' }}
        </div>
    </div>

    <!-- 
    Kondisional menampilkan tanggal approval jika klaim sudah disetujui
    @if ($claim->approved_at) mengecek apakah ada tanggal approval
    -->
    @if ($claim->approved_at)
        <div class="row mb-3">
            <div class="col-md-6">
                <!-- 
                Tanggal klaim disetujui
                $claim->approved_at adalah timestamp kapan klaim disetujui
                format('d M Y H:i') mengubah format tanggal menjadi "dd MMM yyyy HH:mm"
                -->
                <strong>Approved At:</strong>
                {{ $claim->approved_at->format('d M Y H:i') }}
            </div>
        </div>
    @endif

    <!-- 
    Tombol untuk kembali ke halaman index claims
    route('claims.index') akan mengarahkan ke ClaimController::index() method
    Method ini akan menampilkan daftar semua klaim
    -->
    <a href="{{ route('claims.index') }}" class="btn btn-secondary">Back</a>
@endsection
