<?php

namespace App\Http;

use App\Http\Middleware\RoleHandle;
use Illuminate\Foundation\Http\Kernel as HttpKernel;

/**
 * ==========================================
 * HTTP KERNEL - PENGATURAN MIDDLEWARE
 * ==========================================
 * 
 * File ini adalah pusat pengaturan middleware untuk aplikasi Laravel
 * Middleware adalah layer yang memproses request sebelum sampai ke controller
 * Kernel ini mengatur 3 jenis middleware: global, groups, dan aliases
 * 
 * Middleware berfungsi untuk:
 * - Autentikasi dan autorisasi
 * - Validasi input
 * - CORS handling
 * - Session management
 * - CSRF protection
 * - Dan banyak lagi
 */
class Kernel extends HttpKernel
{
    /**
     * ==========================================
     * GLOBAL MIDDLEWARE - MIDDLEWARE UNTUK SEMUA REQUEST
     * ==========================================
     * 
     * Middleware ini akan dijalankan untuk setiap request ke aplikasi
     * Urutan middleware sangat penting karena diproses secara berurutan
     * Middleware ini tidak perlu didefinisikan di route, otomatis berjalan
     *
     * @var array<int, class-string|string>
     */
    protected $middleware = [
        // \App\Http\Middleware\TrustHosts::class,  // Middleware untuk mempercayai host tertentu
        \App\Http\Middleware\TrustProxies::class,  // Middleware untuk mempercayai proxy server
        \Illuminate\Http\Middleware\HandleCors::class,  // Middleware untuk menangani CORS (Cross-Origin Resource Sharing)
        \App\Http\Middleware\PreventRequestsDuringMaintenance::class,  // Middleware untuk mencegah request saat maintenance mode
        \Illuminate\Foundation\Http\Middleware\ValidatePostSize::class,  // Middleware untuk validasi ukuran POST request
        \App\Http\Middleware\TrimStrings::class,  // Middleware untuk menghapus spasi di awal dan akhir string
        \Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class,  // Middleware untuk mengubah string kosong menjadi null
    ];

    /**
     * ==========================================
     * MIDDLEWARE GROUPS - KELOMPOK MIDDLEWARE
     * ==========================================
     * 
     * Middleware groups adalah kumpulan middleware yang bisa digunakan bersama
     * 'web' group untuk aplikasi web biasa (dengan session, CSRF, dll)
     * 'api' group untuk API (tanpa session, dengan throttling)
     * 
     * Cara penggunaan: Route::middleware('web')->group(function() { ... });
     *
     * @var array<string, array<int, class-string|string>>
     */
    protected $middlewareGroups = [
        'web' => [
            // 
            // MIDDLEWARE UNTUK APLIKASI WEB
            // =============================
            // Kelompok middleware ini digunakan untuk aplikasi web biasa
            // Middleware ini menangani session, cookie, CSRF, dan view
            // 
            \App\Http\Middleware\EncryptCookies::class,  // Middleware untuk mengenkripsi cookie
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,  // Middleware untuk menambahkan cookie ke response
            \Illuminate\Session\Middleware\StartSession::class,  // Middleware untuk memulai session
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,  // Middleware untuk membagikan error dari session ke view
            \App\Http\Middleware\VerifyCsrfToken::class,  // Middleware untuk verifikasi token CSRF
            \Illuminate\Routing\Middleware\SubstituteBindings::class,  // Middleware untuk route model binding
        ],

        'api' => [
            // 
            // MIDDLEWARE UNTUK API
            // ====================
            // Kelompok middleware ini digunakan untuk API
            // Middleware ini tidak menggunakan session dan cookie
            // 
            // \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,  // Middleware untuk Sanctum (dikomentari)
            \Illuminate\Routing\Middleware\ThrottleRequests::class . ':api',  // Middleware untuk membatasi request rate
            \Illuminate\Routing\Middleware\SubstituteBindings::class,  // Middleware untuk route model binding
        ],
    ];

    /**
     * ==========================================
     * MIDDLEWARE ALIASES - NAMA PENDEK MIDDLEWARE
     * ==========================================
     * 
     * Middleware aliases adalah nama pendek untuk middleware
     * Alias ini memudahkan penggunaan middleware di route
     * Contoh: 'auth' adalah alias untuk Authenticate::class
     * 
     * Cara penggunaan: Route::get('/admin', [AdminController::class, 'index'])->middleware('auth');
     *
     * @var array<string, class-string|string>
     */
    protected $middlewareAliases = [
        'auth' => \App\Http\Middleware\Authenticate::class,  // Middleware untuk autentikasi user
        'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,  // Middleware untuk basic authentication
        'auth.session' => \Illuminate\Session\Middleware\AuthenticateSession::class,  // Middleware untuk autentikasi session
        'cache.headers' => \Illuminate\Http\Middleware\SetCacheHeaders::class,  // Middleware untuk mengatur header cache
        'can' => \Illuminate\Auth\Middleware\Authorize::class,  // Middleware untuk autorisasi berdasarkan policy
        'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,  // Middleware untuk redirect jika sudah login
        'password.confirm' => \Illuminate\Auth\Middleware\RequirePassword::class,  // Middleware untuk konfirmasi password
        'signed' => \App\Http\Middleware\ValidateSignature::class,  // Middleware untuk validasi signed URL
        'throttle' => \Illuminate\Http\Middleware\ThrottleRequests::class,  // Middleware untuk membatasi jumlah request
        'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,  // Middleware untuk memastikan email terverifikasi
    ];

    protected $routeMiddleware = [
        'role' => RoleHandle::class,
    ];

    /**
     * ==========================================
     * CATATAN PENTING - ROUTE MIDDLEWARE SUDAH DEPRECATED
     * ==========================================
     * 
     * Property $routeMiddleware sudah deprecated di Laravel 9+
     * Gunakan $middlewareAliases untuk mendefinisikan middleware
     * 
     * Contoh penggunaan yang benar:
     * Route::get('/admin', [AdminController::class, 'index'])->middleware('role:admin');
     * Route::get('/user', [UserController::class, 'index'])->middleware('role:user,admin');
     * 
     * Middleware 'role' sudah didefinisikan di $middlewareAliases di atas
     */
}
