<!-- resources/views/tentang-kami.blade.php -->
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BerbagiLagi - Contact</title>
    <!-- Memanggil file CSS custom untuk styling halaman contact -->
    <link rel="stylesheet" href="{{ asset('admin_assets/css/contact.css') }}">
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
    
    <!-- Pesan Sukses - Menampilkan pesan jika form berhasil dikirim -->
    @if (Session::has('success'))
        <div class="success-message">
            <div class="message-content">
                <i class="fas fa-check-circle"></i>
                <span>{{ Session::get('success') }}</span>
            </div>
            <button class="close-btn" onclick="this.parentElement.style.display='none'">
                <i class="fas fa-times"></i>
            </button>
        </div>
    @endif

    <!-- Section untuk form contact dan informasi kontak -->
    <section class="contact-section">
        <div class="contact-container">
            <h1>Hubungi Kami</h1>
            <p>Punya pertanyaan, saran, atau ingin berdonasi? Kami siap membantu Anda.</p>

            <!-- Social media links - Link ke media sosial -->
            <div class="contact-info">
                <a href="#" class="contact-icon"><i class="fab fa-instagram"></i></a>
                <a href="#" class="contact-icon"><i class="fab fa-facebook"></i></a>
                <a href="#" class="contact-icon"><i class="fab fa-whatsapp"></i></a>
                <a href="#" class="contact-icon"><i class="fab fa-youtube"></i></a>
            </div>

            <!-- Form untuk mengirim feedback/contact -->
            <!-- action="{{ route('contactStore') }}" akan mengirim data ke BerandaController::contactStore() method -->
            <!-- Method POST digunakan untuk mengirim data form ke server -->
            <form action="{{ route('contactStore') }}" method="POST" class="feedback-form">
                <!-- csrf adalah directive Blade untuk menambahkan token keamanan CSRF -->
                <!-- Token ini mencegah serangan CSRF (Cross-Site Request Forgery) -->
                @csrf
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Nama Lengkap</label>
                        <!-- Input untuk nama yang akan disimpan ke database -->
                        <!-- Field ini wajib diisi (required) -->
                        <input type="text" id="name" name="name" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <!-- Input untuk email yang akan disimpan ke database -->
                    <!-- Type email akan memvalidasi format email secara otomatis -->
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="messages">Kritik dan Saran</label>
                    <!-- Textarea untuk pesan yang akan disimpan ke database -->
                    <!-- rows="5" menentukan tinggi textarea -->
                    <textarea id="messages" name="messages" rows="5" required></textarea>
                </div>
                <!-- Button untuk submit form ke BerandaController::contactStore() -->
                <!-- Saat diklik, data form akan dikirim ke controller untuk diproses -->
                <button type="submit">Submit</button>
            </form>
        </div>
    </section>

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

</body>

</html>
