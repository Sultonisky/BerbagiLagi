<!DOCTYPE html>
<html lang="en">

<head>
    <!-- ========================================== -->
    <!-- HALAMAN REGISTER - FORM PENDAFTARAN USER -->
    <!-- ========================================== -->
    <!-- 
    Halaman ini menampilkan form pendaftaran untuk user baru
    Form ini akan mengirim data ke AuthController::registerSave() untuk diproses
    Halaman ini tidak menggunakan layout backend, jadi struktur HTML lengkap
    -->

    <meta charset="utf-8">

    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <meta name="description" content="">

    <meta name="author" content="">
    <title>BerbagiLagi - Register</title>
    <!-- Custom fonts for this template-->

    <!-- 
    Link untuk Font Awesome icons
    asset('admin_assets/vendor/fontawesome-free/css/all.min.css') mengakses file CSS Font Awesome
    Font Awesome menyediakan icon-icon yang bisa digunakan di website
    -->
    <link href="{{ asset('admin_assets/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <!-- 
    Link untuk CSS custom login dan register
    asset('admin_assets/css/login_register.css') mengakses file CSS khusus untuk halaman login/register
    File ini berisi styling khusus untuk form login dan register
    -->
    <link rel="stylesheet" href="{{ asset('admin_assets/css/login_register.css') }}">
    <!-- 
    Favicon website
    asset('admin_assets/img/logo_icon.png') mengakses file gambar logo untuk favicon
    Favicon adalah icon kecil yang muncul di tab browser
    -->
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('admin_assets/img/logo_icon.png') }}">

    <!-- 
    Link untuk Google Fonts - Nunito
    Font Nunito digunakan untuk styling teks di website
    Font ini diambil dari Google Fonts secara online
    -->
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->

    <!-- 
    Link untuk CSS SB Admin 2
    asset('admin_assets/css/sb-admin-2.min.css') mengakses file CSS template admin
    SB Admin 2 adalah template Bootstrap untuk dashboard admin
    -->
    <link href="{{ asset('admin_assets/css/sb-admin-2.min.css') }}" rel="stylesheet">
</head>

<body class="bg-light">
    <!-- 
    Container utama dengan padding vertical 5
    py-5 adalah class Bootstrap untuk padding top dan bottom
    -->
    <div class="container py-5">
        <!-- 
        Row dengan justify-content-center untuk membuat konten berada di tengah
        justify-content-center adalah class Bootstrap untuk alignment horizontal
        -->
        <div class="row justify-content-center">
            <!-- 
            Kolom dengan lebar 10 dari 12 (hampir penuh) pada layar large
            col-lg-10 adalah class Bootstrap untuk responsive grid
            -->
            <div class="col-lg-10">
                <!-- 
                Card modern untuk form register
                card-modern adalah class custom untuk styling card
                -->
                <div class="card card-modern">
                    <!-- 
                    Row tanpa gutter (jarak antar kolom)
                    no-gutters adalah class Bootstrap untuk menghilangkan margin antar kolom
                    -->
                    <div class="row no-gutters">
                        <!-- 
                        Kolom kiri dengan gambar background
                        col-lg-5 membuat kolom dengan lebar 5 dari 12
                        bg-side-image adalah class custom untuk background image
                        -->
                        <div class="col-lg-5 bg-side-image">
                            <!-- 
                            Logo putih untuk background
                            asset('admin_assets/img/logo_putih.png') mengakses file gambar logo putih
                            Alt text untuk accessibility
                            -->
                            <img src="{{ asset('admin_assets/img/logo_putih.png') }}" alt="Register Image">
                        </div>
                        <!-- 
                        Kolom kanan dengan form register
                        col-lg-7 membuat kolom dengan lebar 7 dari 12
                        p-5 adalah class Bootstrap untuk padding 5
                        -->
                        <div class="col-lg-7 p-5">
                            <!-- 
                            Judul form register
                            text-center membuat teks berada di tengah
                            text-success adalah class Bootstrap untuk warna hijau
                            font-weight-bold membuat teks menjadi bold
                            mb-4 adalah class Bootstrap untuk margin bottom 4
                            -->
                            <div class="text-center">
                                <h2 class="text-success font-weight-bold mb-4">Create an Account!</h2>
                            </div>
                            <!-- 
                            Form untuk pendaftaran user baru
                            action="{{ route('registerSave') }}" akan mengirim data ke AuthController::registerSave() method
                            method="POST" untuk mengirim data form ke server
                            Method POST digunakan untuk operasi create/simpan data baru
                            -->
                            <form action="{{ route('registerSave') }}" method="POST">
                                <!-- 
                                @csrf adalah directive Blade untuk menambahkan token keamanan CSRF
                                Token ini mencegah serangan CSRF (Cross-Site Request Forgery)
                                Laravel secara otomatis akan memvalidasi token ini di setiap request POST
                                Jika token tidak valid atau tidak ada, request akan ditolak
                                -->
                                @csrf
                                
                                <!-- 
                                Input untuk nama user
                                form-group adalah class Bootstrap untuk grouping form elements
                                name="nama" adalah nama field yang akan dikirim ke controller
                                type="text" untuk input teks biasa
                                placeholder="Name" memberikan petunjuk kepada user apa yang harus diisi
                                form-control adalah class Bootstrap untuk styling input
                                -->
                                <div class="form-group">
                                    <input name="nama" type="text" class="form-control" placeholder="Name">
                                </div>
                                
                                <!-- 
                                Input untuk email user
                                name="email" adalah nama field yang akan dikirim ke controller
                                type="email" akan memvalidasi format email secara otomatis di browser
                                placeholder="Email Address" memberikan petunjuk kepada user
                                -->
                                <div class="form-group">
                                    <input name="email" type="email" class="form-control"
                                        placeholder="Email Address">
                                </div>
                                
                                <!-- 
                                Input untuk nomor telepon user
                                name="phone" adalah nama field yang akan dikirim ke controller
                                type="number" akan memvalidasi input hanya angka
                                placeholder="Phone" memberikan petunjuk kepada user
                                -->
                                <div class="form-group">
                                    <input name="phone" type="number" class="form-control" placeholder="Phone">
                                </div>
                                
                                <!-- 
                                Row untuk input password dan konfirmasi password
                                form-group row membuat form group dengan sistem grid Bootstrap
                                -->
                                <div class="form-group row">
                                    <!-- 
                                    Kolom untuk input password
                                    col-sm-6 membuat kolom dengan lebar 6 dari 12 pada layar small
                                    mb-3 mb-sm-0 adalah class Bootstrap untuk margin bottom
                                    -->
                                    <div class="col-sm-6 mb-3 mb-sm-0">
                                        <!-- 
                                        Input untuk password
                                        name="password" adalah nama field yang akan dikirim ke controller
                                        type="password" akan menyembunyikan input dengan dots
                                        placeholder="Password" memberikan petunjuk kepada user
                                        -->
                                        <input name="password" type="password" class="form-control"
                                            placeholder="Password">
                                    </div>
                                    <!-- 
                                    Kolom untuk input konfirmasi password
                                    col-sm-6 membuat kolom dengan lebar 6 dari 12 pada layar small
                                    -->
                                    <div class="col-sm-6">
                                        <!-- 
                                        Input untuk konfirmasi password
                                        name="password_confirmation" adalah nama field yang akan dikirim ke controller
                                        Laravel secara otomatis akan memvalidasi password_confirmation dengan password
                                        placeholder="Repeat Password" memberikan petunjuk kepada user
                                        -->
                                        <input name="password_confirmation" type="password" class="form-control"
                                            placeholder="Repeat Password">
                                    </div>
                                </div>
                                
                                <!-- 
                                Button untuk submit form register
                                type="submit" akan mengirim data form ke action yang sudah didefinisikan
                                btn-success adalah class Bootstrap untuk tombol hijau
                                btn-block membuat tombol mengambil lebar penuh
                                Saat diklik, data form akan dikirim ke AuthController::registerSave() untuk diproses
                                Controller akan melakukan validasi, simpan ke database, dan redirect ke halaman login
                                -->
                                <button type="submit" class="btn btn-success btn-block">Register Account</button>
                            </form>
                            
                            <!-- 
                            Garis pemisah antara form dan link login
                            hr adalah tag HTML untuk horizontal rule
                            -->
                            <hr>
                            
                            <!-- 
                            Link untuk menuju halaman login
                            text-center membuat teks berada di tengah
                            small adalah class Bootstrap untuk teks kecil
                            text-success adalah class Bootstrap untuk warna hijau
                            route('login') akan mengarahkan ke AuthController::login() method
                            -->
                            <div class="text-center">
                                <a class="small text-success" href="{{ route('login') }}">Already have an
                                    account? Login!</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->

    <!-- 
    Script jQuery
    asset('admin_assets/vendor/jquery/jquery.min.js') mengakses file JavaScript jQuery
    jQuery adalah library JavaScript untuk manipulasi DOM dan AJAX
    -->
    <script src="{{ asset('admin_assets/vendor/jquery/jquery.min.js') }}"></script>

    <!-- 
    Script Bootstrap bundle
    asset('admin_assets/vendor/bootstrap/js/bootstrap.bundle.min.js') mengakses file JavaScript Bootstrap
    Bootstrap bundle berisi semua komponen JavaScript Bootstrap termasuk Popper.js
    -->
    <script src="{{ asset('admin_assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Core plugin JavaScript-->

    <!-- 
    Script jQuery Easing
    asset('admin_assets/vendor/jquery-easing/jquery.easing.min.js') mengakses file JavaScript jQuery Easing
    jQuery Easing menyediakan efek animasi yang lebih smooth
    -->
    <script src="{{ asset('admin_assets/vendor/jquery-easing/jquery.easing.min.js') }}"></script>

    <!-- Custom scripts for all pages-->

    <!-- 
    Script SB Admin 2
    asset('admin_assets/js/sb-admin-2.min.js') mengakses file JavaScript template admin
    File ini berisi script custom untuk template SB Admin 2
    -->
    <script src="{{ asset('admin_assets/js/sb-admin-2.min.js') }}"></script>
</body>

</html>
