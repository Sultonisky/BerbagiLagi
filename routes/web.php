<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PenerimaController;

Route::get('/', function () {
    return redirect()->route('login');
});

// ROUTE AUTENTIKASI (Tanpa login)
Route::get('backend/login', [AuthController::class, 'login'])->name('login'); // menampilkan halaman login
Route::post('backend/login', [AuthController::class, 'loginAction'])->name('loginAction'); // proses login
Route::post('backend/logout', [AuthController::class, 'logout'])->name('logout'); // proses logout

Route::get('backend/register', [AuthController::class, 'register'])->name('register'); // menampilkan halaman register 
Route::post('backend/register', [AuthController::class, 'registerSave'])->name('registerSave'); // proses register


// ROUTES HANYA BISA DIAKSES OLEH ADMIN DAN ADMIN WAJIB LOGIN DAHULU
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('users', UserController::class); // menampilkan halaman users
    Route::resource('categories', CategoryController::class); // menampilkan halaman kategori
    
    // Route untuk penerima menggunakan PenerimaController (sudah dipisah)
    Route::get('admin/penerima', [PenerimaController::class, 'penerima'])->name('penerima.index'); // menampilkan halaman penerima
    Route::get('admin/penerima/{user}', [PenerimaController::class, 'showPenerima'])->name('penerima.show'); // menampilkan detail penerima

    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard'); // menampilkan halaman dashboard

    Route::resource('items', ItemController::class); // menampilkan halaman items
    Route::resource('claims', ClaimController::class); // menampilkan halaman claims
    Route::resource('messages', MessageController::class); // menampilkan halaman messages

    // Route untuk profile admin menggunakan ProfileController (sudah dipisah)
    Route::get('/profile/show', [ProfileController::class, 'profile'])->name('profile.show'); // menampilkan halaman profile admin
    Route::get('/profile/edit', [ProfileController::class, 'editProfile'])->name('profile.edit'); // menampilkan halaman edit profile admin
    Route::post('/profile/update', [ProfileController::class, 'updateProfile'])->name('profile.update'); // proses update profile admin
});



// ROUTE KHUSUS UNTUK PENERIMA
Route::middleware(['auth', 'role:penerima'])->group(function () {
    Route::get('/beranda', [BerandaController::class, 'beranda'])->name('beranda'); // menampilkan halaman beranda
    Route::post('/items/claims', [BerandaController::class, 'claimItems'])->name('itemsClaim'); // menampilkan halaman form claim
    Route::get('/penerima/items', [BerandaController::class, 'items'])->name('penerima.items'); // menampilkan halaman items
    Route::get('/claim-form/{item}', [BerandaController::class, 'formClaim'])->name('claims.form'); // menampilkan halaman form claim 
    Route::get('/about', [BerandaController::class, 'about'])->name('about'); // menampilkan halaman about
    Route::get('/contact', [BerandaController::class, 'contact'])->name('contact'); // menampilkan halaman contact
    Route::get('/history', [BerandaController::class, 'history'])->name('history'); // menampilkan halaman history
    Route::post('/contact/post', [BerandaController::class, 'contactStore'])->name('contactStore'); // menyimpan data dari form contact
});
