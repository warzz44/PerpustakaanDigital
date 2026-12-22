@extends('layouts.app')

@section('title', 'Tambah Buku - Perpustakaan Digital')
@section('header', 'Tambah Buku')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
    <!-- Header Form -->
    <div class="relative overflow-hidden px-5 py-4 bg-gradient-to-r from-blue-700 via-blue-800 to-indigo-950 text-white flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h3 class="text-lg font-extrabold tracking-tight">Tambah Buku Baru</h3>
            <p class="text-xs sm:text-sm text-blue-100/90 mt-0.5">Isi detail buku, relasi penulis/kategori, stok awal, dan sampul buku.</p>
        </div>
        <a href="{{ route('admin.books.index') }}"
           class="inline-flex items-center justify-center rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white text-xs font-semibold px-4 py-2 transition shrink-0">
            &larr; Kembali ke Data Buku
        </a>
    </div>

    <form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data" class="p-5 space-y-5">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
            <!-- Kolom Kiri: Cover Buku -->
            <div class="lg:col-span-4 rounded-2xl border border-slate-200 bg-white overflow-hidden">
                <div class="px-4 py-3 border-b border-slate-200 bg-slate-50/70 flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-700">Cover Buku</span>
                    <button type="button" id="clearCreateCoverBtn" onclick="clearCreateCover()"
                            class="hidden w-7 h-7 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-sm font-bold inline-flex items-center justify-center transition cursor-pointer"
                            title="Hapus Cover">
                        &times;
                    </button>
                </div>

                <div class="p-4 flex flex-col items-center">
                    <div class="w-full max-w-[210px] aspect-[3/4] rounded-xl border border-slate-200 bg-slate-50 overflow-hidden flex items-center justify-center text-center p-3">
                        <img id="createCoverPreview" src="" alt="Preview Cover Buku"
                             class="hidden w-full h-full object-cover">
                        <div id="createCoverPlaceholder" class="space-y-1">
                            <p class="text-xs font-semibold text-slate-600">Cover Buku</p>
                            <p class="text-[11px] text-slate-400">Belum ada gambar dipilih</p>
                        </div>
                    </div>

                    <div class="mt-4 text-center w-full">
                        <input type="file" id="create_cover_image" name="cover_image"
                               accept="image/png,image/jpeg,image/webp"
                               onchange="previewCreateCover(this)" class="hidden">
                        <button type="button" onclick="document.getElementById('create_cover_image')?.click()"
                                class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-800 text-xs font-semibold px-4 py-2 transition cursor-pointer">
                            <span>&uarr; Pilih Cover</span>
                        </button>
                        <p class="text-[11px] text-slate-400 mt-1.5">JPG, PNG, WEBP, maksimal 2 MB</p>

                        @error('cover_image')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Informasi Buku -->
            <div class="lg:col-span-8 rounded-2xl border border-slate-200 p-4 sm:p-5 space-y-4">
                <div class="text-xs font-bold uppercase tracking-wider text-slate-600 border-b border-slate-100 pb-2.5">
                    Informasi Buku
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3.5">
                    <div class="sm:col-span-8">
                        <label for="create_judul" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Judul Buku <span class="text-rose-600">*</span>
                        </label>
                        <input type="text" id="create_judul" name="judul"
                               value="{{ old('judul') }}" maxlength="255"
                               placeholder="Masukkan judul buku"
                               class="w-full rounded-xl border {{ $errors->has('judul') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-blue-600 focus:ring-blue-600/20' }} px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 transition">
                        @error('judul')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-4">
                        <label for="create_isbn" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            ISBN (Maks. 13) <span class="font-normal lowercase text-slate-400">(opsional)</span>
                        </label>
                        <input type="text" id="create_isbn" name="isbn"
                               value="{{ old('isbn') }}" maxlength="13"
                               placeholder="Boleh dikosongkan"
                               class="w-full rounded-xl border {{ $errors->has('isbn') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-blue-600 focus:ring-blue-600/20' }} px-3 py-2 text-sm font-mono text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 transition">
                        @error('isbn')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-6">
                        <label for="create_publisher_id" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Penerbit <span class="font-normal lowercase text-slate-400">(opsional)</span>
                        </label>
                        <select id="create_publisher_id" name="publisher_id"
                                class="w-full rounded-xl border {{ $errors->has('publisher_id') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-blue-600 focus:ring-blue-600/20' }} px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 transition">
                            <option value="">-- Pilih Penerbit (Opsional) --</option>
                            @foreach ($publishers as $pub)
                            <option value="{{ $pub->id }}" {{ old('publisher_id') == $pub->id ? 'selected' : '' }}>
                                {{ $pub->nama_penerbit ?? 'Penerbit #' . $pub->id }}
                            </option>
                            @endforeach
                        </select>
                        @error('publisher_id')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-3">
                        <label for="create_tahun_terbit" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Tahun Terbit <span class="text-rose-600">*</span>
                        </label>
                        <input type="number" id="create_tahun_terbit" name="tahun_terbit"
                               value="{{ old('tahun_terbit', date('Y')) }}" min="1901" max="{{ date('Y') }}"
                               class="w-full rounded-xl border {{ $errors->has('tahun_terbit') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-blue-600 focus:ring-blue-600/20' }} px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 transition">
                        @error('tahun_terbit')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-3">
                        <label for="create_jumlah_halaman" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Halaman <span class="text-rose-600">*</span>
                        </label>
                        <input type="number" id="create_jumlah_halaman" name="jumlah_halaman"
                               value="{{ old('jumlah_halaman') }}" min="1" placeholder="150"
                               class="w-full rounded-xl border {{ $errors->has('jumlah_halaman') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-blue-600 focus:ring-blue-600/20' }} px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 transition">
                        @error('jumlah_halaman')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    @if (!empty($authors) && count($authors) > 0)
                    <div class="sm:col-span-6">
                        <label for="create_author_ids" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Penulis <span class="text-rose-600">*</span>
                        </label>
                        <select id="create_author_ids" name="author_ids[]" multiple size="3"
                                class="w-full rounded-xl border {{ $errors->has('author_ids') || $errors->has('author_ids.*') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-blue-600 focus:ring-blue-600/20' }} px-3 py-1.5 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 transition">
                            @foreach ($authors as $author)
                            <option value="{{ $author->id }}" {{ collect(old('author_ids', []))->contains($author->id) ? 'selected' : '' }}>
                                {{ $author->nama_penulis }}
                            </option>
                            @endforeach
                        </select>
                        @error('author_ids')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                        @error('author_ids.*')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                    @endif

                    @if (!empty($categories) && count($categories) > 0)
                    <div class="sm:col-span-6">
                        <label for="create_category_ids" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Kategori <span class="text-rose-600">*</span>
                        </label>
                        <select id="create_category_ids" name="category_ids[]" multiple size="3"
                                class="w-full rounded-xl border {{ $errors->has('category_ids') || $errors->has('category_ids.*') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-blue-600 focus:ring-blue-600/20' }} px-3 py-1.5 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 transition">
                            @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ collect(old('category_ids', []))->contains($category->id) ? 'selected' : '' }}>
                                {{ $category->nama_kategori }}
                            </option>
                            @endforeach
                        </select>
                        @error('category_ids')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                        @error('category_ids.*')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                    @endif

                    <div class="sm:col-span-6">
                        <label for="create_edisi" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Edisi <span class="font-normal lowercase text-slate-400">(opsional)</span>
                        </label>
                        <input type="text" id="create_edisi" name="edisi"
                               value="{{ old('edisi') }}" maxlength="100" placeholder="Cetakan ke-1"
                               class="w-full rounded-xl border {{ $errors->has('edisi') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-blue-600 focus:ring-blue-600/20' }} px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 transition">
                        @error('edisi')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-6">
                        <label for="create_bahasa" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Bahasa <span class="font-normal lowercase text-slate-400">(opsional)</span>
                        </label>
                        <input type="text" id="create_bahasa" name="bahasa"
                               value="{{ old('bahasa', 'Indonesia') }}" maxlength="50" placeholder="Indonesia"
                               class="w-full rounded-xl border {{ $errors->has('bahasa') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-blue-600 focus:ring-blue-600/20' }} px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 transition">
                        @error('bahasa')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-6">
                        <label for="create_total_stok" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Total Stok Awal <span class="font-normal lowercase text-slate-400">(opsional)</span>
                        </label>
                        <input type="number" id="create_total_stok" name="total_stok"
                               value="{{ old('total_stok', 0) }}" min="0"
                               class="w-full rounded-xl border {{ $errors->has('total_stok') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-blue-600 focus:ring-blue-600/20' }} px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 transition">
                        @error('total_stok')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-6">
                        <label for="create_stok_tersedia" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Stok Tersedia Awal <span class="font-normal lowercase text-slate-400">(opsional)</span>
                        </label>
                        <input type="number" id="create_stok_tersedia" name="stok_tersedia"
                               value="{{ old('stok_tersedia', 0) }}" min="0"
                               class="w-full rounded-xl border {{ $errors->has('stok_tersedia') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-blue-600 focus:ring-blue-600/20' }} px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 transition">
                        @error('stok_tersedia')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-12">
                        <label for="create_sinopsis" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Sinopsis <span class="font-normal lowercase text-slate-400">(opsional)</span>
                        </label>
                        <textarea id="create_sinopsis" name="sinopsis" rows="3" placeholder="Ringkasan singkat buku..."
                                  class="w-full rounded-xl border {{ $errors->has('sinopsis') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-blue-600 focus:ring-blue-600/20' }} px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 transition">{{ old('sinopsis') }}</textarea>
                        @error('sinopsis')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-100">
            <a href="{{ route('admin.books.index') }}"
               class="rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold px-4 py-2.5 transition">
                Batal
            </a>
            <button type="submit"
                    class="rounded-xl bg-gradient-to-r from-blue-700 to-indigo-900 hover:from-blue-800 hover:to-indigo-950 text-white text-xs font-semibold px-5 py-2.5 shadow-sm transition cursor-pointer">
                Simpan Buku
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    function previewCreateCover(input) {
        const preview = document.getElementById('createCoverPreview');
        const placeholder = document.getElementById('createCoverPlaceholder');
        const clearBtn = document.getElementById('clearCreateCoverBtn');
        const file = input?.files?.[0];

        if (!file) {
            clearCreateCover();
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

    function clearCreateCover() {
        const input = document.getElementById('create_cover_image');
        const preview = document.getElementById('createCoverPreview');
        const placeholder = document.getElementById('createCoverPlaceholder');
        const clearBtn = document.getElementById('clearCreateCoverBtn');

        if (input) input.value = '';
        if (preview) {
            preview.src = '';
            preview.classList.add('hidden');
        }
        placeholder?.classList.remove('hidden');
        clearBtn?.classList.add('hidden');
    }
</script>
@endpush