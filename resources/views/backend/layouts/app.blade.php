<!DOCTYPE html>
<html lang="en">

<head>
    {{-- Tag Meta untuk SEO dan Kompatibilitas Browser --}}
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    
    {{-- Judul Halaman --}}
    <title>BerbagiLagi - Dashboard</title>
    
    {{-- File CSS dari Luar --}}
    {{-- FontAwesome untuk ikon-ikon --}}
    <link href="{{ asset('admin_assets/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    
    {{-- Google Fonts - Font Nunito untuk tulisan --}}
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
    
    {{-- Bootstrap 5 - Framework CSS untuk tampilan yang bagus --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">

    {{-- Ikon Website (Favicon) --}}
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('admin_assets/img/logo_icon.png') }}">
    
    {{-- CSS Khusus untuk Tema Admin --}}
    <link href="{{ asset('admin_assets/css/sb-admin-2.min.css') }}" rel="stylesheet">
</head>

<body id="page-top">
    {{-- Pembungkus Utama Halaman --}}
    <div id="wrapper">

        {{-- Menu Samping Kiri --}}
        @include('backend.layouts.sidebar')
        {{-- Akhir dari Menu Samping --}}

        {{-- Area Konten Utama --}}
        <div id="content-wrapper" class="d-flex flex-column">

            {{-- Bagian Konten Atas --}}
            <div id="content">

                {{-- Bar Navigasi Atas --}}
                @include('backend.layouts.navbar')
                {{-- Akhir dari Bar Navigasi --}}

                {{-- Wadah Konten Halaman Utama --}}
                <div class="container-fluid">

                    {{-- Bagian Header Halaman --}}
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">@yield('title')</h1>
                    </div>

                    {{-- Area Konten yang Berubah-ubah --}}
                    @yield('contents')

                    {{-- Baris Konten --}}
                    {{-- Bagian tambahan bisa ditambahkan di sini --}}

                </div>
                {{-- Akhir dari wadah konten --}}

            </div>
            {{-- Akhir dari Konten Utama --}}

            {{-- Bagian Footer --}}
            @include('backend.layouts.footer')
            {{-- Akhir dari Footer --}}

        </div>
        {{-- Akhir dari Pembungkus Konten --}}

    </div>
    {{-- Akhir dari Pembungkus Halaman --}}

    {{-- Tombol Scroll ke Atas --}}
    {{-- Tombol mengambang untuk kembali ke atas halaman --}}
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    {{-- Form Logout yang Tersembunyi --}}
    {{-- Form untuk keluar dari sistem dengan cara yang aman --}}
    <form id="keluar-app" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>
    {{-- Akhir dari form logout --}}

    {{-- File JavaScript dari Luar --}}
    {{-- jQuery - Library JavaScript untuk mengatur elemen halaman --}}
    <script src="{{ asset('admin_assets/vendor/jquery/jquery.min.js') }}"></script>
    
    {{-- Bootstrap Bundle - Termasuk Bootstrap JS dan Popper.js --}}
    <script src="{{ asset('admin_assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    
    {{-- Popper.js - Untuk posisi tooltip dan popover --}}
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
    </script>
    
    {{-- Bootstrap 5 JavaScript --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.min.js"
        integrity="sha384-RuyvpeZCxMJCqVUGFI0Do1mQrods/hhxYlcVfGPOfQtPJh0JCw12tUAZ/Mv10S7D" crossorigin="anonymous">
    </script>

    {{-- Plugin jQuery Easing --}}
    {{-- Memberikan animasi yang halus untuk jQuery --}}
    <script src="{{ asset('admin_assets/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    
    {{-- JavaScript Khusus Tema Admin --}}
    <script src="{{ asset('admin_assets/js/sb-admin-2.min.js') }}"></script>
    
    {{-- Plugin Chart.js --}}
    {{-- Untuk membuat grafik dan diagram --}}
    <script src="{{ asset('admin_assets/vendor/chart.js/Chart.min.js') }}"></script>

    {{-- Fungsi JavaScript Khusus --}}
    {{-- Fungsi untuk Menampilkan Preview Foto --}}
    <script>
        /**
         * Menampilkan preview foto sebelum upload
         * Fungsi ini akan menampilkan gambar yang dipilih user
         * sebelum file dikirim ke server
         */
        function previewFoto() {
            {{-- Ambil elemen input file yang namanya "foto" --}}
            const foto = document.querySelector('input[name="foto"]');
            
            {{-- Ambil elemen untuk menampilkan preview gambar --}}
            const fotoPreview = document.querySelector('.foto-preview');
            
            {{-- Tampilkan elemen preview --}}
            fotoPreview.style.display = 'block';
            
            {{-- Buat FileReader untuk membaca file gambar --}}
            const fotoReader = new FileReader();
            
            {{-- Baca file sebagai Data URL (format yang bisa ditampilkan) --}}
            fotoReader.readAsDataURL(foto.files[0]);
            
            {{-- Ketika file selesai dibaca, lakukan ini: --}}
            fotoReader.onload = function(fotoEvent) {
                {{-- Set sumber gambar preview --}}
                fotoPreview.src = fotoEvent.target.result;
                
                {{-- Set lebar gambar preview --}}
                fotoPreview.style.width = '100%';
            }
        }
    </script>
</body>

</html>
