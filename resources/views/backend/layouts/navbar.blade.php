{{-- Bar Navigasi Atas --}}
{{-- Bar navigasi dengan warna putih dan bayangan untuk tampilan yang menonjol --}}
<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

    {{-- Tombol Sembunyikan Menu Samping di Mobile --}}
    {{-- Tombol untuk menyembunyikan/menampilkan menu samping di layar kecil --}}
    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
        <i class="fa fa-bars"></i>
    </button>

    {{-- Item Navigasi di Sisi Kanan --}}
    <ul class="navbar-nav ml-auto">

        {{-- Dropdown Pencarian di Mobile --}}
        {{-- Menu pencarian yang hanya muncul di layar kecil --}}
        <li class="nav-item dropdown no-arrow d-sm-none">
            <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button" data-toggle="dropdown"
                aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-search fa-fw"></i>
            </a>
            {{-- Menu Dropdown Pencarian --}}
            <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in"
                aria-labelledby="searchDropdown">
                <form class="form-inline mr-auto w-100 navbar-search">
                    <div class="input-group">
                        <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..."
                            aria-label="Search" aria-describedby="basic-addon2">
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="button">
                                <i class="fas fa-search fa-sm"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </li>

        {{-- Bagian Kode PHP untuk Notifikasi --}}
        @php
            use App\Models\Claim;

            $notifikasiKlaim = Claim::with('item', 'user')->where('status', 'menunggu')->latest()->take(5)->get();

            // {{-- Hitung jumlah notifikasi untuk badge (tanda merah) --}}
            $jumlahNotifikasi = $notifikasiKlaim->count();
        @endphp

        // {{-- Dropdown Notifikasi --}}
        // {{-- Menu untuk menampilkan notifikasi klaim yang menunggu persetujuan --}}
        <li class="nav-item dropdown no-arrow mx-1">
            <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button" data-toggle="dropdown"
                aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-bell fa-fw"></i>
                {{-- Badge merah untuk jumlah notifikasi --}}
                @if ($jumlahNotifikasi > 0)
                    <span class="badge badge-danger badge-counter">{{ $jumlahNotifikasi }}</span>
                @endif
            </a>

            {{-- Menu Dropdown Notifikasi --}}
            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                aria-labelledby="alertsDropdown">
                <h6 class="dropdown-header">Klaim Menunggu Persetujuan</h6>

                {{-- Loop notifikasi klaim, tampilkan jika ada, jika tidak tampilkan pesan kosong --}}
                @forelse($notifikasiKlaim as $notif)
                    <a class="dropdown-item d-flex align-items-center" href="{{ route('claims.show', $notif->id) }}">
                        <div class="mr-3">
                            <div class="icon-circle bg-warning">
                                <i class="fas fa-box text-white"></i>
                            </div>
                        </div>
                        <div>
                            <div class="small text-gray-500">{{ $notif->claimed_at->format('d M Y') }}</div>
                            <span class="font-weight-bold">
                                Item "{{ $notif->item->name }}" diklaim oleh {{ $notif->user->nama }}
                            </span>
                        </div>
                    </a>
                @empty
                    <div class="dropdown-item text-gray-500 text-center">Tidak ada klaim baru</div>
                @endforelse

                {{-- Link Lihat Semua Klaim --}}
                {{-- Link untuk melihat semua klaim di halaman klaim --}}
                <a class="dropdown-item text-center small text-gray-500" href="{{ route('claims.index') }}">
                    Lihat Semua Klaim
                </a>
            </div>
        </li>

        {{-- Garis Pemisah Vertikal --}}
        {{-- Garis pemisah antara notifikasi dan info pengguna --}}
        <div class="topbar-divider d-none d-sm-block"></div>

        {{-- Dropdown Profil Pengguna --}}
        {{-- Menu untuk informasi pengguna dan menu pengguna --}}
        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown"
                aria-haspopup="true" aria-expanded="false">
                {{-- Tampilan nama dan peran pengguna --}}
                <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                    {{ auth()->user()->nama }}
                    <br>
                    <small>{{ auth()->user()->role }}</small>
                </span>
                {{-- Foto profil pengguna --}}
                <img class="img-profile rounded-circle"
                    src="{{ auth()->user()->foto ? asset('storage/' . auth()->user()->foto) : asset('storage/img-users/profile.png') }}">
            </a>

            {{-- Menu Dropdown Pengguna --}}
            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                {{-- Link profil --}}
                <a class="dropdown-item" href="{{ route('profile.show') }}">
                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                    Profile
                </a>
                {{-- Link pengaturan (placeholder) --}}
                <a class="dropdown-item" href="#">
                    <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
                    Settings
                </a>
                {{-- Link log aktivitas (placeholder) --}}
                <a class="dropdown-item" href="#">
                    <i class="fas fa-list fa-sm fa-fw mr-2 text-gray-400"></i>
                    Activity Log
                </a>
                {{-- Garis pemisah --}}
                <div class="dropdown-divider"></div>
                {{-- Link logout --}}
                {{-- Logout menggunakan form POST untuk keamanan --}}
                <a class="dropdown-item" href=""
                    onclick="event.preventDefault(); document.getElementById('keluar-app').submit();">
                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                    Logout
                </a>
            </div>
        </li>

    </ul>

</nav>
