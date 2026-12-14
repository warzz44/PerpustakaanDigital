@extends('layouts.app')

@section('title', 'Dashboard Anggota - Perpustakaan Digital')
@section('header', 'Dashboard Anggota')

@section('content')
<div class="bg-white rounded-xl border border-slate-200/90 p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h3 class="text-lg font-bold text-slate-900">Halo, {{ $user->nama }}</h3>
        <p class="text-sm text-slate-500 mt-0.5">
            No. Kartu Member: <span class="font-mono font-semibold text-slate-800">{{ $member?->no_kartu_member ?? '-' }}</span>
            &bull; Status Akun: <span class="font-semibold text-emerald-700 capitalize">{{ $user->status }}</span>
        </p>
    </div>
    @if (\Illuminate\Support\Facades\Route::has('anggota.katalog'))
        <a href="{{ route('anggota.katalog') }}"
           class="inline-flex items-center rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium px-4 py-2.5 transition shrink-0">
            Jelajahi Katalog Buku
        </a>
    @endif
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-white rounded-xl border border-slate-200/90 p-4">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Sedang Dipinjam</p>
        <p class="text-2xl font-bold text-blue-700 mt-1">
            {{ $jumlahBukuDipinjam }} <span class="text-xs font-normal text-slate-500">/ {{ $limitPinjam }} buku</span>
        </p>
    </div>
    <div class="bg-white rounded-xl border border-slate-200/90 p-4">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Sisa Kuota Pinjam</p>
        <p class="text-2xl font-bold text-emerald-700 mt-1">
            {{ $sisaKuotaPinjam }} <span class="text-xs font-normal text-slate-500">buku</span>
        </p>
    </div>
    <div class="bg-white rounded-xl border border-slate-200/90 p-4">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Transaksi</p>
        <p class="text-2xl font-bold text-slate-900 mt-1">{{ $riwayatPeminjaman->count() }}</p>
    </div>
    <div class="bg-white rounded-xl border border-slate-200/90 p-4">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Sisa Tagihan Denda</p>
        <p class="text-2xl font-bold text-rose-700 mt-1">
            Rp {{ number_format((float) $sisaTagihanDenda, 0, ',', '.') }}
        </p>
    </div>
</div>

<!-- Riwayat Peminjaman Saya -->
<div class="bg-white rounded-xl border border-slate-200/90 p-5">
    <h4 class="text-base font-bold text-slate-900 mb-3">Riwayat Peminjaman Saya</h4>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-2.5 font-semibold">Kode</th>
                    <th class="px-4 py-2.5 font-semibold">Judul Buku</th>
                    <th class="px-4 py-2.5 font-semibold">Tgl Pinjam</th>
                    <th class="px-4 py-2.5 font-semibold">Jatuh Tempo</th>
                    <th class="px-4 py-2.5 font-semibold">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($riwayatPeminjaman as $item)
                    @php
                        $judulList = $item->detailPeminjaman
                            ?->map(fn ($d) => $d->eksemplar?->buku?->judul)
                            ->filter()
                            ->unique()
                            ->implode(', ') ?? '';
                    @endphp
                    <tr>
                        <td class="px-4 py-3 font-mono text-xs font-semibold text-slate-900">
                            {{ $item->kode_transaksi ?? ('#' . $item->id) }}
                        </td>
                        <td class="px-4 py-3 text-slate-800">{{ $judulList !== '' ? $judulList : '-' }}</td>
                        <td class="px-4 py-3 text-xs text-slate-600">{{ $item->tgl_peminjaman ?? '-' }}</td>
                        <td class="px-4 py-3 text-xs text-slate-600">{{ $item->tgl_jatuh_tempo ?? '-' }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center rounded-md border text-xs font-semibold px-2.5 py-0.5 capitalize {{ $item->status === 'aktif' ? 'bg-blue-50 border-blue-200 text-blue-700' : 'bg-emerald-50 border-emerald-200 text-emerald-700' }}">
                                {{ $item->status ?? '-' }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-xs text-slate-500">
                            Anda belum memiliki riwayat peminjaman buku.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection