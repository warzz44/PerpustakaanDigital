@extends('layouts.app')

@section('title', 'Kategori - Perpustakaan Digital')
@section('header', 'Data Kategori')

@section('content')
<!-- Header Halaman & Tombol Tambah -->
<div class="bg-white rounded-xl border border-slate-200/90 p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h3 class="text-lg font-bold text-slate-900">Manajemen Kategori</h3>
        <p class="text-sm text-slate-500 mt-0.5">Kelola pengelompokan kategori koleksi buku dan pustaka.</p>
    </div>
    <button type="button" onclick="openCreateModal()"
            class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium px-4 py-2.5 transition cursor-pointer shrink-0">
        <span>+ Tambah Kategori</span>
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

<!-- Card Tabel DataTables -->
<div class="bg-white rounded-xl border border-slate-200/90 p-4 overflow-hidden">
    <div class="overflow-x-auto">
        <table id="categoriesTable" class="w-full text-sm text-left">
            <thead class="bg-slate-50/80 text-[11px] uppercase tracking-wider text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3 font-semibold w-16">No</th>
                    <th class="px-5 py-3 font-semibold">Nama Kategori</th>
                    <th class="px-5 py-3 font-semibold">Jumlah Buku</th>
                    <th class="px-5 py-3 font-semibold w-44 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($categories as $category)
                @php
                    $namaKategori = $category->nama_kategori ?? '-';
                    $jumlahBuku = $category->books_count ?? $category->books?->count() ?? 0;
                @endphp
                <tr class="hover:bg-slate-50/80 transition">
                    <td class="px-5 py-3.5 text-slate-500">
                        {{ $loop->iteration }}
                    </td>
                    <td class="px-5 py-3.5 font-semibold text-slate-900">
                        {{ $namaKategori }}
                    </td>
                    <td class="px-5 py-3.5 text-slate-600">
                        {{ $jumlahBuku }} Buku
                    </td>
                    <td class="px-5 py-3.5 text-right space-x-1.5 whitespace-nowrap">
                        <button type="button"
                                onclick="openEditModal({{ $category->id }}, @js($namaKategori))"
                                class="inline-flex items-center rounded-lg border border-slate-200 bg-white hover:bg-amber-50 hover:text-amber-700 hover:border-amber-200 text-slate-700 text-xs font-medium px-3 py-1.5 transition cursor-pointer">
                            Edit
                        </button>
                        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST"
                              class="inline form-delete" data-name="{{ $namaKategori }}">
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
<!-- Modal Tambah -->
<div id="createModal"
     style="background-color: rgba(15, 23, 42, 0.55);"
     class="fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-xl border border-slate-200 shadow-xl w-full max-w-md overflow-hidden">
        <div class="px-4 py-2.5 border-b border-slate-200 flex items-center justify-between">
            <h4 class="font-bold text-slate-900 text-sm">Tambah Kategori</h4>
            <button type="button" onclick="closeCreateModal()" class="text-slate-400 hover:text-slate-700 text-xl leading-none cursor-pointer">&times;</button>
        </div>
        <form action="{{ route('admin.categories.store') }}" method="POST" class="px-4 py-3 space-y-2.5">
            @csrf

            <div>
                <label for="create_nama_kategori" class="block text-xs font-semibold text-slate-700 mb-1">
                    Nama Kategori
                </label>
                <input type="text" id="create_nama_kategori" name="nama_kategori"
                       value="{{ old('nama_kategori') }}" maxlength="100" required
                       placeholder="Contoh: Pemrograman"
                       class="w-full rounded-lg border {{ $errors->has('nama_kategori') && old('_method') !== 'PUT' ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-blue-600 focus:ring-blue-600/20' }} px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2">

                @if ($errors->any() && old('_method') !== 'PUT')
                <div class="mt-2 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 px-3 py-2 text-xs">
                    <p class="font-semibold mb-1">Periksa kembali inputan Anda:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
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

<!-- Modal Edit -->
<div id="editModal"
     style="background-color: rgba(15, 23, 42, 0.55);"
     class="fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-xl border border-slate-200 shadow-xl w-full max-w-md overflow-hidden">
        <div class="px-4 py-2.5 border-b border-slate-200 flex items-center justify-between">
            <h4 class="font-bold text-slate-900 text-sm">Edit Kategori</h4>
            <button type="button" onclick="closeEditModal()" class="text-slate-400 hover:text-slate-700 text-xl leading-none cursor-pointer">&times;</button>
        </div>
        <form id="editForm" method="POST" class="px-4 py-3 space-y-2.5">
            @csrf
            @method('PUT')
            <div>
                <label for="edit_nama_kategori" class="block text-xs font-semibold text-slate-700 mb-1">
                    Nama Kategori
                </label>
                <input type="text" id="edit_nama_kategori" name="nama_kategori" maxlength="100" required
                       class="w-full rounded-lg border {{ $errors->any() && old('_method') === 'PUT' ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-blue-600 focus:ring-blue-600/20' }} px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2">

                @if ($errors->any() && old('_method') === 'PUT')
                <div class="mt-2 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 px-3 py-2 text-xs">
                    <p class="font-semibold mb-1">Periksa kembali inputan Anda:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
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
        $('#categoriesTable').DataTable({
            responsive: true,
            pageLength: 10,
            columnDefs: [
                { orderable: false, targets: [0, 3] }
            ],
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ kategori",
                infoEmpty: "Menampilkan 0 kategori",
                infoFiltered: "(disaring dari _MAX_ total kategori)",
                zeroRecords: "Data kategori tidak ditemukan",
                emptyTable: "Belum ada data kategori",
                paginate: {
                    first: "Awal",
                    last: "Akhir",
                    next: "Berikutnya",
                    previous: "Sebelumnya"
                }
            }
        });

        // Konfirmasi hapus dengan SweetAlert2 (event delegation agar tetap jalan di halaman 2+ DataTables)
        $(document).on('submit', '.form-delete', function (e) {
            e.preventDefault();
            const form = this;
            const namaKategori = $(this).data('name') || 'kategori ini';

            Swal.fire({
                title: 'Hapus Kategori?',
                html: `Kategori <strong>${namaKategori}</strong> akan dihapus.`,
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
    const editInput = document.getElementById('edit_nama_kategori');
    const updateUrlTemplate = "{{ route('admin.categories.update', ':id') }}";

    function openCreateModal() {
        createModal.classList.remove('hidden');
        createModal.classList.add('flex');
        document.getElementById('create_nama_kategori')?.focus();
    }

    function closeCreateModal() {
        createModal.classList.add('hidden');
        createModal.classList.remove('flex');
    }

    function openEditModal(id, namaKategori) {
        editForm.action = updateUrlTemplate.replace(':id', id);
        editInput.value = namaKategori;
        editModal.classList.remove('hidden');
        editModal.classList.add('flex');
        editInput.focus();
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

    @if ($errors->any() && old('_method') !== 'PUT')
        document.addEventListener('DOMContentLoaded', () => openCreateModal());
    @endif
</script>
@endpush