<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Meta tags untuk SEO dan responsivitas -->
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>BerbagiLagi - Login</title>

    <!-- File CSS -->
    <!-- Bootstrap core CSS -->
    <link href="{{ asset('admin_assets/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <!-- CSS kustom untuk halaman login -->
    <link rel="stylesheet" href="{{ asset('admin_assets/css/login_register.css') }}">
    <!-- Favicon aplikasi -->
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('admin_assets/img/logo_icon.png') }}">

    <!-- Font Awesome untuk ikon -->
    <link href="{{ asset('admin_assets/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">

    <!-- Google Font - Nunito -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
</head>

<body>
    <!-- Container Utama -->
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- Card Login Modern -->
                <div class="card card-modern">
                    <div class="row no-gutters">
                        <!-- Bagian Kiri: Gambar -->
                        <div class="col-lg-6 bg-side-image">
                            <img src="{{ asset('admin_assets/img/logo_putih.png') }}" alt="Login Image">
                        </div>

                        <!-- Bagian Kanan: Form Login -->
                        <div class="col-lg-6 p-5">
                            <!-- Header Form -->
                            <div class="text-center mb-4">
                                <h2 class="text-success font-weight-bold">Welcome Back!</h2>
                            </div>

                            <!-- Form Login -->
                            <form action="{{ route('login') }}" method="POST">
                                @csrf

                                <!-- Pesan Error -->
                                <!-- Menampilkan semua error validasi jika ada -->
                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul class="mb-0">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <!-- Input Email -->
                                <div class="form-group">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                                        id="email" name="email" value="{{ old('email') }}"
                                        placeholder="Enter your email" required autofocus>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Input Password -->
                                <div class="form-group">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                                        id="password" name="password" placeholder="Enter your password" required>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Tombol Login -->
                                <button type="submit" class="btn btn-success btn-block font-weight-bold">
                                    Login
                                </button>

                            </form>

                            <!-- Garis Pemisah -->
                            <hr>

                            <!-- Link Register -->
                            <div class="text-center">
                                <a class="small text-success" href="{{ route('register') }}">Create an
                                    Account!</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- File JavaScript -->
    <!-- Bootstrap + jQuery Scripts -->
    <script src="{{ asset('admin_assets/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('admin_assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>
