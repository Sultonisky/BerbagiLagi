<!-- resources/views/barang.blade.php -->
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BerbagiLagi - Home</title>
    <!-- Memanggil file CSS custom untuk styling halaman items/barang -->
    <link rel="stylesheet" href="{{ asset('admin_assets/css/items.css') }}">
    <!-- Memanggil Font Awesome untuk icon-icon yang digunakan -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>

<body>

    <!-- Navbar - Bagian navigasi atas website -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <!-- asset() adalah helper Laravel untuk memanggil file dari folder public -->
                <!-- admin_assets/img/logo_berbagilagi.png adalah path ke file gambar logo -->
                <img src="{{ asset('admin_assets/img/logo_berbagilagi.png') }}" width="250">
            </div>
            <ul class="nav-links">
                <!-- route() adalah helper Laravel untuk memanggil URL berdasarkan nama route yang sudah didefinisikan di file routes/web.php -->
                <!-- Request::is() adalah helper untuk mengecek apakah URL saat ini sama dengan route tertentu -->
                <!-- Jika URL saat ini adalah 'beranda', maka class 'active' akan ditambahkan untuk styling -->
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
                <!-- Link ke halaman history/riwayat claim -->
                <a href="{{ route('history') }}">
                    <img src="{{ asset('admin_assets/icons/history.png') }}" alt="History" class="history-icon"></a>
                <a href="{{ route('penerima.items') }}" class="btn-primary">Penerima</a>
                <!-- JavaScript untuk logout - mencegah link default dan submit form logout -->
                <!-- event.preventDefault() mencegah link melakukan refresh halaman -->
                <!-- document.getElementById('keluar-app').submit() menjalankan form logout yang tersembunyi -->
                <a href="" onclick="event.preventDefault(); document.getElementById('keluar-app').submit();"><img
                        src="{{ asset('admin_assets/icons/logout.png') }}" alt="Logout" class="logout-icons"></a>
            </div>

        </div>

    </nav>

    <!-- Sub Category Tabs - Tab untuk filter kategori barang -->
    <!-- Tab ini akan memungkinkan user untuk memfilter barang berdasarkan kategori -->
    <div class="sub-category">
        <button class="tab active" data-category="semua">Semua</button>
        <button class="tab" data-category="baju">Baju</button>
        <button class="tab" data-category="celana">Celana</button>
        <button class="tab" data-category="jacket">jacket</button>
        <button class="tab" data-category="sepatu">Sepatu</button>
        <button class="tab" data-category="sandal">Sandal</button>
    </div>


    <!-- Produk Wrapper + Grid - Container untuk menampilkan semua barang -->
    <div class="produk-wrapper">
        <div class="produk-container">
            <!-- Loop untuk menampilkan data items yang dikirim dari BerandaController -->
            <!-- foreach adalah directive Blade untuk melakukan perulangan -->
            <!-- $items adalah variable yang dikirim dari BerandaController::items() method -->
            <!-- Data diambil dari database dengan query: Item dengan relasi Category dan User, status 'tersedia' -->
            @foreach ($items as $item)
                <div class="produk-card baju">
                    <!-- Form untuk mengajukan claim item (dikomentari karena menggunakan link) -->
                    <!-- Sebelumnya menggunakan form POST, sekarang menggunakan link GET -->
                    {{-- <form action="{{ route('itemsClaim', $item->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="item_id" value="{{ $item->id }}"> --}}
                    <!-- Menampilkan foto item dari storage -->
                    <!-- asset('storage/' . $item->foto) akan mengambil foto dari folder storage/app/public -->
                    <!-- $item->foto adalah nama file foto yang tersimpan di database -->
                    <img src="{{ asset('storage/' . $item->foto) }}" alt="Produk">
                    <div class="produk-info">
                        <!-- Menampilkan nama kategori dan nama item -->
                        <!-- $item->category->name menggunakan relationship untuk mengambil nama kategori -->
                        <!-- Relationship adalah cara Laravel untuk menghubungkan data antar tabel -->
                        <h3>{{ $item->category->name }} - {{ $item->name }}</h3>
                        <p>
                            <!-- Conditional untuk menampilkan status item dengan styling yang berbeda -->
                            <!-- if adalah directive Blade untuk kondisi -->
                            @if ($item->status == 'tersedia')
                                <span>Tersedia</span>
                            @elseif($item->status == 'proses')
                                <span>Proses</span>
                            @elseif($item->status == 'didonasikan')
                                <span>Didonasikan</span>
                            @endif | {{ $item->condition }}
                        </p>
                        <div class="button-group">
                            <!-- Link untuk mengajukan permintaan claim -->
                            <!-- route('claims.form', $item->id) akan mengirim ID item ke BerandaController::formClaim() method -->
                            <!-- Method GET digunakan untuk menampilkan form claim -->
                            <a type="button" href="{{ route('claims.form', $item->id) }}">Ajukan Permintaan +</a>
                        </div>
                    </div>
                    {{-- </form> --}}
                </div>
            @endforeach

        </div>
    </div>

    <!-- Form untuk logout yang disembunyikan dengan class 'd-none' -->
    <!-- Form ini akan di-submit oleh JavaScript saat tombol logout diklik -->
    <form id="keluar-app" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>


    <!-- Footer - Bagian bawah website -->
    <footer class="footer">
        <hr class="footer-divider" />
        <div class="footer-content">
            <!-- Menampilkan logo footer menggunakan asset() helper -->
            <img src="{{ asset('admin_assets/img/logo_berbagilagi.png') }}" alt="Logo BerbagiLagi"
                class="footer-logo" />

            <p class="footer-description">
                BerbagiLagi adalah platform untuk berbagi kebutuhan kepada yang membutuhkan.
            </p>

            <!-- Social media links -->
            <div class="footer-socials">
                <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook"></i></a>
                <a href="#" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                <a href="#" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
            </div>
        </div>
    </footer>
    <!-- Memanggil file JavaScript untuk fungsi filter kategori -->
    <!-- File filter.js berisi logic untuk memfilter barang berdasarkan kategori yang dipilih -->
    <script src="{{ asset('admin_assets/js/filter.js') }}"></script>
</body>

</html>
