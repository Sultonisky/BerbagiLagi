<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * ==========================================
 * MIDDLEWARE ROLE HANDLE - PENGATURAN AKSES
 * ==========================================
 * 
 * Middleware ini berfungsi untuk mengatur akses user berdasarkan role
 * Middleware akan mengecek apakah user sudah login dan memiliki role yang sesuai
 * Jika tidak, user akan diredirect ke halaman login atau mendapat error 403
 * 
 * Cara penggunaan di route:
 * Route::get('/admin', [AdminController::class, 'index'])->middleware('role:admin');
 * Route::get('/user', [UserController::class, 'index'])->middleware('role:user,admin');
 * 
 * Middleware ini harus didaftarkan di Kernel.php agar bisa digunakan
 */
class RoleHandle
{
    /**
     * Handle an incoming request.
     * 
     * Method ini akan dipanggil setiap kali ada request yang menggunakan middleware ini
     * Method ini akan mengecek autentikasi dan role user sebelum melanjutkan request
     *
     * @param  \Illuminate\Http\Request  $request  - Request yang masuk dari user
     * @param  \Closure  $next  - Closure untuk melanjutkan ke middleware/controller berikutnya
     * @param  string[]  $roles  - Array berisi role-role yang diizinkan mengakses halaman ini
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // 
        // CEK APAKAH USER SUDAH LOGIN
        // ============================
        // Auth::check() akan mengecek apakah ada user yang sedang login
        // Jika tidak ada user yang login, redirect ke halaman login
        // with('error', 'Please log in first.') akan menampilkan pesan error di halaman login
        // 
        if (!Auth::check()) {
            // 
            // Redirect ke halaman login dengan pesan error
            // route('login') akan mengarahkan ke halaman login
            // with() akan menyimpan pesan error di session untuk ditampilkan di view
            // 
            return redirect()->route('login')->with('error', 'Please log in first.');
        }

        // 
        // CEK APAKAH ROLE USER SESUAI
        // ============================
        // Auth::user()->role akan mengambil role dari user yang sedang login
        // in_array() akan mengecek apakah role user ada dalam array $roles
        // $roles adalah parameter yang dikirim dari route (contoh: 'admin', 'user')
        // Jika role user tidak ada dalam array $roles, tampilkan error 403
        // 
        if (!in_array(Auth::user()->role, $roles)) {
            // 
            // Tampilkan error 403 (Unauthorized)
            // abort(403, 'Unauthorized access.') akan menampilkan halaman error 403
            // Error 403 berarti user tidak memiliki izin untuk mengakses halaman ini
            // 
            abort(403, 'Unauthorized access.');
        }

        // 
        // LANJUTKAN KE MIDDLEWARE/CONTROLLER BERIKUTNYA
        // ==============================================
        // $next($request) akan melanjutkan request ke middleware atau controller berikutnya
        // Jika semua pengecekan berhasil (user login dan role sesuai), request akan dilanjutkan
        // 
        return $next($request);
    }
}
