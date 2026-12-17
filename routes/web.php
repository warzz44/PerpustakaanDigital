<?php

use App\Http\Controllers\AnggotaPortalController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DendaController;
use App\Http\Controllers\EbookController;
use App\Http\Controllers\EksemplarBukuController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublisherController;
use App\Http\Controllers\RakBukuController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.process');

    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.process');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Profil Pengguna (Admin, Petugas, Anggota)
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// Route Bersama ADMIN & PETUGAS (semua fitur kecuali lihat & tambah/kelola akun petugas)
Route::middleware(['auth', 'role:admin,petugas'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

        // Katalog & Koleksi
        Route::resource('books', BookController::class)->except(['create', 'show', 'edit']);
        Route::resource('ebooks', EbookController::class)->except(['create', 'show', 'edit']);
        Route::resource('eksemplar-buku', EksemplarBukuController::class)
            ->parameters(['eksemplar-buku' => 'eksemplarBuku'])
            ->except(['create', 'show', 'edit']);
        Route::resource('racks', RakBukuController::class)->except(['create', 'show', 'edit']);
        Route::resource('categories', CategoryController::class)->except(['create', 'show', 'edit']);
        Route::resource('authors', AuthorController::class)->except(['create', 'show', 'edit']);
        Route::resource('publishers', PublisherController::class)->except(['create', 'show', 'edit']);

        // Sirkulasi
        Route::patch('peminjaman/{peminjaman}/complete', [PeminjamanController::class, 'complete'])
            ->name('peminjaman.complete');
        Route::resource('peminjaman', PeminjamanController::class);
        Route::resource('pengembalian', PengembalianController::class);
        Route::resource('denda', DendaController::class);

        // Daftar Akun & Manajemen Member (termasuk menyetujui register)
        Route::get('users', [UserController::class, 'index'])->name('users.index');
        Route::patch('members/{member}/approve', [MemberController::class, 'approve'])
            ->name('members.approve');
        Route::resource('members', MemberController::class)
            ->except(['create', 'show', 'edit']);
    });

// Khusus ADMIN: Melihat & menambah/mengelola akun petugas
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('petugas', PetugasController::class)
            ->parameters(['petugas' => 'petugas'])
            ->except(['create', 'show', 'edit']);
    });

// Halaman Khusus ANGGOTA (Member)
Route::middleware(['auth', 'role:anggota'])
    ->prefix('anggota')
    ->name('anggota.')
    ->group(function () {
        Route::get('/dashboard', [AnggotaPortalController::class, 'dashboard'])->name('dashboard');
        Route::get('/katalog', [AnggotaPortalController::class, 'katalog'])->name('katalog');
    });