<?php

use App\Http\Controllers\AuthorController;
use App\Http\Controllers\Auth\LoginController;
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
use App\Http\Controllers\PublisherController;
use App\Http\Controllers\RakBukuController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.process');
});

Route::middleware(['auth', 'admin'])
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

        // Pengguna
        Route::resource('members', MemberController::class)
            ->except(['create', 'show', 'edit']);
        Route::resource('petugas', PetugasController::class)
            ->parameters(['petugas' => 'petugas'])
            ->except(['create', 'show', 'edit']);
    });