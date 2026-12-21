@extends('layouts.app')

@section('title', 'Denda - Perpustakaan Digital')
@section('header', 'Data Denda')

@section('content')
@php
    $dendaIndexRoute = \Illuminate\Support\Facades\Route::has('admin.denda.index')
        ? route('admin.denda.index')
        : route('denda.index');

    $dendaStoreRoute = \Illuminate\Support\Facades\Route::has('admin.denda.store')
        ? route('admin.denda.store')
        : route('denda.store');

    $dendaUpdateTemplate = \Illuminate\Support\Facades\Route::has('admin.denda.update')
        ? route('admin.denda.update', ':id')
        : route('denda.update', ':id');

    $dendaDestroyTemplate = \Illuminate\Support\Facades\Route::has('admin.denda.destroy')
        ? route('admin.denda.destroy', ':id')
        : route('denda.destroy', ':id');

    $totalNominalDenda = $denda->sum(fn ($d) => (float) ($d->nominal_total ?? 0));
    $totalDibayarDenda = $denda->sum(fn ($d) => (float) ($d->jumlah_dibayar ?? 0));
    $sisaDenda = max(0, $totalNominalDenda - $totalDibayarDenda);
    $hasFilter = request()->filled('jenis_denda') || request()->filled('status_pembayaran');
@endphp

<!-- Header Halaman & Ringkasan -->
<div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-blue-700 via-blue-800 to-indigo-950 text-white p-5 sm:p-6 shadow-sm">
    <div class="pointer-events-none absolute -right-12 -top-12 w-52 h-52 rounded-full bg-sky-400/15 blur-2xl"></div>
    <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
        <div class="space-y-1.5">
            <div class="inline-flex items-center gap-2 rounded-full bg-white/10 border border-white/15 px-3 py-1 text-[11px] font-semibold text-sky-100">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                <span>Administrasi &amp; Pembayaran</span>
            </div>
            <h3 class="text-xl sm:text-2xl font-extrabold tracking-tight">Manajemen Denda</h3>
            <p class="text-sm text-blue-100/90 max-w-2xl">
                Kelola denda yang mengikuti detail pengembalian buku beserta status pembayarannya.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
            <div class="hidden sm:flex items-center gap-3 rounded-xl bg-white/10 border border-white/15 px-3.5 py-2 text-xs">
                <div>
                    <span class="block text-blue-200/80 text-[10px] uppercase tracking-wider">Total Denda</span>
                    <strong class="text-sm font-extrabold text-white">Rp {{ number_format($totalNominalDenda, 0, ',', '.') }}</strong>
                </div>
                <span class="h-6 w-px bg-white/15"></span>
                <div>
                    <span class="block text-blue-200/80 text-[10px] uppercase tracking-wider">Belum Lunas</span>
                    <strong class="text-sm font-extrabold {{ $sisaDenda > 0 ? 'text-amber-300' : 'text-emerald-300' }}">
                        Rp {{ number_format($sisaDenda, 0, ',', '.') }}
                    </strong>
                </div>
            </div>

            <button type="button" onclick="openCreateModal()"
                    class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-white hover:bg-blue-50 text-blue-900 text-sm font-bold px-4 py-2.5 shadow-sm transition cursor-pointer shrink-0">
                <span>+ Tambah Denda</span>
            </button>
        </div>
    </div>
</div>

<!-- Notifikasi Flash -->
@if (session('success'))
<div class="rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm font-semibold flex items-center justify-between gap-3">
    <div class="flex items-center gap-2.5">
        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span>{{ session('success') }}</span>
    </div>
    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-950 font-bold leading-none cursor-pointer">&times;</button>
</div>
@endif

@if (session('error'))
<div class="rounded-xl bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-sm font-semibold flex items-center justify-between gap-3">
    <div class="flex items-center gap-2.5">
        <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
        </svg>
        <span>{{ session('error') }}</span>
    </div>
    <button type="button" onclick="this.parentElement.remove()" class="text-rose-700 hover:text-rose-950 font-bold leading-none cursor-pointer">&times;</button>
</div>
@endif

@if ($errors->any())
<div class="rounded-xl bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3.5 text-sm">
    <p class="font-bold mb-1">Periksa kembali inputan Anda:</p>
    <ul class="list-disc list-inside space-y-0.5 text-xs">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<!-- Filter Denda -->
<div class="bg-white rounded-2xl border border-slate-200/90 p-4 shadow-sm">
    <form method="GET" action="{{ $dendaIndexRoute }}" class="flex flex-wrap items-center gap-2.5">
        <label for="filter_jenis_denda" class="text-xs font-bold uppercase tracking-wider text-slate-500 shrink-0">Jenis Denda:</label>
        <select id="filter_jenis_denda" name="jenis_denda"
                class="rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 transition w-full sm:w-44">
            <option value="">-- Semua Jenis --</option>
            <option value="terlambat" {{ request('jenis_denda') == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
            <option value="rusak" {{ request('jenis_denda') == 'rusak' ? 'selected' : '' }}>Rusak</option>
            <option value="hilang" {{ request('jenis_denda') == 'hilang' ? 'selected' : '' }}>Hilang</option>
        </select>

        <label for="filter_status_pembayaran" class="text-xs font-bold uppercase tracking-wider text-slate-500 shrink-0 sm:ml-1">Status:</label>
        <select id="filter_status_pembayaran" name="status_pembayaran"
                class="rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 transition w-full sm:w-44">
            <option value="">-- Semua Status --</option>
            <option value="belum lunas" {{ request('status_pembayaran') == 'belum lunas' ? 'selected' : '' }}>Belum Lunas</option>
            <option value="sebagian" {{ request('status_pembayaran') == 'sebagian' ? 'selected' : '' }}>Sebagian</option>
            <option value="lunas" {{ request('status_pembayaran') == 'lunas' ? 'selected' : '' }}>Lunas</option>
        </select>

        <div class="flex items-center gap-2">
            <button type="submit"
                    class="rounded-xl bg-gradient-to-r from-blue-700 to-indigo-900 hover:from-blue-800 hover:to-indigo-950 text-white text-xs font-semibold px-4 py-2.5 shadow-sm transition cursor-pointer">
                Terapkan
            </button>
            @if ($hasFilter)
                <a href="{{ $dendaIndexRoute }}"
                   class="rounded-xl border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-semibold px-3.5 py-2.5 transition">
                    Reset
                </a>
            @endif
        </div>
    </form>
</div>

<!-- Card Tabel DataTables -->
<div class="bg-white rounded-2xl border border-slate-200/90 p-4 sm:p-5 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table id="dendaTable" class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3 font-bold w-14">No</th>
                    <th class="px-4 py-3 font-bold">Pengembalian &amp; Buku</th>
                    <th class="px-4 py-3 font-bold">Jenis Denda</th>
                    <th class="px-4 py-3 font-bold">Nominal &amp; Dibayar</th>
                    <th class="px-4 py-3 font-bold">Status Pembayaran</th>
                    <th class="px-4 py-3 font-bold">Tgl Bayar &amp; Keterangan</th>
                    <th class="px-4 py-3 font-bold w-36 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($denda as $item)
                @php
                    $detail = $item->detailPengembalian;
                    $kembali = $detail?->pengembalian;
                    $pjm = $kembali?->peminjaman;
                    $eksemplar = $detail?->detailPeminjaman?->eksemplar;
                    $judulBuku = $detail?->book?->judul
                        ?? $eksemplar?->buku?->judul
                        ?? $eksemplar?->book?->judul
                        ?? 'Buku';
                    $kodeBarcode = $eksemplar?->kode_barcode;
                    $namaPeminjam = $pjm?->user?->nama;
                    $kodePinjam = $pjm?->kode_transaksi;
                    $kodeKembali = $kembali?->kode_pengembalian;
                    $statusPenyelesaian = $detail?->status_penyelesaian;

                    $jenisBadge = match ($item->jenis_denda) {
                        'hilang'    => 'bg-rose-50 border-rose-200 text-rose-700',
                        'rusak'     => 'bg-amber-50 border-amber-200 text-amber-700',
                        default     => 'bg-blue-50 border-blue-200 text-blue-700',
                    };

                    $statusBadge = match ($item->status_pembayaran) {
                        'lunas'     => 'bg-emerald-50 border-emerald-200 text-emerald-700',
                        'sebagian'  => 'bg-amber-50 border-amber-200 text-amber-700',
                        default     => 'bg-rose-50 border-rose-200 text-rose-700',
                    };

                    $tglBayarFormatted = $item->tgl_pembayaran
                        ? \Carbon\Carbon::parse($item->tgl_pembayaran)->format('d M Y H:i')
                        : '-';

                    $editPayload = [
                        'id' => $item->id,
                        'detail_pengembalian_id' => $item->detail_pengembalian_id,
                        'jenis_denda' => $item->jenis_denda,
                        'nominal_total' => (int) $item->nominal_total,
                        'jumlah_dibayar' => number_format((float) $item->jumlah_dibayar, 2, '.', ''),
                        'status_pembayaran' => $item->status_pembayaran,
                        'tgl_pembayaran' => $item->tgl_pembayaran
                            ? \Carbon\Carbon::parse($item->tgl_pembayaran)->format('Y-m-d\TH:i')
                            : '',
                        'keterangan' => $item->keterangan ?? '',
                    ];
                @endphp
                <tr class="hover:bg-blue-50/35 transition align-middle">
                    <td class="px-4 py-3.5 text-slate-400 font-semibold">
                        {{ $loop->iteration }}
                    </td>
                    <td class="px-4 py-3.5">
                        <div class="font-bold text-slate-900 leading-snug">
                            {{ $judulBuku }}
                        </div>
                        <div class="text-[11px] text-slate-500 mt-0.5 font-mono">
                            Detail #{{ $item->detail_pengembalian_id }}
                            @if ($kodeBarcode) &bull; {{ $kodeBarcode }} @endif
                            @if ($kodeKembali) &bull; Kembali: {{ $kodeKembali }} @endif
                            @if ($kodePinjam) &bull; Pinjam: {{ $kodePinjam }} @endif
                        </div>
                        @if ($namaPeminjam || $statusPenyelesaian)
                            <div class="text-xs text-slate-600 mt-0.5">
                                @if ($namaPeminjam)
                                    Anggota: <span class="font-semibold">{{ $namaPeminjam }}</span>
                                @endif
                                @if ($namaPeminjam && $statusPenyelesaian) &bull; @endif
                                @if ($statusPenyelesaian)
                                    Penyelesaian: <span class="font-semibold">{{ ucwords($statusPenyelesaian) }}</span>
                                @endif
                            </div>
                        @endif
                    </td>
                    <td class="px-4 py-3.5 whitespace-nowrap">
                        <span class="inline-flex items-center rounded-full border text-[11px] font-bold px-2.5 py-0.5 {{ $jenisBadge }}">
                            {{ ucfirst($item->jenis_denda) }}
                        </span>
                    </td>
                    <td class="px-4 py-3.5 whitespace-nowrap text-xs">
                        <div class="font-bold text-slate-900">
                            Total: Rp {{ number_format((int) $item->nominal_total, 0, ',', '.') }}
                        </div>
                        <div class="text-emerald-700 font-semibold mt-0.5">
                            Dibayar: Rp {{ number_format((float) $item->jumlah_dibayar, 2, ',', '.') }}
                        </div>
                    </td>
                    <td class="px-4 py-3.5 whitespace-nowrap">
                        <span class="inline-flex items-center rounded-full border text-[11px] font-bold px-2.5 py-0.5 {{ $statusBadge }}">
                            {{ ucwords($item->status_pembayaran) }}
                        </span>
                    </td>
                    <td class="px-4 py-3.5 text-xs">
                        <div class="text-slate-800 font-semibold whitespace-nowrap">
                            Bayar: {{ $tglBayarFormatted }}
                        </div>
                        @if ($item->keterangan)
                            <div class="text-slate-500 mt-0.5">{{ $item->keterangan }}</div>
                        @endif
                    </td>
                    <td class="px-4 py-3.5 text-right space-x-1.5 whitespace-nowrap">
                        <button type="button"
                                onclick='openEditModal(@json($editPayload))'
                                class="inline-flex items-center rounded-xl border border-slate-200 bg-white hover:bg-amber-50 hover:text-amber-700 hover:border-amber-200 text-slate-700 text-xs font-semibold px-3 py-1.5 transition cursor-pointer">
                            Edit
                        </button>

                        <form action="{{ str_replace(':id', $item->id, $dendaDestroyTemplate) }}" method="POST"
                              class="inline form-delete" data-name="Denda #{{ $item->id }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="inline-flex items-center rounded-xl border border-slate-200 bg-white hover:bg-rose-50 hover:text-rose-700 hover:border-rose-200 text-slate-700 text-xs font-semibold px-3 py-1.5 transition cursor-pointer">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('modals')
<!-- Modal Tambah Denda -->
<div id="createModal"
     class="fixed inset-0 z-50 hidden items-center justify-center p-4 overflow-y-auto bg-slate-950/60 backdrop-blur-[2px]">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-lg overflow-hidden my-auto">
        <div class="px-5 py-3.5 bg-gradient-to-r from-blue-700 to-indigo-900 text-white flex items-center justify-between">
            <h4 class="font-bold text-sm">Tambah Denda</h4>
            <button type="button" onclick="closeCreateModal()" class="text-blue-100 hover:text-white text-xl leading-none cursor-pointer">&times;</button>
        </div>
        <form action="{{ $dendaStoreRoute }}" method="POST" class="px-5 py-4 space-y-3.5">
            @csrf

            <div>
                <label for="create_detail_pengembalian_id" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Detail Pengembalian
                </label>
                <select id="create_detail_pengembalian_id" name="detail_pengembalian_id" required
                        class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                    <option value="">-- Pilih Detail Pengembalian --</option>
                    @foreach ($detailPengembalianList as $dp)
                        @php
                            $eksemplar = $dp->detailPeminjaman?->eksemplar;
                            $judulBuku = $dp->book?->judul
                                ?? $eksemplar?->buku?->judul
                                ?? $eksemplar?->book?->judul
                                ?? 'Buku';
                            $kodeKembali = $dp->pengembalian?->kode_pengembalian ?? ('Kembali #' . ($dp->pengembalian_id ?? '-'));
                            $statusPenyelesaian = $dp->status_penyelesaian ?? 'dikembalikan baik';
                            $jenisOtomatis = match ($statusPenyelesaian) {
                                'dinyatakan hilang'  => 'hilang',
                                'dikembalikan rusak' => 'rusak',
                                default              => 'terlambat',
                            };
                        @endphp
                        <option value="{{ $dp->id }}"
                                data-kondisi="{{ $statusPenyelesaian }}"
                                data-jenis="{{ $jenisOtomatis }}"
                                data-kode="{{ $kodeKembali }}"
                                data-buku="{{ $judulBuku }}"
                                {{ old('detail_pengembalian_id') == $dp->id ? 'selected' : '' }}>
                            #{{ $dp->id }} &bull; {{ $kodeKembali }} — {{ $judulBuku }} ({{ ucwords($statusPenyelesaian) }})
                        </option>
                    @endforeach
                </select>
                <p id="create_pengembalian_info" class="hidden text-[11px] text-slate-500 mt-1.5"></p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="create_jenis_denda" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Jenis Denda
                    </label>
                    <select id="create_jenis_denda" name="jenis_denda" required
                            class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                        <option value="terlambat" {{ old('jenis_denda') == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                        <option value="rusak" {{ old('jenis_denda') == 'rusak' ? 'selected' : '' }}>Rusak</option>
                        <option value="hilang" {{ old('jenis_denda') == 'hilang' ? 'selected' : '' }}>Hilang</option>
                    </select>
                </div>

                <div>
                    <label for="create_status_pembayaran" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Status Pembayaran
                    </label>
                    <select id="create_status_pembayaran" name="status_pembayaran" required
                            class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                        <option value="belum lunas" {{ old('status_pembayaran', 'belum lunas') == 'belum lunas' ? 'selected' : '' }}>Belum Lunas</option>
                        <option value="sebagian" {{ old('status_pembayaran') == 'sebagian' ? 'selected' : '' }}>Sebagian</option>
                        <option value="lunas" {{ old('status_pembayaran') == 'lunas' ? 'selected' : '' }}>Lunas</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="create_nominal_total" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Nominal Total (Rp)
                    </label>
                    <input type="number" id="create_nominal_total" name="nominal_total"
                           value="{{ old('nominal_total', 0) }}" min="0" step="1" required
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>

                <div>
                    <label for="create_jumlah_dibayar" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Jumlah Dibayar (Rp)
                    </label>
                    <input type="number" id="create_jumlah_dibayar" name="jumlah_dibayar"
                           value="{{ old('jumlah_dibayar', '0.00') }}" min="0" max="99999999.99" step="0.01"
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
            </div>

            <div>
                <label for="create_tgl_pembayaran" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Tanggal Pembayaran (Opsional)
                </label>
                <input type="datetime-local" id="create_tgl_pembayaran" name="tgl_pembayaran"
                       value="{{ old('tgl_pembayaran') }}"
                       class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
            </div>

            <div>
                <label for="create_keterangan" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Keterangan
                </label>
                <textarea id="create_keterangan" name="keterangan" rows="2"
                          class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">{{ old('keterangan') }}</textarea>
            </div>

            <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                <button type="button" onclick="closeCreateModal()"
                        class="rounded-xl border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-semibold px-4 py-2 transition cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        class="rounded-xl bg-gradient-to-r from-blue-700 to-indigo-900 hover:from-blue-800 hover:to-indigo-950 text-white text-xs font-semibold px-4 py-2 shadow-sm transition cursor-pointer">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Denda -->
<div id="editModal"
     class="fixed inset-0 z-50 hidden items-center justify-center p-4 overflow-y-auto bg-slate-950/60 backdrop-blur-[2px]">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-lg overflow-hidden my-auto">
        <div class="px-5 py-3.5 bg-gradient-to-r from-blue-700 to-indigo-900 text-white flex items-center justify-between">
            <h4 class="font-bold text-sm">Edit Denda</h4>
            <button type="button" onclick="closeEditModal()" class="text-blue-100 hover:text-white text-xl leading-none cursor-pointer">&times;</button>
        </div>
        <form id="editForm" method="POST" class="px-5 py-4 space-y-3.5">
            @csrf
            @method('PUT')

            <div>
                <label for="edit_detail_pengembalian_id" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Detail Pengembalian
                </label>
                <select id="edit_detail_pengembalian_id" name="detail_pengembalian_id" required
                        class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                    @foreach ($detailPengembalianList as $dp)
                        @php
                            $eksemplar = $dp->detailPeminjaman?->eksemplar;
                            $judulBuku = $dp->book?->judul
                                ?? $eksemplar?->buku?->judul
                                ?? $eksemplar?->book?->judul
                                ?? 'Buku';
                            $kodeKembali = $dp->pengembalian?->kode_pengembalian ?? ('Kembali #' . ($dp->pengembalian_id ?? '-'));
                            $statusPenyelesaian = $dp->status_penyelesaian ?? 'dikembalikan baik';
                        @endphp
                        <option value="{{ $dp->id }}">
                            #{{ $dp->id }} &bull; {{ $kodeKembali }} — {{ $judulBuku }} ({{ ucwords($statusPenyelesaian) }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="edit_jenis_denda" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Jenis Denda
                    </label>
                    <select id="edit_jenis_denda" name="jenis_denda" required
                            class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                        <option value="terlambat">Terlambat</option>
                        <option value="rusak">Rusak</option>
                        <option value="hilang">Hilang</option>
                    </select>
                </div>

                <div>
                    <label for="edit_status_pembayaran" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Status Pembayaran
                    </label>
                    <select id="edit_status_pembayaran" name="status_pembayaran" required
                            class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                        <option value="belum lunas">Belum Lunas</option>
                        <option value="sebagian">Sebagian</option>
                        <option value="lunas">Lunas</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="edit_nominal_total" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Nominal Total (Rp)
                    </label>
                    <input type="number" id="edit_nominal_total" name="nominal_total"
                           min="0" step="1" required
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>

                <div>
                    <label for="edit_jumlah_dibayar" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Jumlah Dibayar (Rp)
                    </label>
                    <input type="number" id="edit_jumlah_dibayar" name="jumlah_dibayar"
                           min="0" max="99999999.99" step="0.01" required
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
            </div>

            <div>
                <label for="edit_tgl_pembayaran" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Tanggal Pembayaran
                </label>
                <input type="datetime-local" id="edit_tgl_pembayaran" name="tgl_pembayaran"
                       class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
            </div>

            <div>
                <label for="edit_keterangan" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Keterangan
                </label>
                <textarea id="edit_keterangan" name="keterangan" rows="2"
                          class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600"></textarea>
            </div>

            <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                <button type="button" onclick="closeEditModal()"
                        class="rounded-xl border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-semibold px-4 py-2 transition cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        class="rounded-xl bg-gradient-to-r from-blue-700 to-indigo-900 hover:from-blue-800 hover:to-indigo-950 text-white text-xs font-semibold px-4 py-2 shadow-sm transition cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endpush

@push('scripts')
<script>
    $(document).ready(function () {
        $('#dendaTable').DataTable({
            responsive: true,
            pageLength: 10,
            columnDefs: [
                { orderable: false, targets: [0, 6] }
            ],
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ denda",
                infoEmpty: "Menampilkan 0 denda",
                infoFiltered: "(disaring dari _MAX_ total denda)",
                zeroRecords: "Data denda tidak ditemukan",
                emptyTable: "Belum ada data denda",
                paginate: {
                    first: "Awal",
                    last: "Akhir",
                    next: "Berikutnya",
                    previous: "Sebelumnya"
                }
            }
        });

        function escapeHtml(text) {
            return String(text)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        $(document).on('submit', '.form-delete', function (e) {
            e.preventDefault();
            const form = this;
            const nama = escapeHtml($(this).data('name') || 'data denda ini');

            Swal.fire({
                title: 'Hapus Denda?',
                html: `<strong>${nama}</strong> akan dihapus.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

    const createModal = document.getElementById('createModal');
    const editModal = document.getElementById('editModal');
    const editForm = document.getElementById('editForm');
    const updateUrlTemplate = "{{ $dendaUpdateTemplate }}";

    function formatDateTimeLocal(val) {
        if (!val) return '';
        const clean = String(val).replace(' ', 'T');
        return clean.slice(0, 16);
    }

    function syncDendaFromPengembalian() {
        const select = document.getElementById('create_detail_pengembalian_id');
        const jenisSelect = document.getElementById('create_jenis_denda');
        const keteranganInput = document.getElementById('create_keterangan');
        const infoEl = document.getElementById('create_pengembalian_info');

        if (!select) return;
        const option = select.options[select.selectedIndex];

        if (!select.value || !option) {
            if (infoEl) {
                infoEl.textContent = '';
                infoEl.classList.add('hidden');
            }
            return;
        }

        const kondisi = option.dataset.kondisi || 'dikembalikan baik';
        const jenis = option.dataset.jenis || 'terlambat';
        const kode = option.dataset.kode || '';
        const buku = option.dataset.buku || '';

        if (jenisSelect) {
            jenisSelect.value = jenis;
        }

        if (keteranganInput && !keteranganInput.value.trim()) {
            keteranganInput.value = `Pengembalian ${kode}: ${kondisi}`;
        }

        if (infoEl) {
            infoEl.textContent = `Buku: ${buku} • Penyelesaian: ${kondisi}`;
            infoEl.classList.remove('hidden');
        }
    }

    document.getElementById('create_detail_pengembalian_id')?.addEventListener('change', function () {
        document.getElementById('create_keterangan').value = '';
        syncDendaFromPengembalian();
    });

    function openCreateModal() {
        createModal.classList.remove('hidden');
        createModal.classList.add('flex');
        syncDendaFromPengembalian();
        document.getElementById('create_detail_pengembalian_id')?.focus();
    }

    function closeCreateModal() {
        createModal.classList.add('hidden');
        createModal.classList.remove('flex');
    }

    function openEditModal(item) {
        editForm.action = updateUrlTemplate.replace(':id', item.id);
        document.getElementById('edit_detail_pengembalian_id').value = item.detail_pengembalian_id ?? '';
        document.getElementById('edit_jenis_denda').value = item.jenis_denda ?? 'terlambat';
        document.getElementById('edit_nominal_total').value = item.nominal_total ?? 0;
        document.getElementById('edit_jumlah_dibayar').value = item.jumlah_dibayar ?? '0.00';
        document.getElementById('edit_status_pembayaran').value = item.status_pembayaran ?? 'belum lunas';
        document.getElementById('edit_tgl_pembayaran').value = formatDateTimeLocal(item.tgl_pembayaran);
        document.getElementById('edit_keterangan').value = item.keterangan ?? '';

        editModal.classList.remove('hidden');
        editModal.classList.add('flex');
        document.getElementById('edit_jenis_denda')?.focus();
    }

    function closeEditModal() {
        editModal.classList.add('hidden');
        editModal.classList.remove('flex');
    }

    createModal?.addEventListener('click', (e) => {
        if (e.target === createModal) closeCreateModal();
    });

    editModal?.addEventListener('click', (e) => {
        if (e.target === editModal) closeEditModal();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeCreateModal();
            closeEditModal();
        }
    });

    @if ($errors->any())
        document.addEventListener('DOMContentLoaded', () => openCreateModal());
    @endif
</script>
@endpush