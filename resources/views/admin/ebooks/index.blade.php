@extends('layouts.app')

@section('title', 'E-Book - Perpustakaan Digital')
@section('header', 'Data E-Book')

@section('content')
@php
    $totalEbooks = $ebooks->count();
    $totalSizeMb = $ebooks->sum(function ($e) {
        return (float) ($e->ukuran_file ?? $e->{'ukuran file'} ?? 0);
    });
    $pdfCount = $ebooks->filter(fn ($e) => strtolower((string) $e->format_file) === 'pdf')->count();
    $hasFilter = request()->filled('format_file') || request()->filled('buku_id');
@endphp

<!-- Header Halaman & Ringkasan -->
<div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-blue-700 via-blue-800 to-indigo-950 text-white p-5 sm:p-6 shadow-sm">
    <div class="pointer-events-none absolute -right-12 -top-12 w-52 h-52 rounded-full bg-sky-400/15 blur-2xl"></div>
    <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
        <div class="space-y-1.5">
            <div class="inline-flex items-center gap-2 rounded-full bg-white/10 border border-white/15 px-3 py-1 text-[11px] font-semibold text-sky-100">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                <span>Katalog &amp; Koleksi Digital</span>
            </div>
            <h3 class="text-xl sm:text-2xl font-extrabold tracking-tight">Manajemen E-Book</h3>
            <p class="text-sm text-blue-100/90 max-w-2xl">
                Kelola file e-book (PDF, EPUB, MOBI), deteksi ukuran file otomatis, dan relasi buku.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
            <div class="hidden sm:flex items-center gap-3 rounded-xl bg-white/10 border border-white/15 px-3.5 py-2 text-xs">
                <div>
                    <span class="block text-blue-200/80 text-[10px] uppercase tracking-wider">Koleksi</span>
                    <strong class="text-sm font-extrabold text-white">{{ number_format($totalEbooks) }}</strong>
                    <span class="text-blue-200/75">({{ $pdfCount }} PDF)</span>
                </div>
                <span class="h-6 w-px bg-white/15"></span>
                <div>
                    <span class="block text-blue-200/80 text-[10px] uppercase tracking-wider">Total Size</span>
                    <strong class="text-sm font-extrabold text-sky-300">{{ number_format($totalSizeMb, 2, ',', '.') }} MB</strong>
                </div>
            </div>

            <button type="button" onclick="openCreateModal()"
                    class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-white hover:bg-blue-50 text-blue-900 text-sm font-bold px-4 py-2.5 shadow-sm transition cursor-pointer shrink-0">
                <span>+ Tambah E-Book</span>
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

<!-- Notifikasi Error Validasi -->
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

<!-- Filter Format File & Buku -->
<div class="bg-white rounded-2xl border border-slate-200/90 p-4 shadow-sm">
    <form method="GET" action="{{ route('admin.ebooks.index') }}" class="flex flex-col sm:flex-row sm:items-center gap-2.5">
        <label for="filter_format" class="text-xs font-bold uppercase tracking-wider text-slate-500 shrink-0">Format:</label>
        <select id="filter_format" name="format_file"
                class="rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 transition sm:w-44">
            <option value="">-- Semua Format --</option>
            <option value="pdf" {{ request('format_file') == 'pdf' ? 'selected' : '' }}>PDF</option>
            <option value="epub" {{ request('format_file') == 'epub' ? 'selected' : '' }}>EPUB</option>
            <option value="mobi" {{ request('format_file') == 'mobi' ? 'selected' : '' }}>MOBI</option>
        </select>

        <label for="filter_buku" class="text-xs font-bold uppercase tracking-wider text-slate-500 shrink-0 sm:ml-2">Buku:</label>
        <select id="filter_buku" name="buku_id"
                class="rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 transition sm:w-64">
            <option value="">-- Semua Buku --</option>
            @foreach ($books as $book)
                <option value="{{ $book->id }}" {{ request('buku_id') == $book->id ? 'selected' : '' }}>
                    {{ $book->judul }}
                </option>
            @endforeach
        </select>

        <div class="flex items-center gap-2">
            <button type="submit"
                    class="rounded-xl bg-gradient-to-r from-blue-700 to-indigo-900 hover:from-blue-800 hover:to-indigo-950 text-white text-xs font-semibold px-4 py-2.5 shadow-sm transition cursor-pointer">
                Terapkan
            </button>
            @if ($hasFilter)
                <a href="{{ route('admin.ebooks.index') }}"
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
        <table id="ebooksTable" class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3 font-bold w-14">No</th>
                    <th class="px-4 py-3 font-bold">Buku Terkait</th>
                    <th class="px-4 py-3 font-bold">Format</th>
                    <th class="px-4 py-3 font-bold">Ukuran File</th>
                    <th class="px-4 py-3 font-bold">File E-Book</th>
                    <th class="px-4 py-3 font-bold w-40 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($ebooks as $item)
                @php
                    $linkedBook = $item->buku ?? $item->book;
                    $ukuranVal = $item->ukuran_file ?? $item->{'ukuran file'} ?? 0;
                    $extLower = strtolower((string) $item->format_file);
                    $formatBadge = match ($extLower) {
                        'pdf'  => 'bg-rose-50 text-rose-700 border-rose-200',
                        'epub' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                        'mobi' => 'bg-amber-50 text-amber-700 border-amber-200',
                        default => 'bg-sky-50 text-sky-700 border-sky-200',
                    };
                    $payload = [
                        'id' => $item->id,
                        'buku_id' => $item->buku_id,
                        'format_file' => $item->format_file,
                        'ukuran_file' => $ukuranVal,
                        'file_ebooks' => $item->file_ebooks,
                    ];
                @endphp
                <tr class="hover:bg-blue-50/35 transition align-middle">
                    <td class="px-4 py-3.5 text-slate-400 font-semibold">
                        {{ $loop->iteration }}
                    </td>
                    <td class="px-4 py-3.5">
                        @if ($linkedBook)
                            <div class="flex items-center gap-3">
                                @if ($linkedBook->cover_image)
                                    <img src="{{ asset('storage/' . $linkedBook->cover_image) }}"
                                         alt="Cover {{ $linkedBook->judul }}"
                                         class="w-11 h-15 object-cover rounded-xl border border-slate-200 shadow-xs shrink-0">
                                @else
                                    <div class="w-11 h-15 rounded-xl border border-dashed border-slate-300 bg-slate-100 flex items-center justify-center text-[10px] font-bold text-slate-400 text-center px-1 shrink-0">
                                        No Cover
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <div class="font-bold text-slate-900 leading-snug">{{ $linkedBook->judul }}</div>
                                    @if ($linkedBook->isbn)
                                        <div class="mt-1 inline-flex items-center rounded-md bg-slate-100 px-2 py-0.5 font-mono text-[11px] text-slate-600">
                                            ISBN: {{ $linkedBook->isbn }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @else
                            <span class="text-slate-400 italic text-xs">Tidak terkait buku</span>
                        @endif
                    </td>
                    <td class="px-4 py-3.5 whitespace-nowrap">
                        <span class="inline-flex items-center rounded-full border text-[11px] font-bold uppercase px-2.5 py-0.5 {{ $formatBadge }}">
                            {{ $item->format_file }}
                        </span>
                    </td>
                    <td class="px-4 py-3.5 text-slate-700 font-semibold whitespace-nowrap">
                        {{ number_format((float) $ukuranVal, 2, ',', '.') }} MB
                    </td>
                    <td class="px-4 py-3.5 whitespace-nowrap">
                        @if ($item->file_ebooks)
                            <a href="{{ asset('storage/' . $item->file_ebooks) }}" target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center gap-1.5 rounded-xl bg-blue-50 border border-blue-200/80 hover:bg-blue-700 hover:text-white hover:border-blue-700 text-blue-700 text-xs font-semibold px-3 py-1.5 transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                                </svg>
                                <span>Buka File</span>
                            </a>
                        @else
                            <span class="inline-flex items-center rounded-full bg-slate-100 text-slate-500 text-[11px] font-medium px-2.5 py-0.5">
                                Tidak ada file
                            </span>
                        @endif
                    </td>
                    <td class="px-4 py-3.5 text-right space-x-1.5 whitespace-nowrap">
                        <button type="button"
                                onclick='openEditModal(@json($payload))'
                                class="inline-flex items-center rounded-xl border border-slate-200 bg-white hover:bg-amber-50 hover:text-amber-700 hover:border-amber-200 text-slate-700 text-xs font-semibold px-3 py-1.5 transition cursor-pointer">
                            Edit
                        </button>
                        <form action="{{ route('admin.ebooks.destroy', $item->id) }}" method="POST"
                              class="inline form-delete" data-name="{{ $linkedBook->judul ?? ('E-Book #' . $item->id) }}">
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
<!-- Modal Tambah E-Book -->
<div id="createModal"
     class="fixed inset-0 z-50 hidden items-center justify-center p-4 overflow-y-auto bg-slate-950/60 backdrop-blur-[2px]">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-lg overflow-hidden my-auto">
        <div class="px-5 py-3.5 bg-gradient-to-r from-blue-700 to-indigo-900 text-white flex items-center justify-between">
            <h4 class="font-bold text-sm">Tambah E-Book</h4>
            <button type="button" onclick="closeCreateModal()" class="text-blue-100 hover:text-white text-xl leading-none cursor-pointer">&times;</button>
        </div>
        <form action="{{ route('admin.ebooks.store') }}" method="POST" enctype="multipart/form-data" class="px-5 py-4 space-y-3.5">
            @csrf
            <div>
                <label for="create_buku_id" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Buku Terkait (Opsional)
                </label>
                <select id="create_buku_id" name="buku_id"
                        class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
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

            <div>
                <label for="create_file_ebooks" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    File E-Book (PDF / EPUB / MOBI, Maks. 50 MB)
                </label>
                <input type="file" id="create_file_ebooks" name="file_ebooks" accept=".pdf,.epub,.mobi" required
                       class="w-full rounded-xl border border-slate-300 px-3 py-1.5 text-sm text-slate-800 file:mr-3 file:rounded-lg file:border-0 file:bg-blue-50 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-blue-700 hover:file:bg-blue-100 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                <p id="create_file_meta" class="text-xs text-slate-500 mt-1.5">
                    Format dan ukuran file akan terdeteksi otomatis saat file dipilih.
                </p>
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

<!-- Modal Edit E-Book -->
<div id="editModal"
     class="fixed inset-0 z-50 hidden items-center justify-center p-4 overflow-y-auto bg-slate-950/60 backdrop-blur-[2px]">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-lg overflow-hidden my-auto">
        <div class="px-5 py-3.5 bg-gradient-to-r from-blue-700 to-indigo-900 text-white flex items-center justify-between">
            <h4 class="font-bold text-sm">Edit E-Book</h4>
            <button type="button" onclick="closeEditModal()" class="text-blue-100 hover:text-white text-xl leading-none cursor-pointer">&times;</button>
        </div>
        <form id="editForm" method="POST" enctype="multipart/form-data" class="px-5 py-4 space-y-3.5">
            @csrf
            @method('PUT')
            <div>
                <label for="edit_buku_id" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Buku Terkait (Opsional)
                </label>
                <select id="edit_buku_id" name="buku_id"
                        class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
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

            <div>
                <label for="edit_file_ebooks" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Ganti File E-Book (Opsional — PDF / EPUB / MOBI, Maks. 50 MB)
                </label>
                <input type="file" id="edit_file_ebooks" name="file_ebooks" accept=".pdf,.epub,.mobi"
                       class="w-full rounded-xl border border-slate-300 px-3 py-1.5 text-sm text-slate-800 file:mr-3 file:rounded-lg file:border-0 file:bg-blue-50 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-blue-700 hover:file:bg-blue-100 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                <p id="edit_file_meta" class="text-xs text-slate-500 mt-1.5">
                    Format dan ukuran file saat ini akan tetap dipakai jika tidak memilih file baru.
                </p>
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
            const namaItem = escapeHtml($(this).data('name') || 'e-book ini');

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