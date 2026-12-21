@extends('layouts.app')

@section('title', 'Tambah Buku - Perpustakaan Digital')
@section('header', 'Tambah Buku')

@section('content')
<div class="bg-white rounded-xl border border-slate-200/90 overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h3 class="text-lg font-bold text-slate-900">Tambah Buku Baru</h3>
            <p class="text-sm text-slate-500 mt-0.5">Isi detail buku, relasi penulis/kategori, stok awal, dan sampul buku.</p>
        </div>
        <a href="{{ route('admin.books.index') }}"
           class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold px-4 py-2 transition shrink-0">
            &larr; Kembali ke Data Buku
        </a>
    </div>

    <form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data" class="p-5 space-y-5">
        @csrf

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
                    <button type="button" id="clearCreateCoverBtn" onclick="clearCreateCover()"
                            class="hidden w-7 h-7 rounded-md bg-rose-600 hover:bg-rose-700 text-white text-sm font-bold inline-flex items-center justify-center transition cursor-pointer"
                            title="Hapus Cover">
                        &times;
                    </button>
                </div>

                <div class="p-4 flex flex-col items-center">
                    <div class="w-full max-w-[210px] aspect-[3/4] rounded-lg border border-slate-200 bg-slate-50 overflow-hidden flex items-center justify-center text-center p-3">
                        <img id="createCoverPreview" src="" alt="Preview Cover Buku"
                             class="hidden w-full h-full object-cover">
                        <div id="createCoverPlaceholder" class="space-y-1">
                            <p class="text-xs font-semibold text-slate-600">Cover Buku</p>
                            <p class="text-[11px] text-slate-400">Belum ada gambar dipilih</p>
                        </div>
                    </div>

                    <div class="mt-4 text-center">
                        <input type="file" id="create_cover_image" name="cover_image"
                               accept="image/png,image/jpeg,image/webp"
                               onchange="previewCreateCover(this)" class="hidden">
                        <button type="button" onclick="document.getElementById('create_cover_image')?.click()"
                                class="inline-flex items-center justify-center gap-1.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-800 text-xs font-semibold px-4 py-2 transition cursor-pointer">
                            <span>&uarr; Pilih Cover</span>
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
                        <label for="create_judul" class="block text-xs font-semibold text-slate-700 mb-1">
                            Judul Buku <span class="text-rose-600">*</span>
                        </label>
                        <input type="text" id="create_judul" name="judul"
                               value="{{ old('judul') }}" maxlength="255" required
                               placeholder="Masukkan judul buku"
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                    </div>

                    <div class="sm:col-span-4">
                        <label for="create_isbn" class="block text-xs font-semibold text-slate-700 mb-1">
                            ISBN (Maks. 13 Karakter) <span class="text-rose-600">*</span>
                        </label>
                        <input type="text" id="create_isbn" name="isbn"
                               value="{{ old('isbn') }}" maxlength="13" required
                               placeholder="9781234567890"
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                    </div>

                    <div class="sm:col-span-6">
                        <label for="create_publisher_id" class="block text-xs font-semibold text-slate-700 mb-1">
                            Penerbit <span class="text-rose-600">*</span>
                        </label>
                        <select id="create_publisher_id" name="publisher_id" required
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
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
                            Tahun Terbit <span class="text-rose-600">*</span>
                        </label>
                        <input type="number" id="create_tahun_terbit" name="tahun_terbit"
                               value="{{ old('tahun_terbit', date('Y')) }}" min="1901" max="{{ date('Y') }}" required
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                    </div>

                    <div class="sm:col-span-3">
                        <label for="create_jumlah_halaman" class="block text-xs font-semibold text-slate-700 mb-1">
                            Jumlah Halaman <span class="text-rose-600">*</span>
                        </label>
                        <input type="number" id="create_jumlah_halaman" name="jumlah_halaman"
                               value="{{ old('jumlah_halaman') }}" min="1" required placeholder="150"
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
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

                    <div class="sm:col-span-6">
                        <label for="create_edisi" class="block text-xs font-semibold text-slate-700 mb-1">
                            Edisi <span class="font-normal text-slate-400">(Opsional)</span>
                        </label>
                        <input type="text" id="create_edisi" name="edisi"
                               value="{{ old('edisi') }}" maxlength="100" placeholder="Cetakan ke-1"
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                    </div>

                    <div class="sm:col-span-6">
                        <label for="create_bahasa" class="block text-xs font-semibold text-slate-700 mb-1">
                            Bahasa <span class="font-normal text-slate-400">(Opsional)</span>
                        </label>
                        <input type="text" id="create_bahasa" name="bahasa"
                               value="{{ old('bahasa', 'Indonesia') }}" maxlength="50" placeholder="Indonesia"
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                    </div>

                    <div class="sm:col-span-6">
                        <label for="create_total_stok" class="block text-xs font-semibold text-slate-700 mb-1">
                            Total Stok Awal <span class="font-normal text-slate-400">(Opsional)</span>
                        </label>
                        <input type="number" id="create_total_stok" name="total_stok"
                               value="{{ old('total_stok', 0) }}" min="0"
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                    </div>

                    <div class="sm:col-span-6">
                        <label for="create_stok_tersedia" class="block text-xs font-semibold text-slate-700 mb-1">
                            Stok Tersedia Awal <span class="font-normal text-slate-400">(Opsional)</span>
                        </label>
                        <input type="number" id="create_stok_tersedia" name="stok_tersedia"
                               value="{{ old('stok_tersedia', 0) }}" min="0"
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                    </div>

                    <div class="sm:col-span-12">
                        <label for="create_sinopsis" class="block text-xs font-semibold text-slate-700 mb-1">
                            Sinopsis <span class="font-normal text-slate-400">(Opsional)</span>
                        </label>
                        <textarea id="create_sinopsis" name="sinopsis" rows="3" placeholder="Ringkasan singkat buku..."
                                  class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">{{ old('sinopsis') }}</textarea>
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