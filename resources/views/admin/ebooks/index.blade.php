@extends('layouts.app')

@section('title', 'E-Book - Perpustakaan Digital')
@section('header', 'Data E-Book')

@section('content')
<!-- Header Halaman & Tombol Tambah -->
<div class="bg-white rounded-xl border border-slate-200/90 p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h3 class="text-lg font-bold text-slate-900">Manajemen E-Book</h3>
        <p class="text-sm text-slate-500 mt-0.5">Kelola file e-book (PDF, EPUB, MOBI), ukuran file otomatis, dan relasi buku.</p>
    </div>
    <button type="button" onclick="openCreateModal()"
            class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium px-4 py-2.5 transition cursor-pointer shrink-0">
        <span>+ Tambah E-Book</span>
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

<!-- Filter Format File & Buku -->
<div class="bg-white rounded-xl border border-slate-200/90 p-4">
    <form method="GET" action="{{ route('admin.ebooks.index') }}" class="flex flex-col sm:flex-row sm:items-center gap-2.5">
        <label for="filter_format" class="text-xs font-semibold text-slate-700 shrink-0">Filter Format:</label>
        <select id="filter_format" name="format_file"
                class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 sm:w-44">
            <option value="">-- Semua Format --</option>
            <option value="pdf" {{ request('format_file') == 'pdf' ? 'selected' : '' }}>PDF</option>
            <option value="epub" {{ request('format_file') == 'epub' ? 'selected' : '' }}>EPUB</option>
            <option value="mobi" {{ request('format_file') == 'mobi' ? 'selected' : '' }}>MOBI</option>
        </select>

        <label for="filter_buku" class="text-xs font-semibold text-slate-700 shrink-0 sm:ml-2">Buku:</label>
        <select id="filter_buku" name="buku_id"
                class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 sm:w-64">
            <option value="">-- Semua Buku --</option>
            @foreach ($books as $book)
                <option value="{{ $book->id }}" {{ request('buku_id') == $book->id ? 'selected' : '' }}>
                    {{ $book->judul }}
                </option>
            @endforeach
        </select>

        <div class="flex items-center gap-2">
            <button type="submit"
                    class="rounded-lg bg-slate-800 hover:bg-slate-900 text-white text-xs font-medium px-3.5 py-2 transition cursor-pointer">
                Terapkan
            </button>
            @if (request('format_file') || request('buku_id'))
                <a href="{{ route('admin.ebooks.index') }}"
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
        <table id="ebooksTable" class="w-full text-sm text-left">
            <thead class="bg-slate-50/80 text-[11px] uppercase tracking-wider text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3 font-semibold w-14">No</th>
                    <th class="px-4 py-3 font-semibold">Buku Terkait</th>
                    <th class="px-4 py-3 font-semibold">Format</th>
                    <th class="px-4 py-3 font-semibold">Ukuran File</th>
                    <th class="px-4 py-3 font-semibold">File E-Book</th>
                    <th class="px-4 py-3 font-semibold w-40 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($ebooks as $item)
                @php
                    $linkedBook = $item->buku ?? $item->book;
                    $ukuranVal = $item->ukuran_file ?? $item->{'ukuran file'} ?? 0;
                    $payload = [
                        'id' => $item->id,
                        'buku_id' => $item->buku_id,
                        'format_file' => $item->format_file,
                        'ukuran_file' => $ukuranVal,
                        'file_ebooks' => $item->file_ebooks,
                    ];
                @endphp
                <tr class="hover:bg-slate-50/80 transition">
                    <td class="px-4 py-3.5 text-slate-500">
                        {{ $loop->iteration }}
                    </td>
                    <td class="px-4 py-3.5">
                        @if ($linkedBook)
                            <div class="flex items-center gap-3">
                                @if ($linkedBook->cover_image)
                                    <img src="{{ asset('storage/' . $linkedBook->cover_image) }}"
                                         alt="Cover {{ $linkedBook->judul }}"
                                         class="w-10 h-14 object-cover rounded-lg border border-slate-200 shrink-0">
                                @else
                                    <div class="w-10 h-14 rounded-lg border border-slate-200 bg-slate-100 flex items-center justify-center text-[10px] font-medium text-slate-500 text-center px-1 shrink-0">
                                        No Cover
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <div class="font-semibold text-slate-900">{{ $linkedBook->judul }}</div>
                                    @if ($linkedBook->isbn)
                                        <div class="font-mono text-xs text-slate-500 mt-0.5">ISBN: {{ $linkedBook->isbn }}</div>
                                    @endif
                                </div>
                            </div>
                        @else
                            <span class="text-slate-400 italic">Tidak terkait buku</span>
                        @endif
                    </td>
                    <td class="px-4 py-3.5">
                        <span class="inline-flex items-center rounded-md bg-sky-50 border border-sky-200 text-sky-700 text-xs font-semibold uppercase px-2.5 py-0.5">
                            {{ $item->format_file }}
                        </span>
                    </td>
                    <td class="px-4 py-3.5 text-slate-700 font-medium whitespace-nowrap">
                        {{ number_format((float) $ukuranVal, 2, ',', '.') }} MB
                    </td>
                    <td class="px-4 py-3.5 whitespace-nowrap">
                        @if ($item->file_ebooks)
                            <a href="{{ asset('storage/' . $item->file_ebooks) }}" target="_blank"
                               class="inline-flex items-center gap-1 rounded-md bg-indigo-50 border border-indigo-200 hover:bg-indigo-100 text-indigo-700 text-xs font-semibold px-2.5 py-1 transition">
                                Buka File
                            </a>
                        @else
                            <span class="inline-flex items-center rounded-md bg-slate-100 text-slate-500 text-xs px-2.5 py-0.5">
                                Tidak ada file
                            </span>
                        @endif
                    </td>
                    <td class="px-4 py-3.5 text-right space-x-1.5 whitespace-nowrap">
                        <button type="button"
                                onclick='openEditModal(@json($payload))'
                                class="inline-flex items-center rounded-lg border border-slate-200 bg-white hover:bg-amber-50 hover:text-amber-700 hover:border-amber-200 text-slate-700 text-xs font-medium px-3 py-1.5 transition cursor-pointer">
                            Edit
                        </button>
                        <form action="{{ route('admin.ebooks.destroy', $item->id) }}" method="POST"
                              class="inline form-delete" data-name="{{ $linkedBook->judul ?? ('E-Book #' . $item->id) }}">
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
<!-- Modal Tambah E-Book -->
<div id="createModal"
     style="background-color: rgba(15, 23, 42, 0.55);"
     class="fixed inset-0 z-50 hidden items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-xl border border-slate-200 shadow-xl w-full max-w-lg overflow-hidden my-auto">
        <div class="px-4 py-2.5 border-b border-slate-200 flex items-center justify-between">
            <h4 class="font-bold text-slate-900 text-sm">Tambah E-Book</h4>
            <button type="button" onclick="closeCreateModal()" class="text-slate-400 hover:text-slate-700 text-xl leading-none cursor-pointer">&times;</button>
        </div>
        <form action="{{ route('admin.ebooks.store') }}" method="POST" enctype="multipart/form-data" class="px-4 py-3 space-y-3">
            @csrf
            <div>
                <label for="create_buku_id" class="block text-xs font-semibold text-slate-700 mb-1">
                    Buku Terkait (Opsional)
                </label>
                <select id="create_buku_id" name="buku_id"
                        class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                    <option value="">-- Tidak Terkait Buku --</option>
                    @foreach ($books as $book)
                        <option value="{{ $book->id }}"
                                data-cover="{{ $book->cover_image ? asset('storage/' . $book->cover_image) : '' }}"
                                data-judul="{{ $book->judul }}"
                                data-isbn="{{ $book->isbn }}"
                                {{ old('buku_id') == $book->id ? 'selected' : '' }}>
                            {{ $book->judul }}
                        </option>
                    @endforeach
                </select>

                <!-- Preview Cover & Judul Buku Terpilih -->
                <div id="create_book_preview" class="hidden mt-2 p-2.5 rounded-lg border border-slate-200 bg-slate-50/70 flex items-center gap-3">
                    <img id="create_book_cover" src="" alt="Cover Buku" class="hidden w-10 h-14 object-cover rounded-md border border-slate-200 shrink-0">
                    <div id="create_book_nocover" class="hidden w-10 h-14 rounded-md border border-slate-200 bg-slate-100 items-center justify-center text-[10px] font-medium text-slate-500 text-center px-1 shrink-0">
                        No Cover
                    </div>
                    <div class="min-w-0">
                        <div id="create_book_title" class="text-xs font-semibold text-slate-900 truncate"></div>
                        <div id="create_book_isbn" class="font-mono text-[11px] text-slate-500 mt-0.5"></div>
                    </div>
                </div>
            </div>

            <div>
                <label for="create_file_ebooks" class="block text-xs font-semibold text-slate-700 mb-1">
                    File E-Book (PDF / EPUB / MOBI, Maks. 50 MB)
                </label>
                <input type="file" id="create_file_ebooks" name="file_ebooks" accept=".pdf,.epub,.mobi" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 file:mr-3 file:rounded-md file:border-0 file:bg-blue-50 file:px-2.5 file:py-1 file:text-xs file:font-semibold file:text-blue-700 hover:file:bg-blue-100 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                <p id="create_file_meta" class="text-xs text-slate-500 mt-1.5">
                    Format dan ukuran file akan terdeteksi otomatis saat file dipilih.
                </p>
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

<!-- Modal Edit E-Book -->
<div id="editModal"
     style="background-color: rgba(15, 23, 42, 0.55);"
     class="fixed inset-0 z-50 hidden items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-xl border border-slate-200 shadow-xl w-full max-w-lg overflow-hidden my-auto">
        <div class="px-4 py-2.5 border-b border-slate-200 flex items-center justify-between">
            <h4 class="font-bold text-slate-900 text-sm">Edit E-Book</h4>
            <button type="button" onclick="closeEditModal()" class="text-slate-400 hover:text-slate-700 text-xl leading-none cursor-pointer">&times;</button>
        </div>
        <form id="editForm" method="POST" enctype="multipart/form-data" class="px-4 py-3 space-y-3">
            @csrf
            @method('PUT')
            <div>
                <label for="edit_buku_id" class="block text-xs font-semibold text-slate-700 mb-1">
                    Buku Terkait (Opsional)
                </label>
                <select id="edit_buku_id" name="buku_id"
                        class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                    <option value="">-- Tidak Terkait Buku --</option>
                    @foreach ($books as $book)
                        <option value="{{ $book->id }}"
                                data-cover="{{ $book->cover_image ? asset('storage/' . $book->cover_image) : '' }}"
                                data-judul="{{ $book->judul }}"
                                data-isbn="{{ $book->isbn }}">
                            {{ $book->judul }}
                        </option>
                    @endforeach
                </select>

                <!-- Preview Cover & Judul Buku Terpilih -->
                <div id="edit_book_preview" class="hidden mt-2 p-2.5 rounded-lg border border-slate-200 bg-slate-50/70 flex items-center gap-3">
                    <img id="edit_book_cover" src="" alt="Cover Buku" class="hidden w-10 h-14 object-cover rounded-md border border-slate-200 shrink-0">
                    <div id="edit_book_nocover" class="hidden w-10 h-14 rounded-md border border-slate-200 bg-slate-100 items-center justify-center text-[10px] font-medium text-slate-500 text-center px-1 shrink-0">
                        No Cover
                    </div>
                    <div class="min-w-0">
                        <div id="edit_book_title" class="text-xs font-semibold text-slate-900 truncate"></div>
                        <div id="edit_book_isbn" class="font-mono text-[11px] text-slate-500 mt-0.5"></div>
                    </div>
                </div>
            </div>

            <div>
                <label for="edit_file_ebooks" class="block text-xs font-semibold text-slate-700 mb-1">
                    Ganti File E-Book (Opsional — PDF / EPUB / MOBI, Maks. 50 MB)
                </label>
                <input type="file" id="edit_file_ebooks" name="file_ebooks" accept=".pdf,.epub,.mobi"
                       class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 file:mr-3 file:rounded-md file:border-0 file:bg-blue-50 file:px-2.5 file:py-1 file:text-xs file:font-semibold file:text-blue-700 hover:file:bg-blue-100 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                <p id="edit_file_meta" class="text-xs text-slate-500 mt-1.5">
                    Format dan ukuran file saat ini akan tetap dipakai jika tidak memilih file baru.
                </p>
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
        $('#ebooksTable').DataTable({
            responsive: true,
            pageLength: 10,
            columnDefs: [
                { orderable: false, targets: [0, 4, 5] }
            ],
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ e-book",
                infoEmpty: "Menampilkan 0 e-book",
                infoFiltered: "(disaring dari _MAX_ total e-book)",
                zeroRecords: "Data e-book tidak ditemukan",
                emptyTable: "Belum ada data e-book",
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
            const namaItem = $(this).data('name') || 'e-book ini';

            Swal.fire({
                title: 'Hapus E-Book?',
                html: `Data <strong>${namaItem}</strong> akan dihapus permanen.`,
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
    const updateUrlTemplate = "{{ route('admin.ebooks.update', ':id') }}";

    const createFileInput = document.getElementById('create_file_ebooks');
    const createFileMeta = document.getElementById('create_file_meta');
    const editFileInput = document.getElementById('edit_file_ebooks');
    const editFileMeta = document.getElementById('edit_file_meta');

    let currentEditMetaText = '';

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
    });

    document.getElementById('edit_buku_id')?.addEventListener('change', () => {
        updateBookPreview('edit_buku_id', 'edit');
    });

    function formatFileInfoText(file) {
        if (!file) return '';
        const ext = (file.name.split('.').pop() || '').toUpperCase();
        const sizeMb = (file.size / (1024 * 1024)).toFixed(2);
        return `Terdeteksi otomatis: Format ${ext || '-'} • Ukuran ${sizeMb} MB`;
    }

    createFileInput?.addEventListener('change', () => {
        const file = createFileInput.files?.[0];
        createFileMeta.textContent = file
            ? formatFileInfoText(file)
            : 'Format dan ukuran file akan terdeteksi otomatis saat file dipilih.';
    });

    editFileInput?.addEventListener('change', () => {
        const file = editFileInput.files?.[0];
        editFileMeta.textContent = file
            ? formatFileInfoText(file)
            : currentEditMetaText;
    });

    function openCreateModal() {
        createFileMeta.textContent = 'Format dan ukuran file akan terdeteksi otomatis saat file dipilih.';
        updateBookPreview('create_buku_id', 'create');
        createModal.classList.remove('hidden');
        createModal.classList.add('flex');
        document.getElementById('create_buku_id')?.focus();
    }

    function closeCreateModal() {
        createModal.classList.add('hidden');
        createModal.classList.remove('flex');
    }

    function openEditModal(ebook) {
        editForm.action = updateUrlTemplate.replace(':id', ebook.id);
        document.getElementById('edit_buku_id').value = ebook.buku_id ?? '';
        updateBookPreview('edit_buku_id', 'edit');
        editFileInput.value = '';

        const fmt = (ebook.format_file || '-').toUpperCase();
        const sz = Number(ebook.ukuran_file || 0).toFixed(2);
        currentEditMetaText = `Saat ini: Format ${fmt} • Ukuran ${sz} MB (pilih file baru untuk memperbarui otomatis)`;
        editFileMeta.textContent = currentEditMetaText;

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

    @if ($errors->any())
        document.addEventListener('DOMContentLoaded', () => openCreateModal());
    @endif
</script>
@endpush