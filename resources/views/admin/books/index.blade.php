@extends('layouts.app')

@section('title', 'Buku - Perpustakaan Digital')
@section('header', 'Data Buku')

@section('content')
@php
    $totalJudul = $books->count();
    $totalTersedia = $books->sum('stok_tersedia');
    $totalEksemplarBuku = $books->sum('total_stok');
    $hasFilter = request()->hasAny(['publisher_id', 'author_id', 'category_id'])
        && (request('publisher_id') || request('author_id') || request('category_id'));
@endphp

<!-- Header Halaman & Ringkasan -->
<div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-blue-700 via-blue-800 to-indigo-950 text-white p-5 sm:p-6 shadow-sm">
    <div class="pointer-events-none absolute -right-12 -top-12 w-52 h-52 rounded-full bg-sky-400/15 blur-2xl"></div>
    <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
        <div class="space-y-1.5">
            <div class="inline-flex items-center gap-2 rounded-full bg-white/10 border border-white/15 px-3 py-1 text-[11px] font-semibold text-sky-100">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                <span>Katalog &amp; Koleksi Cetak</span>
            </div>
            <h3 class="text-xl sm:text-2xl font-extrabold tracking-tight">Manajemen Buku</h3>
            <p class="text-sm text-blue-100/90 max-w-2xl">
                Kelola koleksi buku cetak, penulis, kategori, penerbit, stok tersedia, dan sampul pustaka.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
            <div class="hidden sm:flex items-center gap-3 rounded-xl bg-white/10 border border-white/15 px-3.5 py-2 text-xs">
                <div>
                    <span class="block text-blue-200/80 text-[10px] uppercase tracking-wider">Judul</span>
                    <strong class="text-sm font-extrabold text-white">{{ number_format($totalJudul) }}</strong>
                </div>
                <span class="h-6 w-px bg-white/15"></span>
                <div>
                    <span class="block text-blue-200/80 text-[10px] uppercase tracking-wider">Stok Siap</span>
                    <strong class="text-sm font-extrabold text-emerald-300">{{ number_format($totalTersedia) }}</strong>
                    <span class="text-blue-200/75">/ {{ number_format($totalEksemplarBuku) }}</span>
                </div>
            </div>

            <a href="{{ route('admin.books.create') }}"
               class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-white hover:bg-blue-50 text-blue-900 text-sm font-bold px-4 py-2.5 shadow-sm transition shrink-0">
                <span>+ Tambah Buku</span>
            </a>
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

<!-- Filter Koleksi -->
<div class="bg-white rounded-2xl border border-slate-200/90 p-4 shadow-sm">
    <form method="GET" action="{{ route('admin.books.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-center">
        <div class="sm:col-span-3">
            <label for="filter_publisher" class="sr-only">Filter Penerbit</label>
            <select id="filter_publisher" name="publisher_id"
                    class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 transition">
                <option value="">-- Semua Penerbit --</option>
                @foreach ($publishers as $pub)
                <option value="{{ $pub->id }}" {{ request('publisher_id') == $pub->id ? 'selected' : '' }}>
                    {{ $pub->nama_penerbit ?? 'Penerbit #' . $pub->id }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="sm:col-span-3">
            <label for="filter_author" class="sr-only">Filter Penulis</label>
            <select id="filter_author" name="author_id"
                    class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 transition">
                <option value="">-- Semua Penulis --</option>
                @foreach ($authors ?? [] as $author)
                <option value="{{ $author->id }}" {{ request('author_id') == $author->id ? 'selected' : '' }}>
                    {{ $author->nama_penulis }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="sm:col-span-3">
            <label for="filter_category" class="sr-only">Filter Kategori</label>
            <select id="filter_category" name="category_id"
                    class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 transition">
                <option value="">-- Semua Kategori --</option>
                @foreach ($categories ?? [] as $category)
                <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->nama_kategori }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="sm:col-span-3 flex items-center gap-2">
            <button type="submit"
                    class="flex-1 sm:flex-initial rounded-xl bg-gradient-to-r from-blue-700 to-indigo-900 hover:from-blue-800 hover:to-indigo-950 text-white text-xs font-semibold px-4 py-2.5 shadow-sm transition cursor-pointer">
                Terapkan
            </button>
            @if ($hasFilter)
            <a href="{{ route('admin.books.index') }}"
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
        <table id="booksTable" class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3 font-bold w-14">No</th>
                    <th class="px-4 py-3 font-bold w-20">Cover</th>
                    <th class="px-4 py-3 font-bold">Judul, ISBN &amp; Relasi</th>
                    <th class="px-4 py-3 font-bold">Penerbit &amp; Tahun</th>
                    <th class="px-4 py-3 font-bold">Detail Fisik &amp; Stok</th>
                    <th class="px-4 py-3 font-bold w-40 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($books as $item)
                @php
                    $authorList = $item->authors?->pluck('nama_penulis')->filter()->values() ?? collect();
                    $categoryList = $item->categories?->pluck('nama_kategori')->filter()->values() ?? collect();
                    $stokTersedia = (int) ($item->stok_tersedia ?? 0);
                    $totalStok = (int) ($item->total_stok ?? 0);
                    $stokBadge = $stokTersedia > 0
                        ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
                        : 'bg-rose-50 text-rose-700 border-rose-200';
                @endphp
                <tr class="hover:bg-blue-50/35 transition align-top">
                    <td class="px-4 py-3.5 text-slate-400 font-semibold">
                        {{ $loop->iteration }}
                    </td>
                    <td class="px-4 py-3.5">
                        @if ($item->cover_image)
                        <img src="{{ asset('storage/' . $item->cover_image) }}" alt="Cover {{ $item->judul }}"
                             class="w-12 h-16 object-cover rounded-xl border border-slate-200 shadow-xs">
                        @else
                        <div class="w-12 h-16 rounded-xl bg-slate-100 border border-dashed border-slate-300 text-slate-400 flex flex-col items-center justify-center text-[10px] font-bold leading-tight">
                            <span>NO</span>
                            <span>COVER</span>
                        </div>
                        @endif
                    </td>
                    <td class="px-4 py-3.5">
                        <div class="font-bold text-slate-900 leading-snug">{{ $item->judul }}</div>
                        <div class="mt-1 inline-flex items-center rounded-md bg-slate-100 px-2 py-0.5 font-mono text-[11px] text-slate-600">
                            ISBN: {{ $item->isbn }}
                        </div>

                        @if ($authorList->isNotEmpty())
                        <div class="text-xs text-slate-600 mt-1.5">
                            <span class="font-semibold text-slate-500">Penulis:</span> {{ $authorList->implode(', ') }}
                        </div>
                        @endif

                        @if ($categoryList->isNotEmpty())
                        <div class="flex flex-wrap gap-1 mt-1.5">
                            @foreach ($categoryList as $cat)
                            <span class="inline-flex items-center rounded-full bg-blue-50 border border-blue-200/80 text-blue-700 text-[10.5px] font-semibold px-2 py-0.5">
                                {{ $cat }}
                            </span>
                            @endforeach
                        </div>
                        @endif
                    </td>
                    <td class="px-4 py-3.5">
                        <div class="font-semibold text-slate-800">
                            {{ $item->publisher->nama_penerbit ?? '-' }}
                        </div>
                        <div class="text-xs text-slate-500 mt-0.5">
                            Tahun {{ $item->tahun_terbit }}
                            @if ($item->edisi)
                            &bull; <span class="text-slate-600 font-medium">Edisi {{ $item->edisi }}</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-4 py-3.5 text-xs text-slate-600 space-y-1">
                        <div>{{ $item->jumlah_halaman }} halaman &bull; <span class="text-slate-500">{{ $item->bahasa ?: '-' }}</span></div>
                        <span class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-[11px] font-bold {{ $stokBadge }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $stokTersedia > 0 ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                            Stok: {{ $stokTersedia }} / {{ $totalStok }}
                        </span>
                    </td>
                    <td class="px-4 py-3.5 text-right space-x-1.5 whitespace-nowrap">
                        <a href="{{ route('admin.books.edit', $item->id) }}"
                           class="inline-flex items-center rounded-xl border border-slate-200 bg-white hover:bg-amber-50 hover:text-amber-700 hover:border-amber-200 text-slate-700 text-xs font-semibold px-3 py-1.5 transition">
                            Edit
                        </a>
                        <form action="{{ route('admin.books.destroy', $item->id) }}" method="POST"
                              class="inline form-delete" data-name="{{ $item->judul }}">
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

@push('scripts')
<script>
    $(document).ready(function () {
        $('#booksTable').DataTable({
            responsive: true,
            pageLength: 10,
            columnDefs: [
                { orderable: false, targets: [0, 1, 5] }
            ],
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ buku",
                infoEmpty: "Menampilkan 0 buku",
                infoFiltered: "(disaring dari _MAX_ total buku)",
                zeroRecords: "Data buku tidak ditemukan",
                emptyTable: "Belum ada data buku",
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
            const judulBuku = escapeHtml($(this).data('name') || 'buku ini');

            Swal.fire({
                title: 'Hapus Buku?',
                html: `Buku <strong>${judulBuku}</strong> akan dihapus dari daftar.`,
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
</script>
@endpush