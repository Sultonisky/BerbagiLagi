@extends('backend.layouts.app')
@section('title', 'Dashboard')

@section('contents')
    <!-- ========================================== -->
    <!-- HALAMAN DASHBOARD - RINGKASAN STATISTIK -->
    <!-- ========================================== -->
    <!-- 
    Halaman ini menampilkan dashboard admin dengan ringkasan statistik sistem
    Data dikirim dari DashboardController::index() method
    Berisi card statistik dan tabel item terbaru
    -->
    
    <!-- Dashboard Overview Cards -->
    <!-- Menampilkan ringkasan statistik utama dalam bentuk card -->
    <div class="row">
        <!-- Card 1: Total Users / Penerima -->
        <!-- Menampilkan jumlah total user atau penerima berdasarkan role -->
        <div class="col-md-3">
            <div class="card border-left-primary shadow-sm mb-4">
                <div class="card-body">
                    <!-- 
                    Judul card statistik
                    text-muted adalah class Bootstrap untuk teks abu-abu
                    -->
                    <h6 class="text-muted">Total Users / Penerima</h6>
                    <!-- 
                    Nilai statistik yang dikirim dari controller
                    $totalUsersOrPenerima berisi jumlah total user/penerima
                    -->
                    <h4>{{ $totalUsersOrPenerima }}</h4>
                </div>
            </div>
        </div>

        <!-- Card 2: Total Items -->
        <!-- Menampilkan jumlah total item yang tersedia dalam sistem -->
        <div class="col-md-3">
            <div class="card border-left-success shadow-sm mb-4">
                <div class="card-body">
                    <!-- 
                    Judul card statistik untuk total barang
                    border-left-success memberikan border hijau di sebelah kiri
                    -->
                    <h6 class="text-muted">Total Items</h6>
                    <!-- 
                    Nilai statistik total barang
                    $totalItems berisi jumlah total barang di database
                    -->
                    <h4>{{ $totalItems }}</h4>
                </div>
            </div>
        </div>

        <!-- Card 3: Total Claims -->
        <!-- Menampilkan jumlah total klaim yang telah dibuat -->
        <div class="col-md-3">
            <div class="card border-left-warning shadow-sm mb-4">
                <div class="card-body">
                    <!-- 
                    Judul card statistik untuk total klaim
                    border-left-warning memberikan border kuning di sebelah kiri
                    -->
                    <h6 class="text-muted">Total Claims</h6>
                    <!-- 
                    Nilai statistik total klaim
                    $totalClaims berisi jumlah total klaim di database
                    -->
                    <h4>{{ $totalClaims }}</h4>
                </div>
            </div>
        </div>

        <!-- Card 4: Total Messages -->
        <!-- Menampilkan jumlah total pesan/feedback dalam sistem -->
        <div class="col-md-3">
            <div class="card border-left-danger shadow-sm mb-4">
                <div class="card-body">
                    <!-- 
                    Judul card statistik untuk total pesan
                    border-left-danger memberikan border merah di sebelah kiri
                    -->
                    <h6 class="text-muted">Total Messages</h6>
                    <!-- 
                    Nilai statistik total pesan
                    $totalMessages berisi jumlah total pesan di database
                    -->
                    <h4>{{ $totalMessages }}</h4>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Items Table Section -->
    <!-- Menampilkan tabel item terbaru dengan tombol untuk melihat semua -->
    <div class="card mt-4">
        <!-- Card Header dengan judul dan tombol aksi -->
        <div class="card-header d-flex justify-content-between align-items-center">
            <!-- 
            Judul section tabel item terbaru
            strong membuat teks menjadi bold
            -->
            <strong>Latest Items</strong>
            <!-- 
            Tombol untuk navigasi ke halaman items
            route('items.index') akan mengarahkan ke ItemController::index() method
            Method ini akan menampilkan daftar semua barang
            -->
            <a href="{{ route('items.index') }}" class="btn btn-sm btn-primary">View All</a>
        </div>
        
        <!-- Card Body berisi tabel responsive -->
        <div class="card-body p-0">
            <!-- 
            Tabel responsive untuk menampilkan item terbaru
            table-responsive membuat tabel bisa di-scroll horizontal di layar kecil
            -->
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <!-- Table Header -->
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Donatur</th>
                            <th>Created</th>
                        </tr>
                    </thead>
                    
                    <!-- Table Body -->
                    <tbody>
                        @forelse($latestItems as $item)
                            <tr>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->category->name }}</td>
                                <td>
                                    @if ($item->status == 'tersedia')
                                        <span class="badge badge-primary">Tersedia</span>
                                    @elseif($item->status == 'proses')
                                        <span class="badge badge-warning">Proses</span>
                                    @elseif($item->status == 'didonasikan')
                                        <span class="badge badge-success">Didonasikan</span>
                                    @endif
                                </td>
                                <td>{{ $item->user->nama ?? '-' }}</td>
                                <td>{{ $item->created_at->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">No data available.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
