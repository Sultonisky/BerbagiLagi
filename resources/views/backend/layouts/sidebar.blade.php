{{-- Menu Navigasi Samping --}}
{{-- Menu samping dengan warna hijau(success) dan tema gelap --}}
<ul class="navbar-nav bg-gradient-success sidebar sidebar-dark accordion" id="accordionSidebar">

    {{-- Bagian Logo dan Nama Aplikasi --}}
    {{-- Logo dan nama aplikasi di bagian atas menu samping --}}
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="">
        {{-- Ikon font awesome aplikasi dengan efek putar --}}
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-solid fa-hand-holding-heart"></i>
        </div>
        {{-- Nama aplikasi --}}
        <div class="sidebar-brand-text mx-3">BerbagiLagi</div>
    </a>

    {{-- Garis Pemisah --}}
    <hr class="sidebar-divider my-0">

    {{-- Item Menu Navigasi --}}
    
    {{-- Menu 1: Dashboard --}}
    {{-- Halaman utama untuk melihat ringkasan sistem --}}
    <li class="nav-item">
        <a class="nav-link" href="{{ route('dashboard') }}">
            <i class="fas fa-solid fa-house-user"></i>
            <span>Dashboard</span>
        </a>
    </li>

    {{-- Menu 2: Kelola Pengguna --}}
    {{-- Halaman untuk mengatur semua pengguna dalam sistem --}}
    <li class="nav-item">
        <a class="nav-link" href="{{ route('users.index') }}">
            <i class="fas fa-solid fa-users"></i>
            <span>Users</span>
        </a>
    </li>

    {{-- Menu 3: Kelola Penerima --}}
    {{-- Halaman khusus untuk mengatur data penerima donasi --}}
    <li class="nav-item">
        <a class="nav-link" href="{{ route('penerima.index') }}">
            <i class="fas fa-solid fa-users"></i>
            <span>Penerima</span>
        </a>
    </li>

    {{-- Menu 4: Kelola Kategori --}}
    {{-- Halaman untuk mengatur kategori barang donasi --}}
    <li class="nav-item">
        <a class="nav-link" href="{{ route('categories.index') }}">
            <i class="fas fa-solid fa-layer-group"></i>
            <span>Category</span>
        </a>
    </li>

    {{-- Menu 5: Kelola Barang --}}
    {{-- Halaman untuk mengatur semua barang donasi --}}
    <li class="nav-item">
        <a class="nav-link" href="{{ route('items.index') }}">
            <i class="fas fa-solid fa-gift"></i>
            <span>Items</span>
        </a>
    </li>

    {{-- Menu 6: Kelola Klaim --}}
    {{-- Halaman untuk mengatur klaim barang oleh penerima --}}
    <li class="nav-item">
        <a class="nav-link" href="{{ route('claims.index') }}">
            <i class="fas fa-solid fa-check-double"></i>
            <span>Claims</span>
        </a>
    </li>

    {{-- Menu 7: Kelola Pesan/Feedback --}}
    {{-- Halaman untuk mengatur pesan dan saran dari pengguna --}}
    <li class="nav-item">
        <a class="nav-link" href="{{ route('messages.index') }}">
            <i class="fas fa-solid fa-comments"></i>
            <span>Feedback</span>
        </a>
    </li>

    {{-- Garis Pemisah Bawah --}}
    {{-- Garis pemisah di bagian bawah menu samping --}}
    <hr class="sidebar-divider d-none d-md-block">

    {{-- Tombol Sembunyikan Menu Samping --}}
    {{-- Tombol untuk menyembunyikan/menampilkan menu samping (hanya di desktop) --}}
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
