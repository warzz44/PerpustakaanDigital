@extends('layouts.app')

@section('title', 'Dashboard - Perpustakaan Digital')
@section('header', 'Dashboard')

@section('content')
    @php
        $totalBuku = $totalBuku ?? 0;
        $totalEbook = $totalEbook ?? 0;
        $totalAnggota = $totalAnggota ?? 0;
        $peminjamanAktif = $peminjamanAktif ?? 0;
        $bukuTerlambat = $bukuTerlambat ?? 0;
        $dendaBelumLunas = $dendaBelumLunas ?? 0;
        $pinjamHariIni = $pinjamHariIni ?? 0;
        $kembaliHariIni = $kembaliHariIni ?? 0;
        $totalEksemplarTersedia = $totalEksemplarTersedia ?? 0;
        $peminjamanTerbaru = $peminjamanTerbaru ?? collect();
        $stokMenipis = $stokMenipis ?? collect();

        $chartLabels = $chartLabels ?? ['Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $chartPeminjaman = $chartPeminjaman ?? [34, 48, 41, 56, 62, 53];
        $chartPengembalian = $chartPengembalian ?? [30, 45, 39, 51, 58, 49];

        $peminjamanUrl = \Illuminate\Support\Facades\Route::has('admin.peminjaman.index')
            ? route('admin.peminjaman.index')
            : (\Illuminate\Support\Facades\Route::has('peminjaman.index') ? route('peminjaman.index') : '#');

        $pengembalianUrl = \Illuminate\Support\Facades\Route::has('admin.pengembalian.index')
            ? route('admin.pengembalian.index')
            : (\Illuminate\Support\Facades\Route::has('pengembalian.index') ? route('pengembalian.index') : '#');

        $tambahBukuUrl = \Illuminate\Support\Facades\Route::has('admin.books.index')
            ? route('admin.books.index')
            : (\Illuminate\Support\Facades\Route::has('books.index') ? route('books.index') : '#');

        $eksemplarUrl = \Illuminate\Support\Facades\Route::has('admin.eksemplar-buku.index')
            ? route('admin.eksemplar-buku.index')
            : (\Illuminate\Support\Facades\Route::has('eksemplar-buku.index') ? route('eksemplar-buku.index') : $tambahBukuUrl);

        $categoriesUrl = \Illuminate\Support\Facades\Route::has('admin.categories.index')
            ? route('admin.categories.index')
            : (\Illuminate\Support\Facades\Route::has('categories.index') ? route('categories.index') : '#');

        $authorsUrl = \Illuminate\Support\Facades\Route::has('admin.authors.index')
            ? route('admin.authors.index')
            : (\Illuminate\Support\Facades\Route::has('authors.index') ? route('authors.index') : '#');

        $publishersUrl = \Illuminate\Support\Facades\Route::has('admin.publishers.index')
            ? route('admin.publishers.index')
            : (\Illuminate\Support\Facades\Route::has('publishers.index') ? route('publishers.index') : '#');

        $membersUrl = \Illuminate\Support\Facades\Route::has('admin.members.index')
            ? route('admin.members.index')
            : (\Illuminate\Support\Facades\Route::has('members.index') ? route('members.index') : '#');
    @endphp

    <!-- Notifikasi Sukses -->
    @if (session('success'))
    <div class="rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm font-medium flex items-center justify-between gap-3">
        <span>{{ session('success') }}</span>
        <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-950 font-bold leading-none cursor-pointer">&times;</button>
    </div>
    @endif

    <!-- Notifikasi Error -->
    @if (session('error'))
    <div class="rounded-xl bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-sm font-medium flex items-center justify-between gap-3">
        <span>{{ session('error') }}</span>
        <button type="button" onclick="this.parentElement.remove()" class="text-rose-700 hover:text-rose-950 font-bold leading-none cursor-pointer">&times;</button>
    </div>
    @endif

    <!-- Header Sambutan & Aksi Cepat -->
    <div class="bg-white rounded-xl border border-slate-200/90 p-5 sm:p-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-medium text-slate-500">
                <span class="inline-block w-2 h-2 rounded-full bg-blue-600"></span>
                <span>{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</span>
            </div>
            <h3 class="text-xl sm:text-2xl font-bold text-slate-900 mt-1">
                Selamat datang kembali, {{ auth()->user()->nama ?? auth()->user()->name ?? auth()->user()->email ?? 'Admin' }}
            </h3>
            <p class="text-sm text-slate-500 mt-1">
                Berikut ringkasan aktivitas sirkulasi, ketersediaan koleksi, dan status denda perpustakaan hari ini.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <a href="{{ $peminjamanUrl }}"
               class="inline-flex items-center gap-2 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium px-4 py-2.5 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                <span>Transaksi Pinjam</span>
            </a>
            <a href="{{ $pengembalianUrl }}"
               class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-sm font-medium px-4 py-2.5 transition">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>Pengembalian</span>
            </a>
            <a href="{{ $tambahBukuUrl }}"
               class="inline-flex items-center gap-2 rounded-lg border border-blue-200 bg-blue-50/80 hover:bg-blue-100 text-blue-700 text-sm font-medium px-4 py-2.5 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                </svg>
                <span>Kelola Buku</span>
            </a>
        </div>
    </div>

    <!-- Kartu Statistik Utama -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
        <!-- Total Judul Buku -->
        <div class="bg-white rounded-xl p-4 border border-slate-200/90 hover:border-slate-300 transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-slate-500">Judul Buku</span>
                <span class="w-8 h-8 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                    </svg>
                </span>
            </div>
            <p class="text-2xl font-bold text-slate-900 mt-3">{{ number_format($totalBuku) }}</p>
            <p class="text-[11px] text-slate-400 mt-1">Koleksi cetak</p>
        </div>

        <!-- Koleksi E-Book -->
        <div class="bg-white rounded-xl p-4 border border-slate-200/90 hover:border-slate-300 transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-slate-500">E-Book</span>
                <span class="w-8 h-8 rounded-lg bg-sky-50 text-sky-700 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3" />
                    </svg>
                </span>
            </div>
            <p class="text-2xl font-bold text-slate-900 mt-3">{{ number_format($totalEbook) }}</p>
            <p class="text-[11px] text-slate-400 mt-1">Arsip digital</p>
        </div>

        <!-- Anggota Aktif -->
        <div class="bg-white rounded-xl p-4 border border-slate-200/90 hover:border-slate-300 transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-slate-500">Anggota</span>
                <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                    </svg>
                </span>
            </div>
            <p class="text-2xl font-bold text-slate-900 mt-3">{{ number_format($totalAnggota) }}</p>
            <p class="text-[11px] text-slate-400 mt-1">Anggota aktif</p>
        </div>

        <!-- Peminjaman Aktif -->
        <div class="bg-white rounded-xl p-4 border border-slate-200/90 hover:border-slate-300 transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-slate-500">Dipinjam</span>
                <span class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-700 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21L3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5" />
                    </svg>
                </span>
            </div>
            <p class="text-2xl font-bold text-blue-700 mt-3">{{ number_format($peminjamanAktif) }}</p>
            <p class="text-[11px] text-slate-400 mt-1">Sedang berlangsung</p>
        </div>

        <!-- Terlambat -->
        <div class="bg-white rounded-xl p-4 border border-slate-200/90 hover:border-slate-300 transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-slate-500">Terlambat</span>
                <span class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </span>
            </div>
            <p class="text-2xl font-bold text-amber-600 mt-3">{{ number_format($bukuTerlambat) }}</p>
            <p class="text-[11px] text-slate-400 mt-1">Lewat jatuh tempo</p>
        </div>

        <!-- Tunggakan Denda -->
        <div class="bg-white rounded-xl p-4 border border-slate-200/90 hover:border-slate-300 transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-slate-500">Denda Aktif</span>
                <span class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" />
                    </svg>
                </span>
            </div>
            <p class="text-xl font-bold text-rose-600 mt-3 truncate">
                Rp {{ number_format((float) $dendaBelumLunas, 0, ',', '.') }}
            </p>
            <p class="text-[11px] text-slate-400 mt-1">Belum lunas</p>
        </div>
    </div>

    <!-- Grafik Sirkulasi & Komposisi Koleksi -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Bar Chart Sirkulasi -->
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200/90 p-5">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
                <div>
                    <h4 class="font-bold text-slate-900">Statistik Sirkulasi Buku</h4>
                    <p class="text-xs text-slate-500 mt-0.5">Perbandingan transaksi peminjaman dan pengembalian 6 bulan terakhir</p>
                </div>
                <div class="flex items-center gap-4 text-xs text-slate-600">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-xs bg-blue-700"></span> Peminjaman
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-xs bg-sky-300"></span> Pengembalian
                    </span>
                </div>
            </div>
            <div class="relative h-64">
                <canvas id="sirkulasiChart"></canvas>
            </div>
        </div>

        <!-- Ringkasan Harian & Doughnut Chart -->
        <div class="bg-white rounded-xl border border-slate-200/90 p-5 flex flex-col justify-between">
            <div>
                <h4 class="font-bold text-slate-900">Komposisi Koleksi</h4>
                <p class="text-xs text-slate-500 mt-0.5">Sebaran ketersediaan pustaka saat ini</p>
            </div>

            <div class="relative h-44 my-3 flex items-center justify-center">
                <canvas id="koleksiChart"></canvas>
            </div>

            <div class="grid grid-cols-3 gap-2 pt-3 border-t border-slate-100 text-center">
                <div>
                    <p class="text-[11px] text-slate-500">Pinjam Hari Ini</p>
                    <p class="text-sm font-bold text-slate-900 mt-0.5">{{ number_format($pinjamHariIni) }}</p>
                </div>
                <div class="border-x border-slate-100">
                    <p class="text-[11px] text-slate-500">Kembali Hari Ini</p>
                    <p class="text-sm font-bold text-emerald-600 mt-0.5">{{ number_format($kembaliHariIni) }}</p>
                </div>
                <div>
                    <p class="text-[11px] text-slate-500">Siap Pinjam</p>
                    <p class="text-sm font-bold text-blue-700 mt-0.5">{{ number_format($totalEksemplarTersedia) }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Peminjaman Terbaru & Panel Kanan -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Peminjaman Terbaru -->
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200/90 overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h4 class="font-bold text-slate-900">Peminjaman Terbaru</h4>
                    <p class="text-xs text-slate-500 mt-0.5">Daftar transaksi peminjaman terakhir yang tercatat</p>
                </div>
                <a href="{{ $peminjamanUrl }}"
                   class="text-xs font-semibold text-blue-700 hover:text-blue-800 hover:underline">
                    Lihat semua &rarr;
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50/80 text-[11px] uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Kode</th>
                            <th class="px-5 py-3 font-semibold">Peminjam</th>
                            <th class="px-5 py-3 font-semibold">Judul Buku</th>
                            <th class="px-5 py-3 font-semibold">Jatuh Tempo</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($peminjamanTerbaru as $item)
                            @php
                                $status = strtolower($item->status ?? 'aktif');
                                $namaPeminjam = $item->nama_peminjam ?? '-';
                                $badgeClass = match ($status) {
                                    'terlambat' => 'bg-rose-50 border-rose-200 text-rose-700',
                                    'aktif'     => 'bg-amber-50 border-amber-200 text-amber-700',
                                    default     => 'bg-emerald-50 border-emerald-200 text-emerald-700',
                                };
                                $labelStatus = match ($status) {
                                    'terlambat' => 'Terlambat',
                                    'aktif'     => 'Dipinjam',
                                    default     => 'Selesai',
                                };
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-5 py-3.5 font-mono font-semibold text-slate-900 whitespace-nowrap">
                                    {{ $item->kode_transaksi ?? '-' }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-2.5">
                                        <span class="w-7 h-7 rounded-full bg-slate-100 text-slate-700 text-xs font-semibold flex items-center justify-center shrink-0 uppercase">
                                            {{ mb_substr($namaPeminjam, 0, 1) }}
                                        </span>
                                        <span class="text-slate-700 font-medium truncate max-w-[150px]">{{ $namaPeminjam }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 text-slate-700 max-w-[200px] truncate">
                                    {{ $item->judul_buku ?? '-' }}
                                </td>
                                <td class="px-5 py-3.5 text-slate-500 text-xs whitespace-nowrap">
                                    {{ $item->tgl_jatuh_tempo ?? '-' }}
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <span class="inline-flex items-center rounded-md border text-xs font-semibold px-2.5 py-0.5 {{ $badgeClass }}">
                                        {{ $labelStatus }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-12 text-center text-slate-400 text-sm">
                                    Belum ada transaksi peminjaman yang tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Panel Kanan: Stok Menipis & Pintasan -->
        <div class="space-y-6">
            <!-- Stok Buku Menipis -->
            <div class="bg-white rounded-xl border border-slate-200/90 overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                    <div>
                        <h4 class="font-bold text-slate-900">Stok Eksemplar Menipis</h4>
                        <p class="text-xs text-slate-500 mt-0.5">Tersedia 3 eksemplar atau kurang</p>
                    </div>
                    <a href="{{ $eksemplarUrl }}"
                       class="text-xs font-semibold text-blue-700 hover:underline">
                        Kelola
                    </a>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse ($stokMenipis as $buku)
                        @php
                            $tersedia = (int) ($buku->stok_tersedia ?? $buku->stokl_tersedia ?? $buku->stok ?? 0);
                            $totalStok = max((int) ($buku->total_stok ?? $buku->stok ?? 1), 1);
                            $persen = min(100, round(($tersedia / $totalStok) * 100));
                        @endphp
                        <div class="px-5 py-3.5">
                            <div class="flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-slate-900 truncate">{{ $buku->judul ?? '-' }}</p>
                                    <p class="font-mono text-xs text-slate-400 mt-0.5">ISBN: {{ $buku->isbn ?? '-' }}</p>
                                </div>
                                <span class="shrink-0 inline-flex rounded-md border px-2 py-0.5 text-xs font-semibold {{ $tersedia === 0 ? 'bg-rose-50 border-rose-200 text-rose-700' : 'bg-amber-50 border-amber-200 text-amber-700' }}">
                                    {{ $tersedia }} / {{ $totalStok }}
                                </span>
                            </div>
                            <div class="w-full h-1.5 bg-slate-100 rounded-full mt-2.5 overflow-hidden">
                                <div class="h-full rounded-full {{ $tersedia === 0 ? 'bg-rose-500' : 'bg-amber-500' }}" style="width: {{ $persen }}%"></div>
                            </div>
                        </div>
                    @empty
                        <div class="px-5 py-8 text-center text-sm text-slate-400">
                            Semua stok buku masih mencukupi.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Pintasan Data Master -->
            <div class="bg-white rounded-xl border border-slate-200/90 p-5">
                <h4 class="font-bold text-slate-900 text-sm">Pintasan Katalog &amp; Pengguna</h4>
                <p class="text-xs text-slate-500 mt-0.5">Akses cepat pengelolaan data master</p>
                <div class="grid grid-cols-2 gap-2.5 mt-3.5 text-xs font-medium">
                    <a href="{{ $categoriesUrl }}"
                       class="px-3 py-2.5 rounded-lg border border-slate-200 text-slate-700 hover:border-blue-300 hover:bg-blue-50/50 hover:text-blue-700 transition">
                        Kategori Buku
                    </a>
                    <a href="{{ $authorsUrl }}"
                       class="px-3 py-2.5 rounded-lg border border-slate-200 text-slate-700 hover:border-blue-300 hover:bg-blue-50/50 hover:text-blue-700 transition">
                        Data Penulis
                    </a>
                    <a href="{{ $publishersUrl }}"
                       class="px-3 py-2.5 rounded-lg border border-slate-200 text-slate-700 hover:border-blue-300 hover:bg-blue-50/50 hover:text-blue-700 transition">
                        Data Penerbit
                    </a>
                    <a href="{{ $membersUrl }}"
                       class="px-3 py-2.5 rounded-lg border border-slate-200 text-slate-700 hover:border-blue-300 hover:bg-blue-50/50 hover:text-blue-700 transition">
                        Data Anggota
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        Chart.defaults.font.family = '"Plus Jakarta Sans", sans-serif';
        Chart.defaults.color = '#64748b';

        // 1. Grafik Sirkulasi Bulanan
        const ctxSirkulasi = document.getElementById('sirkulasiChart');
        if (ctxSirkulasi) {
            new Chart(ctxSirkulasi, {
                type: 'bar',
                data: {
                    labels: @json($chartLabels),
                    datasets: [
                        {
                            label: 'Peminjaman',
                            data: @json($chartPeminjaman),
                            backgroundColor: '#1d4ed8',
                            borderRadius: 5,
                            barPercentage: 0.65,
                            categoryPercentage: 0.7
                        },
                        {
                            label: 'Pengembalian',
                            data: @json($chartPengembalian),
                            backgroundColor: '#7dd3fc',
                            borderRadius: 5,
                            barPercentage: 0.65,
                            categoryPercentage: 0.7
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            padding: 10,
                            cornerRadius: 8
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            border: { display: false }
                        },
                        y: {
                            beginAtZero: true,
                            border: { display: false },
                            grid: { color: '#f1f5f9' },
                            ticks: { precision: 0 }
                        }
                    }
                }
            });
        }

        // 2. Grafik Komposisi Koleksi
        const ctxKoleksi = document.getElementById('koleksiChart');
        if (ctxKoleksi) {
            const tersedia = {{ (int) $totalEksemplarTersedia }};
            const dipinjam = {{ (int) $peminjamanAktif }};
            const ebook = {{ (int) $totalEbook }};
            const isEmpty = (tersedia + dipinjam + ebook) === 0;

            new Chart(ctxKoleksi, {
                type: 'doughnut',
                data: {
                    labels: ['Eksemplar Tersedia', 'Sedang Dipinjam', 'Koleksi E-Book'],
                    datasets: [{
                        data: isEmpty ? [1, 0, 0] : [tersedia, dipinjam, ebook],
                        backgroundColor: isEmpty
                            ? ['#e2e8f0', '#e2e8f0', '#e2e8f0']
                            : ['#1d4ed8', '#f59e0b', '#0ea5e9'],
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '70%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                boxWidth: 10,
                                boxHeight: 10,
                                usePointStyle: true,
                                pointStyle: 'circle',
                                padding: 14,
                                font: { size: 11 }
                            }
                        },
                        tooltip: {
                            enabled: !isEmpty,
                            backgroundColor: '#0f172a',
                            padding: 10,
                            cornerRadius: 8
                        }
                    }
                }
            });
        }
    });
</script>
@endpush