<!-- resources/views/notifikasi.blade.php -->
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BerbagiLagi - Notifikasi</title>
    <link rel="stylesheet" href="{{ asset('admin_assets/css/history.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <!-- Menggunakan asset() helper untuk memanggil gambar dari folder public -->
                <img src="{{ asset('admin_assets/img/logo_berbagilagi.png') }}" width="250">
            </div>
            <ul class="nav-links">
                <!-- Menggunakan route() helper untuk memanggil route yang sudah didefinisikan di web.php -->
                <!-- Request::is() untuk mengecek apakah URL saat ini sesuai dengan route tertentu -->
                <li><a href="{{ route('beranda') }}"
                        class="nav-link {{ Request::is('beranda') ? 'active' : '' }}">Home</a>
                </li>
                <li><a href="{{ route('penerima.items') }}"
                        class="nav-link {{ Request::is('penerima.items') ? 'active' : '' }}">Barang</a></li>
                <li><a href="{{ route('about') }}" class="nav-link {{ Request::is('about') ? 'active' : '' }}">Tentang
                        Kami</a></li>
                <li><a href="{{ route('contact') }}"
                        class="nav-link {{ Request::is('contact') ? 'active' : '' }}">Kontak Kami</a></li>
            </ul>
            <div class="nav-icons">
                <a href="{{ route('history') }}">
                    <img src="{{ asset('admin_assets/icons/history.png') }}" alt="Notif" class="notif-icon"></a>
                <a href="{{ route('penerima.items') }}" class="btn-primary">Penerima</a>
                <!-- JavaScript untuk logout dengan form submission -->
                <a href="" onclick="event.preventDefault(); document.getElementById('keluar-app').submit();"><img
                        src="{{ asset('admin_assets/icons/logout.png') }}" alt="Logout" class="logout-icons"></a>
            </div>
        </div>
    </nav>

    <div class="request-list">
        <!-- Header untuk tabel history claim -->
        <div class="request-header">
            <span>Gambar</span>
            <span>Nama</span>
            <span>Tanggal Acc</span>
            <span>Waktu Acc</span>
            <span>Claimed At</span>
            <span>Claimed By</span>
            <span>Status</span>
        </div>

        <!-- Loop untuk menampilkan data claims yang dikirim dari Controller -->
        <!-- $claims adalah variable yang dikirim dari BerandaController -->
        @foreach ($claims as $claim)
            <div class="request-card">
                <!-- Menampilkan foto item dari storage -->
                <!-- asset('storage/img-items/' . $claim->item->foto) akan mengambil foto dari storage/app/public/img-items -->
                <img src="{{ asset('storage/' . $claim->item->foto) }}" alt="Item" class="item-image">
                <!-- Menampilkan nama item menggunakan relationship -->
                <div class="item-nama">{{ $claim->item->name }}</div>
                <!-- Menampilkan tanggal approval dengan format Indonesia -->
                <!-- $claim->approved_at adalah timestamp dari database, diformat menjadi d M Y -->
                <div class="item-tanggal">{{ $claim->approved_at ? $claim->approved_at->format('d M Y') : '-' }}</div>
                <!-- Menampilkan waktu approval dengan format jam:menit -->
                <div class="item-waktu">{{ $claim->approved_at ? $claim->approved_at->format('H:i') : '-' }}</div>
                <!-- Menampilkan waktu claim dengan format lengkap -->
                <div class="item-claimed-by">{{ $claim->claimed_at ? $claim->claimed_at->format('d M Y H:i') : '-' }}
                </div>
                <!-- Menampilkan nama user yang melakukan claim menggunakan relationship -->
                <div class="item-claimed-by">{{ $claim->user->nama ?? '-' }}</div>
                <!-- Menampilkan status claim dengan conditional styling -->
                <div class="item-status">
                    @if ($claim->status == 'menunggu')
                        <span class="badge badge-warning">Menunggu</span>
                    @elseif($claim->status == 'disetujui')
                        <span class="badge badge-success">Disetujui</span>
                    @elseif($claim->status == 'ditolak')
                        <span class="badge badge-danger">Ditolak</span>
                    @endif
                </div>
            </div>
        @endforeach

        <!-- Form untuk logout yang disembunyikan -->
        <form id="keluar-app" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>


</body>

</html>
