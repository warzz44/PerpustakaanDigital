@extends('layouts.app')

@section('title', 'Pengembalian Buku - Perpustakaan Digital')
@section('header', 'Pengembalian Buku')

@section('content')
@php
    $indexRoute = \Illuminate\Support\Facades\Route::has('admin.pengembalian.index')
        ? route('admin.pengembalian.index')
        : route('pengembalian.index');

    $storeRoute = \Illuminate\Support\Facades\Route::has('admin.pengembalian.store')
        ? route('admin.pengembalian.store')
        : route('pengembalian.store');

    $updateTemplate = \Illuminate\Support\Facades\Route::has('admin.pengembalian.update')
        ? route('admin.pengembalian.update', ':id')
        : route('pengembalian.update', ':id');

    $destroyTemplate = \Illuminate\Support\Facades\Route::has('admin.pengembalian.destroy')
        ? route('admin.pengembalian.destroy', ':id')
        : route('pengembalian.destroy', ':id');
@endphp

<!-- Header Halaman & Tombol Tambah -->
<div class="bg-white rounded-xl border border-slate-200/90 p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h3 class="text-lg font-bold text-slate-900">Transaksi Pengembalian Buku</h3>
        <p class="text-sm text-slate-500 mt-0.5">Catat pengembalian peminjaman aktif, kondisi eksemplar, dan perhitungan denda otomatis.</p>
    </div>
    <button type="button"
            onclick="openCreatePengembalianModal()"
            class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium px-4 py-2.5 transition cursor-pointer shrink-0">
        <span>+ Catat Pengembalian</span>
    </button>
</div>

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

<!-- Notifikasi Error Validasi -->
@if ($errors->any())
<div class="rounded-xl bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-sm">
    <p class="font-semibold mb-1">Periksa kembali inputan Anda:</p>
    <ul class="list-disc list-inside space-y-0.5">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<!-- Filter Data -->
<div class="bg-white rounded-xl border border-slate-200/90 p-4">
    <form method="GET" action="{{ $indexRoute }}" class="flex flex-wrap items-center gap-2.5">
        <label for="filter_tanggal" class="text-xs font-semibold text-slate-700 shrink-0">Tgl Kembali:</label>
        <input type="date"
               id="filter_tanggal"
               name="tanggal"
               value="{{ request('tanggal') }}"
               class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 w-full sm:w-44">

        <label for="filter_petugas" class="text-xs font-semibold text-slate-700 shrink-0">Petugas:</label>
        <select id="filter_petugas"
                name="petugas_id"
                class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 w-full sm:w-52">
            <option value="">-- Semua Petugas --</option>
            @foreach ($petugasList as $ptg)
                @php
                    $namaPetugasFilter = $ptg->nama ?? $ptg->nama_lengkap ?? $ptg->name ?? $ptg->email ?? ('Petugas #' . $ptg->id);
                @endphp
                <option value="{{ $ptg->id }}" {{ (string) request('petugas_id') === (string) $ptg->id ? 'selected' : '' }}>
                    {{ $namaPetugasFilter }}
                </option>
            @endforeach
        </select>

        <div class="flex items-center gap-2">
            <button type="submit"
                    class="rounded-lg bg-slate-800 hover:bg-slate-900 text-white text-xs font-medium px-3.5 py-2 transition cursor-pointer">
                Terapkan
            </button>
            @if (request('tanggal') || request('petugas_id'))
                <a href="{{ $indexRoute }}"
                   class="rounded-lg border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-medium px-3.5 py-2 transition">
                    Reset
                </a>
            @endif
        </div>
    </form>
</div>

<!-- Tabel Riwayat Pengembalian -->
<div class="bg-white rounded-xl border border-slate-200/90 p-4 overflow-hidden">
    <div class="overflow-x-auto">
        <table id="tablePengembalian" class="w-full text-sm text-left">
            <thead class="bg-slate-50/80 text-[11px] uppercase tracking-wider text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3 font-semibold w-14">No</th>
                    <th class="px-4 py-3 font-semibold">Kode</th>
                    <th class="px-4 py-3 font-semibold">Peminjam &amp; Buku</th>
                    <th class="px-4 py-3 font-semibold">Waktu Kembali</th>
                    <th class="px-4 py-3 font-semibold">Kondisi &amp; Denda</th>
                    <th class="px-4 py-3 font-semibold">Petugas</th>
                    <th class="px-4 py-3 font-semibold w-36 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($pengembalian as $item)
                @php
                    $detailKembali = $item->detailPengembalian instanceof \Illuminate\Support\Collection
                        ? $item->detailPengembalian->first()
                        : $item->detailPengembalian;

                    $peminjamanModel = $item->peminjaman instanceof \Illuminate\Support\Collection
                        ? $item->peminjaman->first()
                        : $item->peminjaman;

                    $detailPinjam = $detailKembali?->detailPeminjaman
                        ?? ($peminjamanModel?->detailPeminjaman instanceof \Illuminate\Support\Collection
                            ? $peminjamanModel->detailPeminjaman->first()
                            : $peminjamanModel?->detailPeminjaman);

                    $eksemplar = $detailPinjam?->eksemplar;
                    $buku = $detailKembali?->book
                        ?? $eksemplar?->buku
                        ?? $eksemplar?->book
                        ?? $peminjamanModel?->buku
                        ?? $peminjamanModel?->book
                        ?? null;

                    $denda = $detailKembali?->denda instanceof \Illuminate\Support\Collection
                        ? $detailKembali->denda->first()
                        : $detailKembali?->denda;

                    $namaPeminjamRow = $peminjamanModel?->user
                        ? ($peminjamanModel->user->nama ?? $peminjamanModel->user->nama_lengkap ?? $peminjamanModel->user->name ?? '-')
                        : '-';

                    $namaPetugasRow = $item->petugas
                        ? ($item->petugas->nama ?? $item->petugas->nama_lengkap ?? $item->petugas->name ?? $item->petugas->email ?? '-')
                        : '-';

                    $kondisiLabel = $detailKembali?->status_penyelesaian ?? 'dikembalikan baik';
                    $kondisiBadge = match ($kondisiLabel) {
                        'dinyatakan hilang'  => 'bg-rose-50 border-rose-200 text-rose-700',
                        'dikembalikan rusak' => 'bg-amber-50 border-amber-200 text-amber-700',
                        default              => 'bg-sky-50 border-sky-200 text-sky-700',
                    };

                    $editPayload = [
                        'id' => $item->id,
                        'kode_pengembalian' => $item->kode_pengembalian,
                        'peminjaman_id' => $item->peminjaman_id,
                        'petugas_id' => $item->petugas_id,
                        'waktu_pengembalian' => $item->waktu_pengembalian
                            ? \Carbon\Carbon::parse($item->waktu_pengembalian)->format('Y-m-d\TH:i')
                            : now()->format('Y-m-d\TH:i'),
                    ];
                @endphp
                <tr class="hover:bg-slate-50/80 transition align-top">
                    <td class="px-4 py-3.5 text-slate-500">
                        {{ $loop->iteration }}
                    </td>
                    <td class="px-4 py-3.5 whitespace-nowrap">
                        <div class="font-mono font-semibold text-slate-900">{{ $item->kode_pengembalian }}</div>
                        <div class="text-xs text-slate-500 mt-0.5 font-mono">
                            Pinjam: {{ $peminjamanModel?->kode_transaksi ?? '-' }}
                        </div>
                    </td>
                    <td class="px-4 py-3.5">
                        <div class="font-semibold text-slate-900">{{ $namaPeminjamRow }}</div>
                        <div class="text-xs text-slate-600 mt-0.5">
                            {{ $buku?->judul ?? 'Buku tidak diketahui' }}
                            @if ($eksemplar?->kode_barcode)
                                <span class="font-mono text-slate-400">({{ $eksemplar->kode_barcode }})</span>
                            @endif
                        </div>
                        @if ($detailKembali?->catatan_kondisi)
                            <div class="text-[11px] text-slate-500 mt-0.5">
                                Catatan: {{ $detailKembali->catatan_kondisi }}
                            </div>
                        @endif
                    </td>
                    <td class="px-4 py-3.5 text-xs text-slate-700 whitespace-nowrap font-medium">
                        {{ $item->waktu_pengembalian ? \Carbon\Carbon::parse($item->waktu_pengembalian)->format('d M Y H:i') : '-' }}
                    </td>
                    <td class="px-4 py-3.5 whitespace-nowrap">
                        <span class="inline-flex items-center rounded-md border text-xs font-semibold px-2.5 py-0.5 {{ $kondisiBadge }}">
                            {{ ucwords($kondisiLabel) }}
                        </span>
                        @if ($denda)
                            <div class="text-xs text-rose-700 font-semibold mt-1">
                                Denda {{ ucfirst($denda->jenis_denda) }}: Rp {{ number_format((float) $denda->nominal_total, 0, ',', '.') }}
                                <span class="text-slate-500 font-normal">({{ ucwords($denda->status_pembayaran) }})</span>
                            </div>
                        @else
                            <div class="text-xs text-emerald-700 font-medium mt-1">Tidak ada denda</div>
                        @endif
                    </td>
                    <td class="px-4 py-3.5 text-xs font-medium text-slate-700 whitespace-nowrap">
                        {{ $namaPetugasRow }}
                    </td>
                    <td class="px-4 py-3.5 text-right space-x-1.5 whitespace-nowrap">
                        <button type="button"
                                onclick='openEditPengembalian(@json($editPayload))'
                                class="inline-flex items-center rounded-lg border border-slate-200 bg-white hover:bg-amber-50 hover:text-amber-700 hover:border-amber-200 text-slate-700 text-xs font-medium px-3 py-1.5 transition cursor-pointer">
                            Edit
                        </button>

                        <form action="{{ str_replace(':id', $item->id, $destroyTemplate) }}"
                              method="POST"
                              class="inline form-hapus-pengembalian"
                              data-name="{{ $item->kode_pengembalian }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="inline-flex items-center rounded-lg border border-slate-200 bg-white hover:bg-rose-50 hover:text-rose-700 hover:border-rose-200 text-slate-700 text-xs font-medium px-3 py-1.5 transition cursor-pointer">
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
<!-- Modal Tambah Pengembalian -->
<div id="modalTambahPengembalian"
     style="background-color: rgba(15, 23, 42, 0.55);"
     class="fixed inset-0 z-50 hidden items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-xl border border-slate-200 shadow-xl w-full max-w-2xl overflow-hidden my-auto">
        <div class="px-4 py-2.5 border-b border-slate-200 flex items-center justify-between">
            <h4 class="font-bold text-slate-900 text-sm">Catat Pengembalian Buku</h4>
            <button type="button" onclick="closeModal('modalTambahPengembalian')" class="text-slate-400 hover:text-slate-700 text-xl leading-none cursor-pointer">&times;</button>
        </div>

        <form action="{{ $storeRoute }}" method="POST" class="px-4 py-3 space-y-3">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="create_kode_pengembalian" class="block text-xs font-semibold text-slate-700 mb-1">
                        Kode Pengembalian
                    </label>
                    <input type="text"
                           id="create_kode_pengembalian"
                           name="kode_pengembalian"
                           value="{{ old('kode_pengembalian', $nextKodePengembalian ?? '') }}"
                           maxlength="50"
                           required
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm font-mono text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>

                <div>
                    <label for="create_waktu_pengembalian" class="block text-xs font-semibold text-slate-700 mb-1">
                        Waktu Pengembalian
                    </label>
                    <input type="datetime-local"
                           id="create_waktu_pengembalian"
                           name="waktu_pengembalian"
                           value="{{ old('waktu_pengembalian', now()->format('Y-m-d\TH:i')) }}"
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
            </div>

            <div>
                <label for="create_peminjaman_id" class="block text-xs font-semibold text-slate-700 mb-1">
                    Transaksi Peminjaman Aktif
                </label>
                <select id="create_peminjaman_id"
                        name="peminjaman_id"
                        required
                        class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                    <option value="">-- Pilih Peminjaman Aktif --</option>
                    @foreach ($daftarPeminjamanAktif as $pinjam)
                        @php
                            $detailFirst = $pinjam->detailPeminjaman instanceof \Illuminate\Support\Collection
                                ? $pinjam->detailPeminjaman->first()
                                : $pinjam->detailPeminjaman;
                            $eksPinjam = $detailFirst?->eksemplar;
                            $judulBukuPinjam = $eksPinjam?->buku?->judul ?? $eksPinjam?->book?->judul ?? 'Buku';
                            $namaPeminjam = $pinjam->user?->nama ?? $pinjam->user?->nama_lengkap ?? $pinjam->user?->name ?? 'Anggota';
                            $jatuhTempoStr = $pinjam->tgl_jatuh_tempo
                                ? \Carbon\Carbon::parse($pinjam->tgl_jatuh_tempo)->format('d M Y')
                                : '-';
                        @endphp
                        <option value="{{ $pinjam->id }}" {{ (string) old('peminjaman_id') === (string) $pinjam->id ? 'selected' : '' }}>
                            {{ $pinjam->kode_transaksi }} — {{ $namaPeminjam }} ({{ $judulBukuPinjam }}, Tempo: {{ $jatuhTempoStr }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="create_petugas_id" class="block text-xs font-semibold text-slate-700 mb-1">
                        Petugas Penerima
                    </label>
                    <select id="create_petugas_id"
                            name="petugas_id"
                            required
                            class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                        @foreach ($petugasList as $ptg)
                            @php
                                $namaPtgCreate = $ptg->nama ?? $ptg->nama_lengkap ?? $ptg->name ?? $ptg->email ?? ('Petugas #' . $ptg->id);
                            @endphp
                            <option value="{{ $ptg->id }}" {{ (string) old('petugas_id', auth()->id()) === (string) $ptg->id ? 'selected' : '' }}>
                                {{ $namaPtgCreate }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="create_status_penyelesaian" class="block text-xs font-semibold text-slate-700 mb-1">
                        Status Penyelesaian
                    </label>
                    <select id="create_status_penyelesaian"
                            name="status_penyelesaian"
                            class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                        <option value="dikembalikan baik" {{ old('status_penyelesaian', 'dikembalikan baik') === 'dikembalikan baik' ? 'selected' : '' }}>Dikembalikan Baik</option>
                        <option value="dikembalikan rusak" {{ old('status_penyelesaian') === 'dikembalikan rusak' ? 'selected' : '' }}>Dikembalikan Rusak</option>
                        <option value="dinyatakan hilang" {{ old('status_penyelesaian') === 'dinyatakan hilang' ? 'selected' : '' }}>Dinyatakan Hilang</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="create_catatan_kondisi" class="block text-xs font-semibold text-slate-700 mb-1">
                    Catatan Kondisi
                </label>
                <input type="text"
                       id="create_catatan_kondisi"
                       name="catatan_kondisi"
                       value="{{ old('catatan_kondisi') }}"
                       placeholder="Opsional, catatan kondisi buku saat dikembalikan"
                       class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
            </div>

            <div class="border-t border-slate-200 pt-3 space-y-2.5">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                    Informasi Denda (Opsional / Otomatis bila terlambat)
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label for="create_jenis_denda" class="block text-xs font-semibold text-slate-700 mb-1">
                            Jenis Denda
                        </label>
                        <select id="create_jenis_denda"
                                name="jenis_denda"
                                class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                            <option value="">Otomatis</option>
                            <option value="terlambat" {{ old('jenis_denda') === 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                            <option value="rusak" {{ old('jenis_denda') === 'rusak' ? 'selected' : '' }}>Rusak</option>
                            <option value="hilang" {{ old('jenis_denda') === 'hilang' ? 'selected' : '' }}>Hilang</option>
                        </select>
                    </div>

                    <div>
                        <label for="create_nominal_total" class="block text-xs font-semibold text-slate-700 mb-1">
                            Nominal Denda (Rp)
                        </label>
                        <input type="number"
                               id="create_nominal_total"
                               name="nominal_total"
                               value="{{ old('nominal_total') }}"
                               min="0"
                               placeholder="Otomatis jika kosong"
                               class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                    </div>

                    <div>
                        <label for="create_jumlah_dibayar" class="block text-xs font-semibold text-slate-700 mb-1">
                            Jumlah Dibayar (Rp)
                        </label>
                        <input type="number"
                               id="create_jumlah_dibayar"
                               name="jumlah_dibayar"
                               value="{{ old('jumlah_dibayar', 0) }}"
                               min="0"
                               step="0.01"
                               class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-1">
                <button type="button"
                        onclick="closeModal('modalTambahPengembalian')"
                        class="rounded-lg border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-medium px-3.5 py-1.5 transition cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        class="rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-xs font-semibold px-4 py-1.5 transition cursor-pointer">
                    Simpan Pengembalian
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Pengembalian -->
<div id="modalEditPengembalian"
     style="background-color: rgba(15, 23, 42, 0.55);"
     class="fixed inset-0 z-50 hidden items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-xl border border-slate-200 shadow-xl w-full max-w-md overflow-hidden my-auto">
        <div class="px-4 py-2.5 border-b border-slate-200 flex items-center justify-between">
            <h4 class="font-bold text-slate-900 text-sm">Edit Pengembalian</h4>
            <button type="button" onclick="closeModal('modalEditPengembalian')" class="text-slate-400 hover:text-slate-700 text-xl leading-none cursor-pointer">&times;</button>
        </div>

        <form id="formEditPengembalian" method="POST" class="px-4 py-3 space-y-3">
            @csrf
            @method('PUT')

            <div>
                <label for="editKodePengembalian" class="block text-xs font-semibold text-slate-700 mb-1">
                    Kode Pengembalian
                </label>
                <input type="text"
                       id="editKodePengembalian"
                       name="kode_pengembalian"
                       maxlength="50"
                       required
                       class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm font-mono text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
            </div>

            <div>
                <label for="editPeminjamanId" class="block text-xs font-semibold text-slate-700 mb-1">
                    ID Peminjaman
                </label>
                <input type="number"
                       id="editPeminjamanId"
                       name="peminjaman_id"
                       required
                       class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
            </div>

            <div>
                <label for="editPetugasId" class="block text-xs font-semibold text-slate-700 mb-1">
                    Petugas
                </label>
                <select id="editPetugasId"
                        name="petugas_id"
                        required
                        class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                    @foreach ($petugasList as $ptg)
                        @php
                            $namaPtgEdit = $ptg->nama ?? $ptg->nama_lengkap ?? $ptg->name ?? $ptg->email ?? ('Petugas #' . $ptg->id);
                        @endphp
                        <option value="{{ $ptg->id }}">{{ $namaPtgEdit }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="editWaktuPengembalian" class="block text-xs font-semibold text-slate-700 mb-1">
                    Waktu Pengembalian
                </label>
                <input type="datetime-local"
                       id="editWaktuPengembalian"
                       name="waktu_pengembalian"
                       required
                       class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
            </div>

            <div class="flex justify-end gap-2 pt-1">
                <button type="button"
                        onclick="closeModal('modalEditPengembalian')"
                        class="rounded-lg border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-medium px-3.5 py-1.5 transition cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        class="rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-xs font-semibold px-4 py-1.5 transition cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endpush

@push('scripts')
<script>
    const pengembalianUpdateTemplate = "{{ $updateTemplate }}";

    function openModal(id) {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.remove('hidden');
        el.classList.add('flex');
    }

    function openCreatePengembalianModal() {
        openModal('modalTambahPengembalian');
        document.getElementById('create_peminjaman_id')?.focus();
    }

    function closeModal(id) {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.add('hidden');
        el.classList.remove('flex');
    }

    function openEditPengembalian(item) {
        const form = document.getElementById('formEditPengembalian');
        form.action = pengembalianUpdateTemplate.replace(':id', item.id);
        document.getElementById('editKodePengembalian').value = item.kode_pengembalian ?? '';
        document.getElementById('editPeminjamanId').value = item.peminjaman_id ?? '';
        document.getElementById('editPetugasId').value = item.petugas_id ?? '';
        document.getElementById('editWaktuPengembalian').value = item.waktu_pengembalian ?? '';
        openModal('modalEditPengembalian');
        document.getElementById('editKodePengembalian')?.focus();
    }

    document.getElementById('modalTambahPengembalian')?.addEventListener('click', (e) => {
        if (e.target.id === 'modalTambahPengembalian') closeModal('modalTambahPengembalian');
    });

    document.getElementById('modalEditPengembalian')?.addEventListener('click', (e) => {
        if (e.target.id === 'modalEditPengembalian') closeModal('modalEditPengembalian');
    });

    $(document).ready(function () {
        $('#tablePengembalian').DataTable({
            responsive: true,
            pageLength: 10,
            columnDefs: [
                { orderable: false, targets: [0, 6] }
            ],
            language: {
                search: 'Cari:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ pengembalian',
                infoEmpty: 'Menampilkan 0 pengembalian',
                infoFiltered: '(disaring dari _MAX_ total pengembalian)',
                zeroRecords: 'Data pengembalian tidak ditemukan',
                emptyTable: 'Belum ada data pengembalian',
                paginate: {
                    first: 'Awal',
                    last: 'Akhir',
                    next: 'Berikutnya',
                    previous: 'Sebelumnya'
                }
            }
        });

        $(document).on('submit', '.form-hapus-pengembalian', function (e) {
            e.preventDefault();
            const form = this;
            const kode = $(this).data('name') || 'data pengembalian ini';

            Swal.fire({
                title: 'Hapus Pengembalian?',
                html: `Data <strong>${kode}</strong> akan dihapus.`,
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

    @if ($errors->any())
        document.addEventListener('DOMContentLoaded', () => openCreatePengembalianModal());
    @endif
</script>
@endpush