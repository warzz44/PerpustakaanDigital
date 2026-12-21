@extends('layouts.app')

@section('title', 'Eksemplar Buku - Perpustakaan Digital')
@section('header', 'Data Eksemplar Buku')

@section('content')
@php
    $totalEksemplar = $eksemplar->count();
    $tersediaCount = $eksemplar->where('status', 'tersedia')->count();
    $dipinjamCount = $eksemplar->where('status', 'dipinjam')->count();
    $hasFilter = request()->filled('buku_id')
        || request()->filled('rak_id')
        || request()->filled('kondisi')
        || request()->filled('status');
@endphp

<!-- Header Halaman & Ringkasan -->
<div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-blue-700 via-blue-800 to-indigo-950 text-white p-5 sm:p-6 shadow-sm">
    <div class="pointer-events-none absolute -right-12 -top-12 w-52 h-52 rounded-full bg-sky-400/15 blur-2xl"></div>
    <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
        <div class="space-y-1.5">
            <div class="inline-flex items-center gap-2 rounded-full bg-white/10 border border-white/15 px-3 py-1 text-[11px] font-semibold text-sky-100">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                <span>Inventaris &amp; Barcode Rak</span>
            </div>
            <h3 class="text-xl sm:text-2xl font-extrabold tracking-tight">Manajemen Eksemplar Buku</h3>
            <p class="text-sm text-blue-100/90 max-w-2xl">
                Kelola kode barcode eksemplar, rak penyimpanan, kondisi fisik, dan status ketersediaan buku.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
            <div class="hidden sm:flex items-center gap-3 rounded-xl bg-white/10 border border-white/15 px-3.5 py-2 text-xs">
                <div>
                    <span class="block text-blue-200/80 text-[10px] uppercase tracking-wider">Eksemplar</span>
                    <strong class="text-sm font-extrabold text-white">{{ number_format($totalEksemplar) }}</strong>
                </div>
                <span class="h-6 w-px bg-white/15"></span>
                <div>
                    <span class="block text-blue-200/80 text-[10px] uppercase tracking-wider">Tersedia</span>
                    <strong class="text-sm font-extrabold text-emerald-300">{{ number_format($tersediaCount) }}</strong>
                    <span class="text-blue-200/75">&bull; {{ $dipinjamCount }} dipinjam</span>
                </div>
            </div>

            <button type="button" onclick="openCreateModal()"
                    class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-white hover:bg-blue-50 text-blue-900 text-sm font-bold px-4 py-2.5 shadow-sm transition cursor-pointer shrink-0">
                <span>+ Tambah Eksemplar</span>
            </button>
        </div>
    </div>
</div>

<!-- Notifikasi Flash -->
@if (session('success'))
<div class="rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm font-semibold flex items-center gap-2.5">
    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
    </svg>
    <span>{{ session('success') }}</span>
</div>
@endif

@if (session('error'))
<div class="rounded-xl bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-sm font-semibold flex items-center gap-2.5">
    <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
    </svg>
    <span>{{ session('error') }}</span>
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

<!-- Filter Eksemplar -->
<div class="bg-white rounded-2xl border border-slate-200/90 p-4 shadow-sm">
    <form method="GET" action="{{ route('admin.eksemplar-buku.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-center">
        <div class="sm:col-span-3">
            <label for="filter_buku" class="sr-only">Filter Buku</label>
            <select id="filter_buku" name="buku_id"
                    class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 transition">
                <option value="">-- Semua Buku --</option>
                @foreach ($book as $itemBook)
                    <option value="{{ $itemBook->id }}" {{ request('buku_id') == $itemBook->id ? 'selected' : '' }}>
                        {{ $itemBook->judul }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="sm:col-span-3">
            <label for="filter_rak" class="sr-only">Filter Rak</label>
            <select id="filter_rak" name="rak_id"
                    class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 transition">
                <option value="">-- Semua Rak --</option>
                @foreach ($rak as $itemRak)
                    <option value="{{ $itemRak->id }}" {{ request('rak_id') == $itemRak->id ? 'selected' : '' }}>
                        {{ $itemRak->kode_rak ?? $itemRak->nama_rak ?? ('Rak #' . $itemRak->id) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="sm:col-span-2">
            <label for="filter_kondisi" class="sr-only">Filter Kondisi</label>
            <select id="filter_kondisi" name="kondisi"
                    class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 transition">
                <option value="">-- Kondisi --</option>
                <option value="bagus" {{ request('kondisi') == 'bagus' ? 'selected' : '' }}>Bagus</option>
                <option value="rusak" {{ request('kondisi') == 'rusak' ? 'selected' : '' }}>Rusak</option>
                <option value="hilang" {{ request('kondisi') == 'hilang' ? 'selected' : '' }}>Hilang</option>
            </select>
        </div>

        <div class="sm:col-span-2">
            <label for="filter_status" class="sr-only">Filter Status</label>
            <select id="filter_status" name="status"
                    class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 transition">
                <option value="">-- Status --</option>
                <option value="tersedia" {{ request('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="dipinjam" {{ request('status') == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                <option value="perawatan" {{ request('status') == 'perawatan' ? 'selected' : '' }}>Perawatan</option>
            </select>
        </div>

        <div class="sm:col-span-2 flex items-center gap-2">
            <button type="submit"
                    class="flex-1 sm:flex-initial rounded-xl bg-gradient-to-r from-blue-700 to-indigo-900 hover:from-blue-800 hover:to-indigo-950 text-white text-xs font-semibold px-3.5 py-2.5 shadow-sm transition cursor-pointer">
                Terapkan
            </button>
            @if ($hasFilter)
                <a href="{{ route('admin.eksemplar-buku.index') }}"
                   class="rounded-xl border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-semibold px-3 py-2.5 transition">
                    Reset
                </a>
            @endif
        </div>
    </form>
</div>

<!-- Card Tabel DataTables -->
<div class="bg-white rounded-2xl border border-slate-200/90 p-4 sm:p-5 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table id="eksemplarTable" class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3 font-bold w-14">No</th>
                    <th class="px-4 py-3 font-bold">Kode Barcode</th>
                    <th class="px-4 py-3 font-bold">Buku</th>
                    <th class="px-4 py-3 font-bold">Rak</th>
                    <th class="px-4 py-3 font-bold">Kondisi</th>
                    <th class="px-4 py-3 font-bold">Status</th>
                    <th class="px-4 py-3 font-bold w-40 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($eksemplar as $item)
                @php
                    $relBook = $item->book ?? $item->buku ?? null;
                    $relRack = $item->rack ?? $item->rak ?? null;

                    $kondisiBadge = match ($item->kondisi) {
                        'bagus'  => 'bg-emerald-50 border-emerald-200 text-emerald-700',
                        'rusak'  => 'bg-orange-50 border-orange-200 text-orange-700',
                        'hilang' => 'bg-rose-50 border-rose-200 text-rose-700',
                        default  => 'bg-slate-100 border-slate-200 text-slate-700',
                    };

                    $statusBadge = match ($item->status) {
                        'tersedia'  => 'bg-sky-50 border-sky-200 text-sky-700',
                        'dipinjam'  => 'bg-amber-50 border-amber-200 text-amber-700',
                        'perawatan' => 'bg-indigo-50 border-indigo-200 text-indigo-700',
                        default     => 'bg-slate-100 border-slate-200 text-slate-700',
                    };

                    $editPayload = [
                        'id' => $item->id,
                        'buku_id' => $item->buku_id,
                        'rak_id' => $item->rak_id,
                        'kode_barcode' => $item->kode_barcode,
                        'kondisi' => $item->kondisi,
                        'status' => $item->status,
                    ];
                @endphp
                <tr class="hover:bg-blue-50/35 transition align-middle">
                    <td class="px-4 py-3.5 text-slate-400 font-semibold">
                        {{ $loop->iteration }}
                    </td>
                    <td class="px-4 py-3.5 whitespace-nowrap">
                        <span class="inline-flex items-center rounded-lg bg-slate-100 border border-slate-200/90 px-2.5 py-1 font-mono text-xs font-bold text-slate-900">
                            {{ $item->kode_barcode }}
                        </span>
                    </td>
                    <td class="px-4 py-3.5">
                        @if ($relBook)
                            <div class="flex items-center gap-3">
                                @if ($relBook->cover_image)
                                    <img src="{{ asset('storage/' . $relBook->cover_image) }}"
                                         alt="Cover {{ $relBook->judul }}"
                                         class="w-11 h-15 object-cover rounded-xl border border-slate-200 shadow-xs shrink-0">
                                @else
                                    <div class="w-11 h-15 rounded-xl border border-dashed border-slate-300 bg-slate-100 flex items-center justify-center text-[10px] font-bold text-slate-400 text-center px-1 shrink-0">
                                        No Cover
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <div class="font-bold text-slate-900 leading-snug">{{ $relBook->judul }}</div>
                                    @if ($relBook->isbn)
                                        <div class="mt-1 inline-flex items-center rounded-md bg-slate-100 px-2 py-0.5 font-mono text-[11px] text-slate-600">
                                            ISBN: {{ $relBook->isbn }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @else
                            <span class="text-slate-400 italic text-xs">-</span>
                        @endif
                    </td>
                    <td class="px-4 py-3.5 whitespace-nowrap">
                        @if ($relRack)
                            <span class="inline-flex items-center rounded-lg bg-blue-50 border border-blue-200/80 text-blue-800 text-xs font-bold px-2.5 py-1">
                                {{ $relRack->kode_rak ?? ('Rak #' . $relRack->id) }}
                            </span>
                            @if ($relRack->nama_rak)
                                <div class="text-xs text-slate-500 mt-1">{{ $relRack->nama_rak }}</div>
                            @endif
                        @else
                            <span class="text-slate-400">-</span>
                        @endif
                    </td>
                    <td class="px-4 py-3.5 whitespace-nowrap">
                        <span class="inline-flex items-center gap-1.5 rounded-full border text-[11px] font-bold capitalize px-2.5 py-0.5 {{ $kondisiBadge }}">
                            {{ $item->kondisi }}
                        </span>
                    </td>
                    <td class="px-4 py-3.5 whitespace-nowrap">
                        <span class="inline-flex items-center gap-1.5 rounded-full border text-[11px] font-bold capitalize px-2.5 py-0.5 {{ $statusBadge }}">
                            {{ $item->status }}
                        </span>
                    </td>
                    <td class="px-4 py-3.5 text-right space-x-1.5 whitespace-nowrap">
                        <button type="button"
                                onclick='openEditModal(@json($editPayload))'
                                class="inline-flex items-center rounded-xl border border-slate-200 bg-white hover:bg-amber-50 hover:text-amber-700 hover:border-amber-200 text-slate-700 text-xs font-semibold px-3 py-1.5 transition cursor-pointer">
                            Edit
                        </button>
                        <form action="{{ route('admin.eksemplar-buku.destroy', $item->id) }}" method="POST"
                              class="inline form-delete" data-name="{{ $item->kode_barcode }}">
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
<!-- Modal Tambah Eksemplar -->
<div id="createModal"
     class="fixed inset-0 z-50 hidden items-center justify-center p-4 overflow-y-auto bg-slate-950/60 backdrop-blur-[2px]">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-lg overflow-hidden my-auto">
        <div class="px-5 py-3.5 bg-gradient-to-r from-blue-700 to-indigo-900 text-white flex items-center justify-between">
            <h4 class="font-bold text-sm">Tambah Eksemplar Buku</h4>
            <button type="button" onclick="closeCreateModal()" class="text-blue-100 hover:text-white text-xl leading-none cursor-pointer">&times;</button>
        </div>
        <form action="{{ route('admin.eksemplar-buku.store') }}" method="POST" class="px-5 py-4 space-y-3.5">
            @csrf
            <div>
                <label for="create_buku_id" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Buku
                </label>
                <select id="create_buku_id" name="buku_id" required
                        class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                    <option value="">-- Pilih Buku --</option>
                    @foreach ($book as $itemBook)
                        <option value="{{ $itemBook->id }}"
                                data-cover="{{ $itemBook->cover_image ? asset('storage/' . $itemBook->cover_image) : '' }}"
                                data-judul="{{ $itemBook->judul }}"
                                data-isbn="{{ $itemBook->isbn }}"
                                {{ old('buku_id') == $itemBook->id ? 'selected' : '' }}>
                            {{ $itemBook->judul }}
                        </option>
                    @endforeach
                </select>

                <div id="create_book_preview" class="hidden mt-2.5 p-2.5 rounded-xl border border-slate-200 bg-slate-50/80 flex items-center gap-3">
                    <img id="create_book_cover" src="" alt="Cover Buku" class="hidden w-10 h-14 object-cover rounded-lg border border-slate-200 shrink-0">
                    <div id="create_book_nocover" class="hidden w-10 h-14 rounded-lg border border-slate-200 bg-slate-100 items-center justify-center text-[10px] font-bold text-slate-400 text-center px-1 shrink-0">
                        No Cover
                    </div>
                    <div class="min-w-0">
                        <div id="create_book_title" class="text-xs font-bold text-slate-900 truncate"></div>
                        <div id="create_book_isbn" class="font-mono text-[11px] text-slate-500 mt-0.5"></div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="create_rak_id" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Rak Penyimpanan
                    </label>
                    <select id="create_rak_id" name="rak_id" required
                            class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                        <option value="">-- Pilih Rak --</option>
                        @foreach ($rak as $itemRak)
                            <option value="{{ $itemRak->id }}" {{ old('rak_id') == $itemRak->id ? 'selected' : '' }}>
                                {{ $itemRak->kode_rak ? $itemRak->kode_rak . ' - ' : '' }}{{ $itemRak->nama_rak ?? ('Rak #' . $itemRak->id) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="create_kode_barcode" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Kode Barcode (Otomatis)
                    </label>
                    <input type="text" id="create_kode_barcode" name="kode_barcode"
                           value="{{ old('kode_barcode') }}" maxlength="100" required readonly
                           placeholder="Pilih buku terlebih dahulu"
                           class="w-full rounded-xl border border-slate-200 bg-slate-100/80 px-3 py-2 text-sm font-mono font-semibold text-slate-800 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="create_kondisi" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Kondisi
                    </label>
                    <select id="create_kondisi" name="kondisi" required
                            class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                        <option value="bagus" {{ old('kondisi', 'bagus') == 'bagus' ? 'selected' : '' }}>Bagus</option>
                        <option value="rusak" {{ old('kondisi') == 'rusak' ? 'selected' : '' }}>Rusak</option>
                        <option value="hilang" {{ old('kondisi') == 'hilang' ? 'selected' : '' }}>Hilang</option>
                    </select>
                </div>

                <div>
                    <label for="create_status" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Status
                    </label>
                    <select id="create_status" name="status" required
                            class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                        <option value="tersedia" {{ old('status', 'tersedia') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="dipinjam" {{ old('status') == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                        <option value="perawatan" {{ old('status') == 'perawatan' ? 'selected' : '' }}>Perawatan</option>
                    </select>
                </div>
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

<!-- Modal Edit Eksemplar -->
<div id="editModal"
     class="fixed inset-0 z-50 hidden items-center justify-center p-4 overflow-y-auto bg-slate-950/60 backdrop-blur-[2px]">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-lg overflow-hidden my-auto">
        <div class="px-5 py-3.5 bg-gradient-to-r from-blue-700 to-indigo-900 text-white flex items-center justify-between">
            <h4 class="font-bold text-sm">Edit Eksemplar Buku</h4>
            <button type="button" onclick="closeEditModal()" class="text-blue-100 hover:text-white text-xl leading-none cursor-pointer">&times;</button>
        </div>
        <form id="editForm" method="POST" class="px-5 py-4 space-y-3.5">
            @csrf
            @method('PUT')
            <div>
                <label for="edit_buku_id" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Buku
                </label>
                <select id="edit_buku_id" name="buku_id" required
                        class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                    @foreach ($book as $itemBook)
                        <option value="{{ $itemBook->id }}"
                                data-cover="{{ $itemBook->cover_image ? asset('storage/' . $itemBook->cover_image) : '' }}"
                                data-judul="{{ $itemBook->judul }}"
                                data-isbn="{{ $itemBook->isbn }}">
                            {{ $itemBook->judul }}
                        </option>
                    @endforeach
                </select>

                <div id="edit_book_preview" class="hidden mt-2.5 p-2.5 rounded-xl border border-slate-200 bg-slate-50/80 flex items-center gap-3">
                    <img id="edit_book_cover" src="" alt="Cover Buku" class="hidden w-10 h-14 object-cover rounded-lg border border-slate-200 shrink-0">
                    <div id="edit_book_nocover" class="hidden w-10 h-14 rounded-lg border border-slate-200 bg-slate-100 items-center justify-center text-[10px] font-bold text-slate-400 text-center px-1 shrink-0">
                        No Cover
                    </div>
                    <div class="min-w-0">
                        <div id="edit_book_title" class="text-xs font-bold text-slate-900 truncate"></div>
                        <div id="edit_book_isbn" class="font-mono text-[11px] text-slate-500 mt-0.5"></div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="edit_rak_id" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Rak Penyimpanan
                    </label>
                    <select id="edit_rak_id" name="rak_id" required
                            class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                        @foreach ($rak as $itemRak)
                            <option value="{{ $itemRak->id }}">
                                {{ $itemRak->kode_rak ? $itemRak->kode_rak . ' - ' : '' }}{{ $itemRak->nama_rak ?? ('Rak #' . $itemRak->id) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="edit_kode_barcode" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Kode Barcode
                    </label>
                    <input type="text" id="edit_kode_barcode" name="kode_barcode" maxlength="100" required
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-mono font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="edit_kondisi" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Kondisi
                    </label>
                    <select id="edit_kondisi" name="kondisi" required
                            class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                        <option value="bagus">Bagus</option>
                        <option value="rusak">Rusak</option>
                        <option value="hilang">Hilang</option>
                    </select>
                </div>

                <div>
                    <label for="edit_status" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Status
                    </label>
                    <select id="edit_status" name="status" required
                            class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                        <option value="tersedia">Tersedia</option>
                        <option value="dipinjam">Dipinjam</option>
                        <option value="perawatan">Perawatan</option>
                    </select>
                </div>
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
        $('#eksemplarTable').DataTable({
            responsive: true,
            pageLength: 10,
            columnDefs: [
                { orderable: false, targets: [0, 6] }
            ],
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ eksemplar",
                infoEmpty: "Menampilkan 0 eksemplar",
                infoFiltered: "(disaring dari _MAX_ total eksemplar)",
                zeroRecords: "Data eksemplar tidak ditemukan",
                emptyTable: "Belum ada data eksemplar",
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
            const kodeBarcode = escapeHtml($(this).data('name') || 'eksemplar ini');

            Swal.fire({
                title: 'Hapus Eksemplar?',
                html: `Eksemplar <strong>${kodeBarcode}</strong> akan dihapus dari daftar.`,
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
    const updateUrlTemplate = "{{ route('admin.eksemplar-buku.update', ':id') }}";

    const existingEksemplars = @json($eksemplar->map(fn($e) => ['buku_id' => $e->buku_id, 'kode_barcode' => $e->kode_barcode])->values());
    const existingBarcodes = new Set(existingEksemplars.map(item => item.kode_barcode));
    const sessionIsbnCodeMap = new Map();

    function getTitleInitials(judul) {
        const words = (judul || '')
            .toUpperCase()
            .replace(/[^A-Z0-9\s]/g, ' ')
            .trim()
            .split(/\s+/)
            .filter(Boolean);

        if (words.length === 0) return 'BK';
        if (words.length === 1) return words[0].slice(0, 3);
        return words.map(w => w[0]).join('');
    }

    function pickRandomIsbnDigits(isbn) {
        const digits = (isbn || '').replace(/\D/g, '');
        if (digits.length === 0) {
            return String(Math.floor(Math.random() * 1000)).padStart(3, '0');
        }

        let code = '';
        for (let i = 0; i < 3; i++) {
            const idx = Math.floor(Math.random() * digits.length);
            code += digits[idx];
        }
        return code;
    }

    function getOrCreateBookIsbnCode(bookId, isbn) {
        const key = String(bookId);
        if (sessionIsbnCodeMap.has(key)) {
            return sessionIsbnCodeMap.get(key);
        }

        const existingForBook = existingEksemplars.find(item => String(item.buku_id) === key);
        if (existingForBook && existingForBook.kode_barcode) {
            const parts = String(existingForBook.kode_barcode).split('-');
            if (parts.length >= 3 && /^\d{3}$/.test(parts[parts.length - 2])) {
                sessionIsbnCodeMap.set(key, parts[parts.length - 2]);
                return parts[parts.length - 2];
            }
        }

        const generated = pickRandomIsbnDigits(isbn);
        sessionIsbnCodeMap.set(key, generated);
        return generated;
    }

    function getNextSequence(bookId) {
        const key = String(bookId);
        const bookItems = existingEksemplars.filter(item => String(item.buku_id) === key);

        let maxNum = 0;
        bookItems.forEach(item => {
            const match = String(item.kode_barcode || '').match(/-(\d{3,})$/);
            if (match) {
                const n = parseInt(match[1], 10);
                if (n > maxNum) maxNum = n;
            }
        });

        const nextNum = Math.max(maxNum + 1, bookItems.length + 1);
        return String(nextNum).padStart(3, '0');
    }

    function generateBarcodeFromSelectedBook() {
        const select = document.getElementById('create_buku_id');
        const barcodeInput = document.getElementById('create_kode_barcode');
        if (!select || !barcodeInput) return;

        const bookId = select.value;
        const option = select.options[select.selectedIndex];

        if (!bookId || !option) {
            barcodeInput.value = '';
            return;
        }

        const judul = option.dataset.judul || '';
        const isbn = option.dataset.isbn || '';

        const initials = getTitleInitials(judul);
        const seq = getNextSequence(bookId);
        let isbnCode = getOrCreateBookIsbnCode(bookId, isbn);
        let candidate = `${initials}-${isbnCode}-${seq}`;

        let guard = 0;
        while (existingBarcodes.has(candidate) && guard < 15) {
            isbnCode = pickRandomIsbnDigits(isbn);
            sessionIsbnCodeMap.set(String(bookId), isbnCode);
            candidate = `${initials}-${isbnCode}-${seq}`;
            guard++;
        }

        barcodeInput.value = candidate;
    }

    function updateBookPreview(selectId, prefix) {
        const select = document.getElementById(selectId);
        const previewBox = document.getElementById(`${prefix}_book_preview`);
        const coverImg = document.getElementById(`${prefix}_book_cover`);
        const noCoverBox = document.getElementById(`${prefix}_book_nocover`);
        const titleEl = document.getElementById(`${prefix}_book_title`);
        const isbnEl = document.getElementById(`${prefix}_book_isbn`);

        if (!select || !previewBox) return;

        const option = select.options[select.selectedIndex];
        if (!select.value || !option) {
            previewBox.classList.add('hidden');
            return;
        }

        const cover = option.dataset.cover || '';
        const judul = option.dataset.judul || '';
        const isbn = option.dataset.isbn || '';

        titleEl.textContent = judul;
        isbnEl.textContent = isbn ? `ISBN: ${isbn}` : '';

        if (cover) {
            coverImg.src = cover;
            coverImg.classList.remove('hidden');
            noCoverBox.classList.add('hidden');
            noCoverBox.classList.remove('flex');
        } else {
            coverImg.src = '';
            coverImg.classList.add('hidden');
            noCoverBox.classList.remove('hidden');
            noCoverBox.classList.add('flex');
        }

        previewBox.classList.remove('hidden');
    }

    document.getElementById('create_buku_id')?.addEventListener('change', () => {
        updateBookPreview('create_buku_id', 'create');
        generateBarcodeFromSelectedBook();
    });

    document.getElementById('edit_buku_id')?.addEventListener('change', () => {
        updateBookPreview('edit_buku_id', 'edit');
    });

    function openCreateModal() {
        updateBookPreview('create_buku_id', 'create');
        if (document.getElementById('create_buku_id')?.value && !document.getElementById('create_kode_barcode')?.value) {
            generateBarcodeFromSelectedBook();
        }
        createModal.classList.remove('hidden');
        createModal.classList.add('flex');
        document.getElementById('create_buku_id')?.focus();
    }

    function closeCreateModal() {
        createModal.classList.add('hidden');
        createModal.classList.remove('flex');
    }

    function openEditModal(item) {
        editForm.action = updateUrlTemplate.replace(':id', item.id);
        document.getElementById('edit_buku_id').value = item.buku_id ?? '';
        document.getElementById('edit_rak_id').value = item.rak_id ?? '';
        document.getElementById('edit_kode_barcode').value = item.kode_barcode ?? '';
        document.getElementById('edit_kondisi').value = item.kondisi ?? 'bagus';
        document.getElementById('edit_status').value = item.status ?? 'tersedia';
        updateBookPreview('edit_buku_id', 'edit');

        editModal.classList.remove('hidden');
        editModal.classList.add('flex');
        document.getElementById('edit_buku_id')?.focus();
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