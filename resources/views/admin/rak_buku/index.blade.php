@extends('layouts.app')

@section('title', 'Data Rak - Perpustakaan Digital')
@section('header', 'Data Rak')

@section('content')
<!-- Header Halaman & Tombol Tambah -->
<div class="bg-white rounded-xl border border-slate-200/90 p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h3 class="text-lg font-bold text-slate-900">Manajemen Rak Buku</h3>
        <p class="text-sm text-slate-500 mt-0.5">Kelola kode rak, nama rak, dan deskripsi lokasi penyimpanan buku.</p>
    </div>
    <button type="button" onclick="openCreateModal()"
            class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium px-4 py-2.5 transition cursor-pointer shrink-0">
        <span>+ Tambah Rak</span>
    </button>
</div>

<!-- Notifikasi Sukses -->
@if (session('success'))
<div class="rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm font-medium flex items-center justify-between gap-3">
    <span>{{ session('success') }}</span>
    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-950 font-bold leading-none cursor-pointer">&times;</button>
</div>
@endif

<!-- Notifikasi Error Flash -->
@if (session('error'))
<div class="rounded-xl bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-sm font-medium flex items-center justify-between gap-3">
    <span>{{ session('error') }}</span>
    <button type="button" onclick="this.parentElement.remove()" class="text-rose-700 hover:text-rose-950 font-bold leading-none cursor-pointer">&times;</button>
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

<!-- Card Tabel DataTables -->
<div class="bg-white rounded-xl border border-slate-200/90 p-4 overflow-hidden">
    <div class="overflow-x-auto">
        <table id="rakTable" class="w-full text-sm text-left">
            <thead class="bg-slate-50/80 text-[11px] uppercase tracking-wider text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3 font-semibold w-14">No</th>
                    <th class="px-4 py-3 font-semibold">Kode Rak</th>
                    <th class="px-4 py-3 font-semibold">Nama Rak</th>
                    <th class="px-4 py-3 font-semibold">Deskripsi Lokasi</th>
                    <th class="px-4 py-3 font-semibold w-40 text-right">Aksi</th>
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
                <tr class="hover:bg-slate-50/80 transition">
                    <td class="px-4 py-3.5 text-slate-500">
                        {{ $loop->iteration }}
                    </td>
                    <td class="px-4 py-3.5 font-mono font-semibold text-slate-900 whitespace-nowrap">
                        {{ $item->kode_rak }}
                    </td>
                    <td class="px-4 py-3.5 font-semibold text-slate-900">
                        {{ $item->nama_rak }}
                    </td>
                    <td class="px-4 py-3.5 text-slate-700">
                        {{ $item->deskripsi_lokasi ?: '-' }}
                    </td>
                    <td class="px-4 py-3.5 text-right space-x-1.5 whitespace-nowrap">
                        <button type="button"
                                onclick='openEditModal(@json($editPayload))'
                                class="inline-flex items-center rounded-lg border border-slate-200 bg-white hover:bg-amber-50 hover:text-amber-700 hover:border-amber-200 text-slate-700 text-xs font-medium px-3 py-1.5 transition cursor-pointer">
                            Edit
                        </button>
                        <form action="{{ route('admin.racks.destroy', $item->id) }}" method="POST"
                              class="inline form-delete" data-name="{{ $item->kode_rak }} - {{ $item->nama_rak }}">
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
<!-- Modal Tambah Rak -->
<div id="createModal"
     style="background-color: rgba(15, 23, 42, 0.55);"
     class="fixed inset-0 z-50 hidden items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-xl border border-slate-200 shadow-xl w-full max-w-lg overflow-hidden my-auto">
        <div class="px-4 py-2.5 border-b border-slate-200 flex items-center justify-between">
            <h4 class="font-bold text-slate-900 text-sm">Tambah Rak Buku</h4>
            <button type="button" onclick="closeCreateModal()" class="text-slate-400 hover:text-slate-700 text-xl leading-none cursor-pointer">&times;</button>
        </div>
        <form action="{{ route('admin.racks.store') }}" method="POST" class="px-4 py-3 space-y-3">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="create_kode_rak" class="block text-xs font-semibold text-slate-700 mb-1">
                        Kode Rak
                    </label>
                    <input type="text" id="create_kode_rak" name="kode_rak"
                           value="{{ old('kode_rak') }}" maxlength="100" required placeholder="RAK-01"
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm font-mono text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
                <div>
                    <label for="create_nama_rak" class="block text-xs font-semibold text-slate-700 mb-1">
                        Nama Rak
                    </label>
                    <input type="text" id="create_nama_rak" name="nama_rak"
                           value="{{ old('nama_rak') }}" maxlength="100" required placeholder="Rak Pemrograman"
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
            </div>

            <div>
                <label for="create_deskripsi_lokasi" class="block text-xs font-semibold text-slate-700 mb-1">
                    Deskripsi Lokasi (Opsional)
                </label>
                <textarea id="create_deskripsi_lokasi" name="deskripsi_lokasi" rows="3" placeholder="Contoh: Lantai 1, dekat ruang baca utama"
                          class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">{{ old('deskripsi_lokasi') }}</textarea>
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

<!-- Modal Edit Rak -->
<div id="editModal"
     style="background-color: rgba(15, 23, 42, 0.55);"
     class="fixed inset-0 z-50 hidden items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-xl border border-slate-200 shadow-xl w-full max-w-lg overflow-hidden my-auto">
        <div class="px-4 py-2.5 border-b border-slate-200 flex items-center justify-between">
            <h4 class="font-bold text-slate-900 text-sm">Edit Rak Buku</h4>
            <button type="button" onclick="closeEditModal()" class="text-slate-400 hover:text-slate-700 text-xl leading-none cursor-pointer">&times;</button>
        </div>
        <form id="editForm" method="POST" class="px-4 py-3 space-y-3">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="edit_kode_rak" class="block text-xs font-semibold text-slate-700 mb-1">
                        Kode Rak
                    </label>
                    <input type="text" id="edit_kode_rak" name="kode_rak" maxlength="100" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm font-mono text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
                <div>
                    <label for="edit_nama_rak" class="block text-xs font-semibold text-slate-700 mb-1">
                        Nama Rak
                    </label>
                    <input type="text" id="edit_nama_rak" name="nama_rak" maxlength="100" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
            </div>

            <div>
                <label for="edit_deskripsi_lokasi" class="block text-xs font-semibold text-slate-700 mb-1">
                    Deskripsi Lokasi (Opsional)
                </label>
                <textarea id="edit_deskripsi_lokasi" name="deskripsi_lokasi" rows="3"
                          class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600"></textarea>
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

        $(document).on('submit', '.form-delete', function (e) {
            e.preventDefault();
            const form = this;
            const namaRak = $(this).data('name') || 'rak ini';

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

    @if ($errors->any())
        document.addEventListener('DOMContentLoaded', () => openCreateModal());
    @endif
</script>
@endpush