@extends('layouts.app')

@section('title', 'Data Rak - Perpustakaan Digital')
@section('header', 'Data Rak')

@section('content')
@php
    $totalRak = $rak->count();
    $rakBerdeskripsi = $rak->filter(fn ($r) => filled($r->deskripsi_lokasi))->count();
@endphp

<!-- Header Halaman & Ringkasan -->
<div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-blue-700 via-blue-800 to-indigo-950 text-white p-5 sm:p-6 shadow-sm">
    <div class="pointer-events-none absolute -right-12 -top-12 w-52 h-52 rounded-full bg-sky-400/15 blur-2xl"></div>
    <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
        <div class="space-y-1.5">
            <div class="inline-flex items-center gap-2 rounded-full bg-white/10 border border-white/15 px-3 py-1 text-[11px] font-semibold text-sky-100">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                <span>Katalog &amp; Tata Letak Ruang</span>
            </div>
            <h3 class="text-xl sm:text-2xl font-extrabold tracking-tight">Manajemen Rak Buku</h3>
            <p class="text-sm text-blue-100/90 max-w-2xl">
                Kelola kode rak, nama rak, dan deskripsi lokasi penyimpanan buku di perpustakaan.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
            <div class="hidden sm:flex items-center gap-3 rounded-xl bg-white/10 border border-white/15 px-3.5 py-2 text-xs">
                <div>
                    <span class="block text-blue-200/80 text-[10px] uppercase tracking-wider">Total Rak</span>
                    <strong class="text-sm font-extrabold text-white">{{ number_format($totalRak) }}</strong>
                </div>
                <span class="h-6 w-px bg-white/15"></span>
                <div>
                    <span class="block text-blue-200/80 text-[10px] uppercase tracking-wider">Lokasi Lengkap</span>
                    <strong class="text-sm font-extrabold text-emerald-300">{{ number_format($rakBerdeskripsi) }}</strong>
                </div>
            </div>

            <button type="button" onclick="openCreateModal()"
                    class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-white hover:bg-blue-50 text-blue-900 text-sm font-bold px-4 py-2.5 shadow-sm transition cursor-pointer shrink-0">
                <span>+ Tambah Rak</span>
            </button>
        </div>
    </div>
</div>

<!-- Notifikasi Sukses -->
@if (session('success'))
<div class="rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm font-semibold flex items-center justify-between gap-3">
    <div class="flex items-center gap-2.5">
        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span>{{ session('success') }}</span>
    </div>
    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-950 font-bold leading-none cursor-pointer">&times;</button>
</div>
@endif

<!-- Notifikasi Error Flash -->
@if (session('error'))
<div class="rounded-xl bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-sm font-semibold flex items-center justify-between gap-3">
    <div class="flex items-center gap-2.5">
        <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
        </svg>
        <span>{{ session('error') }}</span>
    </div>
    <button type="button" onclick="this.parentElement.remove()" class="text-rose-700 hover:text-rose-950 font-bold leading-none cursor-pointer">&times;</button>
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

<!-- Card Tabel DataTables -->
<div class="bg-white rounded-2xl border border-slate-200/90 p-4 sm:p-5 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table id="rakTable" class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3 font-bold w-14">No</th>
                    <th class="px-4 py-3 font-bold">Kode Rak</th>
                    <th class="px-4 py-3 font-bold">Nama Rak</th>
                    <th class="px-4 py-3 font-bold">Deskripsi Lokasi</th>
                    <th class="px-4 py-3 font-bold w-40 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($rak as $item)
                @php
                    $editPayload = [
                        'id' => $item->id,
                        'kode_rak' => $item->kode_rak,
                        'nama_rak' => $item->nama_rak,
                        'deskripsi_lokasi' => $item->deskripsi_lokasi,
                    ];
                @endphp
                <tr class="hover:bg-blue-50/35 transition align-middle">
                    <td class="px-4 py-3.5 text-slate-400 font-semibold">
                        {{ $loop->iteration }}
                    </td>
                    <td class="px-4 py-3.5 whitespace-nowrap">
                        <span class="inline-flex items-center rounded-lg bg-blue-50 border border-blue-200/80 px-2.5 py-1 font-mono text-xs font-bold text-blue-800">
                            {{ $item->kode_rak }}
                        </span>
                    </td>
                    <td class="px-4 py-3.5 font-bold text-slate-900">
                        {{ $item->nama_rak }}
                    </td>
                    <td class="px-4 py-3.5 text-slate-600">
                        @if ($item->deskripsi_lokasi)
                            {{ $item->deskripsi_lokasi }}
                        @else
                            <span class="text-slate-400 italic text-xs">Belum ada deskripsi lokasi</span>
                        @endif
                    </td>
                    <td class="px-4 py-3.5 text-right space-x-1.5 whitespace-nowrap">
                        <button type="button"
                                onclick='openEditModal(@json($editPayload))'
                                class="inline-flex items-center rounded-xl border border-slate-200 bg-white hover:bg-amber-50 hover:text-amber-700 hover:border-amber-200 text-slate-700 text-xs font-semibold px-3 py-1.5 transition cursor-pointer">
                            Edit
                        </button>
                        <form action="{{ route('admin.racks.destroy', $item->id) }}" method="POST"
                              class="inline form-delete" data-name="{{ $item->kode_rak }} - {{ $item->nama_rak }}">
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
<!-- Modal Tambah Rak -->
<div id="createModal"
     class="fixed inset-0 z-50 hidden items-center justify-center p-4 overflow-y-auto bg-slate-950/60 backdrop-blur-[2px]">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-lg overflow-hidden my-auto">
        <div class="px-5 py-3.5 bg-gradient-to-r from-blue-700 to-indigo-900 text-white flex items-center justify-between">
            <h4 class="font-bold text-sm">Tambah Rak Buku</h4>
            <button type="button" onclick="closeCreateModal()" class="text-blue-100 hover:text-white text-xl leading-none cursor-pointer">&times;</button>
        </div>
        <form action="{{ route('admin.racks.store') }}" method="POST" class="px-5 py-4 space-y-3.5">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="create_kode_rak" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Kode Rak
                    </label>
                    <input type="text" id="create_kode_rak" name="kode_rak"
                           value="{{ old('kode_rak') }}" maxlength="100" required placeholder="RAK-01"
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-mono font-semibold text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
                <div>
                    <label for="create_nama_rak" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Nama Rak
                    </label>
                    <input type="text" id="create_nama_rak" name="nama_rak"
                           value="{{ old('nama_rak') }}" maxlength="100" required placeholder="Rak Pemrograman"
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
            </div>

            <div>
                <label for="create_deskripsi_lokasi" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Deskripsi Lokasi (Opsional)
                </label>
                <textarea id="create_deskripsi_lokasi" name="deskripsi_lokasi" rows="3" placeholder="Contoh: Lantai 1, dekat ruang baca utama"
                          class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">{{ old('deskripsi_lokasi') }}</textarea>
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

<!-- Modal Edit Rak -->
<div id="editModal"
     class="fixed inset-0 z-50 hidden items-center justify-center p-4 overflow-y-auto bg-slate-950/60 backdrop-blur-[2px]">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-lg overflow-hidden my-auto">
        <div class="px-5 py-3.5 bg-gradient-to-r from-blue-700 to-indigo-900 text-white flex items-center justify-between">
            <h4 class="font-bold text-sm">Edit Rak Buku</h4>
            <button type="button" onclick="closeEditModal()" class="text-blue-100 hover:text-white text-xl leading-none cursor-pointer">&times;</button>
        </div>
        <form id="editForm" method="POST" class="px-5 py-4 space-y-3.5">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="edit_kode_rak" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Kode Rak
                    </label>
                    <input type="text" id="edit_kode_rak" name="kode_rak" maxlength="100" required
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-mono font-semibold text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
                <div>
                    <label for="edit_nama_rak" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Nama Rak
                    </label>
                    <input type="text" id="edit_nama_rak" name="nama_rak" maxlength="100" required
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
            </div>

            <div>
                <label for="edit_deskripsi_lokasi" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Deskripsi Lokasi (Opsional)
                </label>
                <textarea id="edit_deskripsi_lokasi" name="deskripsi_lokasi" rows="3"
                          class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600"></textarea>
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
        $('#rakTable').DataTable({
            responsive: true,
            pageLength: 10,
            columnDefs: [
                { orderable: false, targets: [0, 4] }
            ],
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ rak",
                infoEmpty: "Menampilkan 0 rak",
                infoFiltered: "(disaring dari _MAX_ total rak)",
                zeroRecords: "Data rak tidak ditemukan",
                emptyTable: "Belum ada data rak",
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
            const namaRak = escapeHtml($(this).data('name') || 'rak ini');

            Swal.fire({
                title: 'Hapus Rak?',
                html: `Rak <strong>${namaRak}</strong> akan dihapus dari daftar.`,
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
    const updateUrlTemplate = "{{ route('admin.racks.update', ':id') }}";

    function openCreateModal() {
        createModal.classList.remove('hidden');
        createModal.classList.add('flex');
        document.getElementById('create_kode_rak')?.focus();
    }

    function closeCreateModal() {
        createModal.classList.add('hidden');
        createModal.classList.remove('flex');
    }

    function openEditModal(item) {
        editForm.action = updateUrlTemplate.replace(':id', item.id);
        document.getElementById('edit_kode_rak').value = item.kode_rak ?? '';
        document.getElementById('edit_nama_rak').value = item.nama_rak ?? '';
        document.getElementById('edit_deskripsi_lokasi').value = item.deskripsi_lokasi ?? '';

        editModal.classList.remove('hidden');
        editModal.classList.add('flex');
        document.getElementById('edit_kode_rak')?.focus();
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