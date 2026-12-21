@extends('layouts.app')

@section('title', 'Edit Buku - Perpustakaan Digital')
@section('header', 'Edit Buku')

@section('content')
@php
    $currentCoverUrl = $book->cover_image ? asset('storage/' . $book->cover_image) : null;
    $selectedAuthors = collect(old('author_ids', $book->authors?->pluck('id')->all() ?? []))->map(fn ($v) => (string) $v);
    $selectedCategories = collect(old('category_ids', $book->categories?->pluck('id')->all() ?? []))->map(fn ($v) => (string) $v);
@endphp

<div class="bg-white rounded-xl border border-slate-200/90 overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h3 class="text-lg font-bold text-slate-900">Edit Buku</h3>
            <p class="text-sm text-slate-500 mt-0.5">Perbarui informasi buku, relasi, stok, atau sampul buku.</p>
        </div>
        <a href="{{ route('admin.books.index') }}"
           class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold px-4 py-2 transition shrink-0">
            &larr; Kembali ke Data Buku
        </a>
    </div>

    <form action="{{ route('admin.books.update', $book->id) }}" method="POST" enctype="multipart/form-data" class="p-5 space-y-5">
        @csrf
        @method('PUT')

        @if ($errors->any())
        <div class="rounded-lg bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-xs">
            <p class="font-semibold mb-1">Periksa kembali inputan Anda:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
            <!-- Kolom Kiri: Cover Buku -->
            <div class="lg:col-span-4 rounded-xl border border-slate-200 bg-white overflow-hidden">
                <div class="px-4 py-3 border-b border-slate-200 flex items-center justify-between">
                    <span class="text-sm font-bold text-slate-800">Cover Buku</span>
                    <button type="button" id="clearEditCoverBtn" onclick="clearEditCover()"
                            class="{{ $currentCoverUrl ? '' : 'hidden' }} w-7 h-7 rounded-md bg-rose-600 hover:bg-rose-700 text-white text-sm font-bold inline-flex items-center justify-center transition cursor-pointer"
                            title="Hapus Pilihan Cover Baru">
                        &times;
                    </button>
                </div>

                <div class="p-4 flex flex-col items-center">
                    <div class="w-full max-w-[210px] aspect-[3/4] rounded-lg border border-slate-200 bg-slate-50 overflow-hidden flex items-center justify-center text-center p-3">
                        <img id="editCoverPreview"
                             src="{{ $currentCoverUrl ?? '' }}"
                             alt="Preview Cover {{ $book->judul }}"
                             class="{{ $currentCoverUrl ? '' : 'hidden' }} w-full h-full object-cover">
                        <div id="editCoverPlaceholder" class="{{ $currentCoverUrl ? 'hidden' : '' }} space-y-1">
                            <p class="text-xs font-semibold text-slate-600">Cover Buku</p>
                            <p class="text-[11px] text-slate-400">Belum ada gambar dipilih</p>
                        </div>
                    </div>

                    <div class="mt-4 text-center">
                        <input type="file" id="edit_cover_image" name="cover_image"
                               accept="image/png,image/jpeg,image/webp"
                               onchange="previewEditCover(this)" class="hidden">
                        <button type="button" onclick="document.getElementById('edit_cover_image')?.click()"
                                class="inline-flex items-center justify-center gap-1.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-800 text-xs font-semibold px-4 py-2 transition cursor-pointer">
                            <span>&uarr; Ganti Cover</span>
                        </button>
                        <p class="text-[11px] text-slate-400 mt-1.5">JPG, PNG, maksimal 2 MB</p>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Informasi Buku -->
            <div class="lg:col-span-8 rounded-xl border border-slate-200 p-4 space-y-4">
                <div class="text-sm font-bold text-slate-800 border-b border-slate-100 pb-2">
                    Informasi Buku
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3.5">
                    <div class="sm:col-span-8">
                        <label for="edit_judul" class="block text-xs font-semibold text-slate-700 mb-1">
                            Judul Buku <span class="text-rose-600">*</span>
                        </label>
                        <input type="text" id="edit_judul" name="judul"
                               value="{{ old('judul', $book->judul) }}" maxlength="255" required
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                    </div>

                    <div class="sm:col-span-4">
                        <label for="edit_isbn" class="block text-xs font-semibold text-slate-700 mb-1">
                            ISBN (Maks. 13 Karakter) <span class="text-rose-600">*</span>
                        </label>
                        <input type="text" id="edit_isbn" name="isbn"
                               value="{{ old('isbn', $book->isbn) }}" maxlength="13" required
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                    </div>

                    <div class="sm:col-span-6">
                        <label for="edit_publisher_id" class="block text-xs font-semibold text-slate-700 mb-1">
                            Penerbit <span class="text-rose-600">*</span>
                        </label>
                        <select id="edit_publisher_id" name="publisher_id" required
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                            @foreach ($publishers as $pub)
                            <option value="{{ $pub->id }}" {{ old('publisher_id', $book->publisher_id) == $pub->id ? 'selected' : '' }}>
                                {{ $pub->nama_penerbit ?? 'Penerbit #' . $pub->id }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="sm:col-span-3">
                        <label for="edit_tahun_terbit" class="block text-xs font-semibold text-slate-700 mb-1">
                            Tahun Terbit <span class="text-rose-600">*</span>
                        </label>
                        <input type="number" id="edit_tahun_terbit" name="tahun_terbit"
                               value="{{ old('tahun_terbit', $book->tahun_terbit) }}" min="1901" max="{{ date('Y') }}" required
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                    </div>

                    <div class="sm:col-span-3">
                        <label for="edit_jumlah_halaman" class="block text-xs font-semibold text-slate-700 mb-1">
                            Jumlah Halaman <span class="text-rose-600">*</span>
                        </label>
                        <input type="number" id="edit_jumlah_halaman" name="jumlah_halaman"
                               value="{{ old('jumlah_halaman', $book->jumlah_halaman) }}" min="1" required
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                    </div>

                    @if (!empty($authors) && count($authors) > 0)
                    <div class="sm:col-span-6">
                        <label for="edit_author_ids" class="block text-xs font-semibold text-slate-700 mb-1">
                            Penulis <span class="font-normal text-slate-400">(Opsional)</span>
                        </label>
                        <select id="edit_author_ids" name="author_ids[]" multiple size="3"
                                class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                            @foreach ($authors as $author)
                            <option value="{{ $author->id }}" {{ $selectedAuthors->contains((string) $author->id) ? 'selected' : '' }}>
                                {{ $author->nama_penulis }}
                            </option>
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
                            <option value="{{ $category->id }}" {{ $selectedCategories->contains((string) $category->id) ? 'selected' : '' }}>
                                {{ $category->nama_kategori }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    @endif

                    <div class="sm:col-span-6">
                        <label for="edit_edisi" class="block text-xs font-semibold text-slate-700 mb-1">
                            Edisi <span class="font-normal text-slate-400">(Opsional)</span>
                        </label>
                        <input type="text" id="edit_edisi" name="edisi"
                               value="{{ old('edisi', $book->edisi) }}" maxlength="100"
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                    </div>

                    <div class="sm:col-span-6">
                        <label for="edit_bahasa" class="block text-xs font-semibold text-slate-700 mb-1">
                            Bahasa <span class="font-normal text-slate-400">(Opsional)</span>
                        </label>
                        <input type="text" id="edit_bahasa" name="bahasa"
                               value="{{ old('bahasa', $book->bahasa) }}" maxlength="50"
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                    </div>

                    <div class="sm:col-span-6">
                        <label for="edit_total_stok" class="block text-xs font-semibold text-slate-700 mb-1">
                            Total Stok
                        </label>
                        <input type="number" id="edit_total_stok" name="total_stok"
                               value="{{ old('total_stok', $book->total_stok ?? 0) }}" min="0"
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                    </div>

                    <div class="sm:col-span-6">
                        <label for="edit_stok_tersedia" class="block text-xs font-semibold text-slate-700 mb-1">
                            Stok Tersedia
                        </label>
                        <input type="number" id="edit_stok_tersedia" name="stok_tersedia"
                               value="{{ old('stok_tersedia', $book->stok_tersedia ?? 0) }}" min="0"
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                    </div>

                    <div class="sm:col-span-12">
                        <label for="edit_sinopsis" class="block text-xs font-semibold text-slate-700 mb-1">
                            Sinopsis <span class="font-normal text-slate-400">(Opsional)</span>
                        </label>
                        <textarea id="edit_sinopsis" name="sinopsis" rows="3"
                                  class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">{{ old('sinopsis', $book->sinopsis) }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-100">
            <a href="{{ route('admin.books.index') }}"
               class="rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold px-4 py-2 transition">
                Batal
            </a>
            <button type="submit"
                    class="rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-xs font-semibold px-5 py-2 transition cursor-pointer">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const initialEditCoverUrl = @json($currentCoverUrl);

    function previewEditCover(input) {
        const preview = document.getElementById('editCoverPreview');
        const placeholder = document.getElementById('editCoverPlaceholder');
        const clearBtn = document.getElementById('clearEditCoverBtn');
        const file = input?.files?.[0];

        if (!file) {
            clearEditCover();
            return;
        }

        const reader = new FileReader();
        reader.onload = (e) => {
            if (preview) {
                preview.src = e.target?.result || '';
                preview.classList.remove('hidden');
            }
            placeholder?.classList.add('hidden');
            clearBtn?.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }

    function clearEditCover() {
        const input = document.getElementById('edit_cover_image');
        const preview = document.getElementById('editCoverPreview');
        const placeholder = document.getElementById('editCoverPlaceholder');
        const clearBtn = document.getElementById('clearEditCoverBtn');

        if (input) input.value = '';

        if (initialEditCoverUrl) {
            if (preview) {
                preview.src = initialEditCoverUrl;
                preview.classList.remove('hidden');
            }
            placeholder?.classList.add('hidden');
            clearBtn?.classList.remove('hidden');
        } else {
            if (preview) {
                preview.src = '';
                preview.classList.add('hidden');
            }
            placeholder?.classList.remove('hidden');
            clearBtn?.classList.add('hidden');
        }
    }
</script>
@endpush