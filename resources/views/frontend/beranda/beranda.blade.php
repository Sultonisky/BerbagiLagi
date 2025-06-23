<!-- resources/views/home.blade.php -->
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BerbagiLagi - Home</title>
    <!-- Memanggil file CSS custom untuk styling halaman beranda -->
    <link rel="stylesheet" href="{{ asset('admin_assets/css/home.css') }}">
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


    <!-- Hero Section - Bagian utama halaman beranda -->
    <section class="hero">
        <div class="hero-left">
            <!-- Memanggil gambar hero dari folder public menggunakan asset() helper -->
            <!-- Gambar ini akan ditampilkan di bagian kiri hero section -->
            <img src="{{ asset('admin_assets/img/hero2.png') }}" alt="Hero 1">
            <img src="{{ asset('admin_assets/img/hero1.png') }}" alt="Hero 2">
        </div>
        <div class="hero-right">
            <h1>Kita Satu, Kita Peduli</h1>
            <p>Wujudkan solidaritas dalam aksi nyata. <br>
                Bantu saudara kita meraih kehidupan yang lebih baik.</p>
            <!-- Form untuk logout yang disembunyikan dengan class 'd-none' -->
            <!-- Form ini akan di-submit oleh JavaScript saat tombol logout diklik -->
            <form id="keluar-app" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
            <div class="social-buttons">
                <a href="https://instagram.com/berbagilagi.id" target="_blank" class="social-btn instagram-btn">
                    <i class="fab fa-instagram"></i>
                    <span>Instagram</span>
                </a>
                <a href="https://wa.me/6281234567890" target="_blank" class="social-btn whatsapp-btn">
                    <i class="fab fa-whatsapp"></i>
                    <span>WhatsApp</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Section untuk menampilkan produk/barang yang tersedia -->
    <section class="produk-hero">
        <div class="produk-kiri">
            <h1>Berbagi Baju, Merajut Rasa Peduli</h1>
            <p>Semua orang layak merasa dihargai dan diperhatikan.</p>
            <!-- Link ke halaman items/barang -->
            <a href="{{ route('penerima.items') }}" class="lihat-btn">Lihat Semua > </a>
        </div>

        <!-- Loop untuk menampilkan data items yang dikirim dari BerandaController -->
        <!-- foreach adalah directive Blade untuk melakukan perulangan -->
        <!-- $items adalah variable yang dikirim dari BerandaController::beranda() method -->
        <!-- Data diambil dari database dengan query: Item dengan relasi Category, status 'tersedia', diacak, maksimal 2 item -->
        @foreach ($items as $item)
            <div class="produk-kanan">
                <div class="produk-card">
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
                        <!-- Menampilkan deskripsi item dari database -->
                        <p>{{ $item->description }}</p>
                        <!-- Button untuk form claim -->
                        <div class="button-group">
                            <!-- Link untuk mengajukan permintaan claim -->
                            <!-- route('claims.form', $item->id) akan mengirim ID item ke BerandaController::formClaim() method -->
                            <!-- Method GET digunakan untuk menampilkan form claim -->
                            <a type="button" href="{{ route('claims.form', $item->id) }}">Ajukan Permintaan +</a>
                        </div>
                    </div>

                </div>


            </div>
        @endforeach
    </section>


    <!-- Section untuk testimoni dan masukan -->
    <section class="masukan-section">
        <div class="masukan-container">
            <h2 class="masukan-heading">Ada Masukan?</h2>
            <p class="masukan-subheading">Yuk, bantu kami jadi lebih baik lagi.</p>

            <div class="testimoni-wrapper">
                <div class="testimoni-card">
                    <div class="user-info">
                        <!-- Menampilkan foto profil testimoni menggunakan asset() helper -->
                        <!-- Gambar ini adalah gambar statis yang sudah disiapkan -->
                        <img src="{{ asset('admin_assets/img/profile1.png') }}" alt="Jacob Jones" class="user-avatar">
                        <div>
                            <strong>Jacob Jones</strong><br>
                            <small>Donatur</small>
                        </div>
                    </div>
                    <p>"Senang sekali bisa ikut berbagi lewat platform ini. Prosesnya mudah dan saya yakin bantuan saya
                        sampai ke yang benar-benar membutuhkan."</p>
                </div>

                <div class="testimoni-card">
                    <div class="user-info">
                        <img src="{{ asset('admin_assets/img/profile2.png') }}" alt="Annette Black"
                            class="user-avatar">
                        <div>
                            <strong>Annette Black</strong><br>
                            <small>Penerima</small>
                        </div>
                    </div>
                    <p>"Kami tidak merasa dikasihani, justru merasa didukung. Terima kasih sudah membuat kami merasa
                        dihargai."</p>
                </div>

                <div class="testimoni-card">
                    <div class="user-info">
                        <img src="{{ asset('admin_assets/img/profile3.png') }}" alt="Jenny Wilson" class="user-avatar">
                        <div>
                            <strong>Jenny Wilson</strong><br>
                            <small>Penerima</small>
                        </div>
                    </div>
                    <p>"Baju-baju yang awalnya cuma tersimpan di lemari, sekarang punya arti baru. Terima kasih sudah
                        jadi jembatan kebaikan."</p>
                </div>

                <div class="testimoni-card">
                    <div class="user-info">
                        <img src="{{ asset('admin_assets/img/profile4.png') }}" alt="Robert Fox" class="user-avatar">
                        <div>
                            <strong>Robert Fox</strong><br>
                            <small>Penerima</small>
                        </div>
                    </div>
                    <p>"Bajunya bagus dan bersih, seperti kiriman dari teman dekat. Terima kasih sudah peduli."</p>
                </div>
            </div>

            <!-- Link ke halaman contact untuk memberikan masukan -->
            <a href="{{ route('contact') }}" class="btn-masukan">Beri Masukan</a>
        </div>
    </section>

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



</body>

</html>
