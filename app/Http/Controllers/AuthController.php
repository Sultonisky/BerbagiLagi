<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

/**
 * Controller untuk mengelola autentikasi (login, register, logout)
 * Berisi fitur: register, login, logout user
 */
class AuthController extends Controller
{
    /**
     * Tampilkan form register
     * Buat method untuk form register
     */
    public function register()
    {
        return view('auth.register'); // Buat view untuk tampilkan halaman register
    }

    /**
     * Simpan data user baru dari form register
     * Buat method untuk submit form register yang diisi user
     */
    public function registerSave(Request $request)
    {
        // Buat validasi input dari form register
        Validator::make($request->all(), [
            'nama' => 'required',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ])->validate();

        // Buat user baru dan masukkan ke database
        User::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password), // Hash password untuk keamanan
        ]);

        // Redirect ke halaman login setelah register berhasil
        return redirect()->route('login');
    }

    /**
     * Tampilkan form login
     * Buat method untuk halaman login
     */
    public function login()
    {
        return view('auth.login'); // Buat view untuk tampilkan halaman login
    }

    /**
     * Proses login user
     * Buat method untuk submit form login yang diisi oleh user
     */
    public function loginAction(Request $request)
    {
        // Buat validasi input dari form login
        Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required'
        ])->validate();

        // Coba login dengan email dan password
        if (!Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => trans('auth.failed')
            ]);
        }

        // Regenerate session untuk keamanan
        $request->session()->regenerate();

        $user = Auth::user();

        // Redirect sesuai role (jika admin ke dashboard dan jika penerima ke beranda/frontend)
        if ($user->role === 'admin') {
            return redirect()->route('dashboard');
        } else {
            return redirect()->route('beranda');
        }
    }

    /**
     * Proses logout user
     * Buat method untuk logout
     */
    public function logout(Request $request)
    {
        // Logout user dari sistem
        Auth::guard('web')->logout();

        // Invalidate session untuk keamanan
        $request->session()->invalidate();

        // Redirect ke halaman utama
        return redirect('/');
    }
}
