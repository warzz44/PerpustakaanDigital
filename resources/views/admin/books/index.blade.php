@extends('layouts.app')

@section('title', 'Buku - Perpustakaan Digital')
@section('header', 'Data Buku')

@section('content')
<!-- Header Halaman & Tombol Tambah -->
<div class="bg-white rounded-xl border border-slate-200/90 p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h3 class="text-lg font-bold text-slate-900">Manajemen Buku</h3>
        <p class="text-sm text-slate-500 mt-0.5">Kelola koleksi buku cetak, penulis, kategori, penerbit, stok, dan sampul pustaka.</p>
    </div>
    <a href="{{ route('admin.books.create') }}"
       class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium px-4 py-2.5 transition shrink-0">
        <span>+ Tambah Buku</span>
    </a>
</div>

<!-- Notifikasi Sukses -->
@if (session('success'))
<div class="rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm font-medium">
    {{ session('success') }}
</div>
@endif

<!-- Notifikasi Error Flash -->
@if (session('error'))
<div class="rounded-xl bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-sm font-medium">
    {{ session('error') }}
</div>
@endif

<!-- Filter Koleksi -->
<div class="bg-white rounded-xl border border-slate-200/90 p-4">
    <form method="GET" action="{{ route('admin.books.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-center">
        <div class="sm:col-span-3">
            <label for="filter_publisher" class="sr-only">Filter Penerbit</label>
            <select id="filter_publisher" name="publisher_id"
                    class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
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
                    class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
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
                    class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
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
                    class="rounded-lg bg-slate-800 hover:bg-slate-900 text-white text-xs font-medium px-3.5 py-2 transition cursor-pointer">
                Terapkan
            </button>
            @if (request()->hasAny(['publisher_id', 'author_id', 'category_id']))
            <a href="{{ route('admin.books.index') }}"
               class="rounded-lg border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-medium px-3.5 py-2 transition">
                Reset
            </a>
            @endif
        </div>
    </form>
</div>

<!-- Card Tabel DataTables -->
<div class="bg-white rounded-xl border border-slate-200/90 p-4 overflow-hidden">
    <div class="overflow-x-auto">
        <table id="booksTable" class="w-full text-sm text-left">
            <thead class="bg-slate-50/80 text-[11px] uppercase tracking-wider text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3 font-semibold w-14">No</th>
                    <th class="px-4 py-3 font-semibold w-20">Cover</th>
                    <th class="px-4 py-3 font-semibold">Judul, ISBN &amp; Relasi</th>
                    <th class="px-4 py-3 font-semibold">Penerbit &amp; Tahun</th>
                    <th class="px-4 py-3 font-semibold">Detail Fisik &amp; Stok</th>
                    <th class="px-4 py-3 font-semibold w-40 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($books as $item)
                @php
                    $authorNames = $item->authors?->pluck('nama_penulis')->filter()->implode(', ') ?? '';
                    $categoryNames = $item->categories?->pluck('nama_kategori')->filter()->implode(', ') ?? '';
                @endphp
                <tr class="hover:bg-slate-50/80 transition">
                    <td class="px-4 py-3.5 text-slate-500">
                        {{ $loop->iteration }}
                    </td>
                    <td class="px-4 py-3.5">
                        @if ($item->cover_image)
                        <img src="{{ asset('storage/' . $item->cover_image) }}" alt="Cover {{ $item->judul }}"
                             class="w-11 h-14 object-cover rounded-lg border border-slate-200">
                        @else
                        <span class="inline-flex items-center rounded-md bg-slate-100 text-slate-600 text-[11px] font-medium px-2 py-1">
                            No Cover
                        </span>
                        @endif
                    </td>
                    <td class="px-4 py-3.5">
                        <div class="font-semibold text-slate-900">{{ $item->judul }}</div>
                        <div class="font-mono text-xs text-slate-500 mt-0.5">ISBN: {{ $item->isbn }}</div>
                        @if ($authorNames !== '')
                        <div class="text-xs text-slate-600 mt-1">Penulis: {{ $authorNames }}</div>
                        @endif
                        @if ($categoryNames !== '')
                        <div class="text-xs text-slate-500 mt-0.5">Kategori: {{ $categoryNames }}</div>
                        @endif
                    </td>
                    <td class="px-4 py-3.5">
                        <div class="font-medium text-slate-800">
                            {{ $item->publisher->nama_penerbit ?? '-' }}
                        </div>
                        <div class="text-xs text-slate-500 mt-0.5">
                            Tahun {{ $item->tahun_terbit }}
                            @if ($item->edisi)
                            &bull; Edisi {{ $item->edisi }}
                            @endif
                        </div>
                    </td>
                    <td class="px-4 py-3.5 text-xs text-slate-600 space-y-0.5">
                        <div>{{ $item->jumlah_halaman }} halaman</div>
                        <div class="text-slate-500">{{ $item->bahasa ?: '-' }}</div>
                        <div class="text-slate-700 font-medium pt-0.5">
                            Stok: {{ $item->stok_tersedia ?? 0 }} / {{ $item->total_stok ?? 0 }}
                        </div>
                    </td>
                    <td class="px-4 py-3.5 text-right space-x-1.5 whitespace-nowrap">
                        <a href="{{ route('admin.books.edit', $item->id) }}"
                           class="inline-flex items-center rounded-lg border border-slate-200 bg-white hover:bg-amber-50 hover:text-amber-700 hover:border-amber-200 text-slate-700 text-xs font-medium px-3 py-1.5 transition">
                            Edit
                        </a>
                        <form action="{{ route('admin.books.destroy', $item->id) }}" method="POST"
                              class="inline form-delete" data-name="{{ $item->judul }}">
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

        $(document).on('submit', '.form-delete', function (e) {
            e.preventDefault();
            const form = this;
            const judulBuku = $(this).data('name') || 'buku ini';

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