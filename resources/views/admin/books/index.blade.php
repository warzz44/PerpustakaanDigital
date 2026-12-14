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
    <button type="button" onclick="openCreateModal()"
            class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium px-4 py-2.5 transition cursor-pointer shrink-0">
        <span>+ Tambah Buku</span>
    </button>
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

<!-- Filter Koleksi -->
<div class="bg-white rounded-xl border border-slate-200/90 p-4">
    <form method="GET" action="{{ route('admin.books.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-center">
        <div class="sm:col-span-3">
            <label for="filter_publisher" class="sr-only">Filter Penerbit</label>
            <select id="filter_publisher" name="publisher_id"
                    class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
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
                    class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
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
                    class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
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
                    $authorIds = $item->authors?->pluck('id')->map(fn ($id) => (int) $id)->values()->all() ?? [];
                    $categoryIds = $item->categories?->pluck('id')->map(fn ($id) => (int) $id)->values()->all() ?? [];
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
                        <button type="button"
                                onclick='openEditModal(@json([
                                    "id" => $item->id,
                                    "judul" => $item->judul,
                                    "isbn" => $item->isbn,
                                    "publisher_id" => $item->publisher_id,
                                    "tahun_terbit" => $item->tahun_terbit,
                                    "jumlah_halaman" => $item->jumlah_halaman,
                                    "edisi" => $item->edisi,
                                    "bahasa" => $item->bahasa,
                                    "sinopsis" => $item->sinopsis,
                                    "total_stok" => $item->total_stok,
                                    "stok_tersedia" => $item->stok_tersedia,
                                    "author_ids" => $authorIds,
                                    "category_ids" => $categoryIds,
                                ]))'
                                class="inline-flex items-center rounded-lg border border-slate-200 bg-white hover:bg-amber-50 hover:text-amber-700 hover:border-amber-200 text-slate-700 text-xs font-medium px-3 py-1.5 transition cursor-pointer">
                            Edit
                        </button>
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

@push('modals')
<!-- Modal Tambah Buku -->
<div id="createModal"
     style="background-color: rgba(15, 23, 42, 0.55);"
     class="fixed inset-0 z-50 hidden items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-xl border border-slate-200 shadow-xl w-full max-w-2xl overflow-hidden my-auto">
        <div class="px-4 py-2.5 border-b border-slate-200 flex items-center justify-between">
            <h4 class="font-bold text-slate-900 text-sm">Tambah Buku</h4>
            <button type="button" onclick="closeCreateModal()" class="text-slate-400 hover:text-slate-700 text-xl leading-none cursor-pointer">&times;</button>
        </div>
        <form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data" class="px-4 py-3 space-y-3">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                <div class="sm:col-span-8">
                    <label for="create_judul" class="block text-xs font-semibold text-slate-700 mb-1">
                        Judul Buku
                    </label>
                    <input type="text" id="create_judul" name="judul"
                           value="{{ old('judul') }}" maxlength="255" required placeholder="Masukkan judul buku"
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
                <div class="sm:col-span-4">
                    <label for="create_isbn" class="block text-xs font-semibold text-slate-700 mb-1">
                        ISBN (Maks. 13 Karakter)
                    </label>
                    <input type="text" id="create_isbn" name="isbn"
                           value="{{ old('isbn') }}" maxlength="13" required placeholder="9781234567890"
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>

                <div class="sm:col-span-6">
                    <label for="create_publisher_id" class="block text-xs font-semibold text-slate-700 mb-1">
                        Penerbit
                    </label>
                    <select id="create_publisher_id" name="publisher_id" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                        <option value="">-- Pilih Penerbit --</option>
                        @foreach ($publishers as $pub)
                            <option value="{{ $pub->id }}" {{ old('publisher_id') == $pub->id ? 'selected' : '' }}>
                                {{ $pub->nama_penerbit ?? 'Penerbit #' . $pub->id }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-3">
                    <label for="create_tahun_terbit" class="block text-xs font-semibold text-slate-700 mb-1">
                        Tahun Terbit
                    </label>
                    <input type="number" id="create_tahun_terbit" name="tahun_terbit"
                           value="{{ old('tahun_terbit', date('Y')) }}" min="1901" max="{{ date('Y') }}" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
                <div class="sm:col-span-3">
                    <label for="create_jumlah_halaman" class="block text-xs font-semibold text-slate-700 mb-1">
                        Jumlah Halaman
                    </label>
                    <input type="number" id="create_jumlah_halaman" name="jumlah_halaman"
                           value="{{ old('jumlah_halaman') }}" min="1" required placeholder="150"
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>

                @if (!empty($authors) && count($authors) > 0)
                <div class="sm:col-span-6">
                    <label for="create_author_ids" class="block text-xs font-semibold text-slate-700 mb-1">
                        Penulis <span class="font-normal text-slate-400">(Opsional)</span>
                    </label>
                    <select id="create_author_ids" name="author_ids[]" multiple size="3"
                            class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                        @foreach ($authors as $author)
                            <option value="{{ $author->id }}" {{ collect(old('author_ids', []))->contains($author->id) ? 'selected' : '' }}>
                                {{ $author->nama_penulis }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @endif

                @if (!empty($categories) && count($categories) > 0)
                <div class="sm:col-span-6">
                    <label for="create_category_ids" class="block text-xs font-semibold text-slate-700 mb-1">
                        Kategori <span class="font-normal text-slate-400">(Opsional)</span>
                    </label>
                    <select id="create_category_ids" name="category_ids[]" multiple size="3"
                            class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ collect(old('category_ids', []))->contains($category->id) ? 'selected' : '' }}>
                                {{ $category->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @endif

                <div class="sm:col-span-4">
                    <label for="create_edisi" class="block text-xs font-semibold text-slate-700 mb-1">
                        Edisi (Opsional)
                    </label>
                    <input type="text" id="create_edisi" name="edisi"
                           value="{{ old('edisi') }}" maxlength="100" placeholder="Cetakan ke-1"
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
                <div class="sm:col-span-4">
                    <label for="create_bahasa" class="block text-xs font-semibold text-slate-700 mb-1">
                        Bahasa (Opsional)
                    </label>
                    <input type="text" id="create_bahasa" name="bahasa"
                           value="{{ old('bahasa', 'Indonesia') }}" maxlength="50" placeholder="Indonesia"
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
                <div class="sm:col-span-4">
                    <label for="create_cover_image" class="block text-xs font-semibold text-slate-700 mb-1">
                        Cover Buku (Opsional)
                    </label>
                    <input type="file" id="create_cover_image" name="cover_image" accept="image/*"
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 file:mr-2.5 file:rounded-md file:border-0 file:bg-slate-100 file:px-2 file:py-1 file:text-xs file:font-semibold file:text-slate-700 hover:file:bg-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>

                <div class="sm:col-span-6">
                    <label for="create_total_stok" class="block text-xs font-semibold text-slate-700 mb-1">
                        Total Stok Awal <span class="font-normal text-slate-400">(Opsional)</span>
                    </label>
                    <input type="number" id="create_total_stok" name="total_stok"
                           value="{{ old('total_stok', 0) }}" min="0"
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
                <div class="sm:col-span-6">
                    <label for="create_stok_tersedia" class="block text-xs font-semibold text-slate-700 mb-1">
                        Stok Tersedia Awal <span class="font-normal text-slate-400">(Opsional)</span>
                    </label>
                    <input type="number" id="create_stok_tersedia" name="stok_tersedia"
                           value="{{ old('stok_tersedia', 0) }}" min="0"
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>

                <div class="sm:col-span-12">
                    <label for="create_sinopsis" class="block text-xs font-semibold text-slate-700 mb-1">
                        Sinopsis (Opsional)
                    </label>
                    <textarea id="create_sinopsis" name="sinopsis" rows="2" placeholder="Ringkasan singkat buku..."
                              class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">{{ old('sinopsis') }}</textarea>
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-1">
                <button type="button" onclick="closeCreateModal()"
                        class="rounded-lg border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-medium px-3.5 py-1.5 transition cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        class="rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-xs font-semibold px-4 py-1.5 transition cursor-pointer">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Buku -->
<div id="editModal"
     style="background-color: rgba(15, 23, 42, 0.55);"
     class="fixed inset-0 z-50 hidden items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-xl border border-slate-200 shadow-xl w-full max-w-2xl overflow-hidden my-auto">
        <div class="px-4 py-2.5 border-b border-slate-200 flex items-center justify-between">
            <h4 class="font-bold text-slate-900 text-sm">Edit Buku</h4>
            <button type="button" onclick="closeEditModal()" class="text-slate-400 hover:text-slate-700 text-xl leading-none cursor-pointer">&times;</button>
        </div>
        <form id="editForm" method="POST" enctype="multipart/form-data" class="px-4 py-3 space-y-3">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                <div class="sm:col-span-8">
                    <label for="edit_judul" class="block text-xs font-semibold text-slate-700 mb-1">
                        Judul Buku
                    </label>
                    <input type="text" id="edit_judul" name="judul" maxlength="255" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
                <div class="sm:col-span-4">
                    <label for="edit_isbn" class="block text-xs font-semibold text-slate-700 mb-1">
                        ISBN (Maks. 13 Karakter)
                    </label>
                    <input type="text" id="edit_isbn" name="isbn" maxlength="13" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>

                <div class="sm:col-span-6">
                    <label for="edit_publisher_id" class="block text-xs font-semibold text-slate-700 mb-1">
                        Penerbit
                    </label>
                    <select id="edit_publisher_id" name="publisher_id" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                        @foreach ($publishers as $pub)
                            <option value="{{ $pub->id }}">
                                {{ $pub->nama_penerbit ?? 'Penerbit #' . $pub->id }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-3">
                    <label for="edit_tahun_terbit" class="block text-xs font-semibold text-slate-700 mb-1">
                        Tahun Terbit
                    </label>
                    <input type="number" id="edit_tahun_terbit" name="tahun_terbit" min="1901" max="{{ date('Y') }}" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
                <div class="sm:col-span-3">
                    <label for="edit_jumlah_halaman" class="block text-xs font-semibold text-slate-700 mb-1">
                        Jumlah Halaman
                    </label>
                    <input type="number" id="edit_jumlah_halaman" name="jumlah_halaman" min="1" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>

                @if (!empty($authors) && count($authors) > 0)
                <div class="sm:col-span-6">
                    <label for="edit_author_ids" class="block text-xs font-semibold text-slate-700 mb-1">
                        Penulis <span class="font-normal text-slate-400">(Opsional)</span>
                    </label>
                    <select id="edit_author_ids" name="author_ids[]" multiple size="3"
                            class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                        @foreach ($authors as $author)
                            <option value="{{ $author->id }}">{{ $author->nama_penulis }}</option>
                        @endforeach
                    </select>
                </div>
                @endif

                @if (!empty($categories) && count($categories) > 0)
                <div class="sm:col-span-6">
                    <label for="edit_category_ids" class="block text-xs font-semibold text-slate-700 mb-1">
                        Kategori <span class="font-normal text-slate-400">(Opsional)</span>
                    </label>
                    <select id="edit_category_ids" name="category_ids[]" multiple size="3"
                            class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
                @endif

                <div class="sm:col-span-4">
                    <label for="edit_edisi" class="block text-xs font-semibold text-slate-700 mb-1">
                        Edisi (Opsional)
                    </label>
                    <input type="text" id="edit_edisi" name="edisi" maxlength="100"
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
                <div class="sm:col-span-4">
                    <label for="edit_bahasa" class="block text-xs font-semibold text-slate-700 mb-1">
                        Bahasa (Opsional)
                    </label>
                    <input type="text" id="edit_bahasa" name="bahasa" maxlength="50"
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
                <div class="sm:col-span-4">
                    <label for="edit_cover_image" class="block text-xs font-semibold text-slate-700 mb-1">
                        Ganti Cover (Opsional)
                    </label>
                    <input type="file" id="edit_cover_image" name="cover_image" accept="image/*"
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 file:mr-2.5 file:rounded-md file:border-0 file:bg-slate-100 file:px-2 file:py-1 file:text-xs file:font-semibold file:text-slate-700 hover:file:bg-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>

                <div class="sm:col-span-6">
                    <label for="edit_total_stok" class="block text-xs font-semibold text-slate-700 mb-1">
                        Total Stok
                    </label>
                    <input type="number" id="edit_total_stok" name="total_stok" min="0"
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
                <div class="sm:col-span-6">
                    <label for="edit_stok_tersedia" class="block text-xs font-semibold text-slate-700 mb-1">
                        Stok Tersedia
                    </label>
                    <input type="number" id="edit_stok_tersedia" name="stok_tersedia" min="0"
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>

                <div class="sm:col-span-12">
                    <label for="edit_sinopsis" class="block text-xs font-semibold text-slate-700 mb-1">
                        Sinopsis (Opsional)
                    </label>
                    <textarea id="edit_sinopsis" name="sinopsis" rows="2"
                              class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600"></textarea>
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-1">
                <button type="button" onclick="closeEditModal()"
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

    const createModal = document.getElementById('createModal');
    const editModal = document.getElementById('editModal');
    const editForm = document.getElementById('editForm');
    const updateUrlTemplate = "{{ route('admin.books.update', ':id') }}";

    function setSelectedOptions(selectId, ids) {
        const select = document.getElementById(selectId);
        if (!select) return;
        const idSet = new Set((ids || []).map((v) => String(v)));
        Array.from(select.options).forEach((opt) => {
            opt.selected = idSet.has(String(opt.value));
        });
    }

    function openCreateModal() {
        createModal.classList.remove('hidden');
        createModal.classList.add('flex');
        document.getElementById('create_judul')?.focus();
    }

    function closeCreateModal() {
        createModal.classList.add('hidden');
        createModal.classList.remove('flex');
    }

    function openEditModal(book) {
        editForm.action = updateUrlTemplate.replace(':id', book.id);
        document.getElementById('edit_judul').value = book.judul ?? '';
        document.getElementById('edit_isbn').value = book.isbn ?? '';
        document.getElementById('edit_publisher_id').value = book.publisher_id ?? '';
        document.getElementById('edit_tahun_terbit').value = book.tahun_terbit ?? '';
        document.getElementById('edit_jumlah_halaman').value = book.jumlah_halaman ?? '';
        document.getElementById('edit_edisi').value = book.edisi ?? '';
        document.getElementById('edit_bahasa').value = book.bahasa ?? '';
        document.getElementById('edit_total_stok').value = book.total_stok ?? 0;
        document.getElementById('edit_stok_tersedia').value = book.stok_tersedia ?? 0;
        document.getElementById('edit_sinopsis').value = book.sinopsis ?? '';
        document.getElementById('edit_cover_image').value = '';

        setSelectedOptions('edit_author_ids', book.author_ids);
        setSelectedOptions('edit_category_ids', book.category_ids);

        editModal.classList.remove('hidden');
        editModal.classList.add('flex');
        document.getElementById('edit_judul')?.focus();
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

    @if ($errors->any() && (old('judul') !== null || old('isbn') !== null))
        document.addEventListener('DOMContentLoaded', () => openCreateModal());
    @endif
</script>
@endpush