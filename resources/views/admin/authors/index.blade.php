@extends('layouts.app')

@section('title', 'Penulis - Perpustakaan Digital')
@section('header', 'Data Penulis')

@section('content')
<!-- Header Halaman & Tombol Tambah -->
<div class="bg-white rounded-xl border border-slate-200/90 p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h3 class="text-lg font-bold text-slate-900">Manajemen Penulis</h3>
        <p class="text-sm text-slate-500 mt-0.5">Kelola data penulis atau pengarang buku beserta biografi singkatnya.</p>
    </div>
    <button type="button" onclick="openCreateModal()"
            class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium px-4 py-2.5 transition cursor-pointer shrink-0">
        <span>+ Tambah Penulis</span>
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
        <table id="authorsTable" class="w-full text-sm text-left">
            <thead class="bg-slate-50/80 text-[11px] uppercase tracking-wider text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3 font-semibold w-16">No</th>
                    <th class="px-5 py-3 font-semibold">Nama Penulis</th>
                    <th class="px-5 py-3 font-semibold">Biografi</th>
                    <th class="px-5 py-3 font-semibold">Jumlah Buku</th>
                    <th class="px-5 py-3 font-semibold w-44 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($authors as $author)
                @php
                    $namaPenulis = $author->nama_penulis ?? '-';
                    $biografi = $author->biografi ?? '';
                    $jumlahBuku = $author->books_count ?? $author->books?->count() ?? 0;
                    $editPayload = [
                        'id' => $author->id,
                        'nama_penulis' => $namaPenulis,
                        'biografi' => $biografi,
                    ];
                @endphp
                <tr class="hover:bg-slate-50/80 transition">
                    <td class="px-5 py-3.5 text-slate-500">
                        {{ $loop->iteration }}
                    </td>
                    <td class="px-5 py-3.5 font-semibold text-slate-900 whitespace-nowrap">
                        {{ $namaPenulis }}
                    </td>
                    <td class="px-5 py-3.5 text-slate-600 max-w-xs truncate" title="{{ $biografi ?: '-' }}">
                        {{ $biografi ?: '-' }}
                    </td>
                    <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">
                        {{ $jumlahBuku }} Buku
                    </td>
                    <td class="px-5 py-3.5 text-right space-x-1.5 whitespace-nowrap">
                        <button type="button"
                                onclick='openEditModal(@json($editPayload))'
                                class="inline-flex items-center rounded-lg border border-slate-200 bg-white hover:bg-amber-50 hover:text-amber-700 hover:border-amber-200 text-slate-700 text-xs font-medium px-3 py-1.5 transition cursor-pointer">
                            Edit
                        </button>
                        <form action="{{ route('admin.authors.destroy', $author->id) }}" method="POST"
                              class="inline form-delete" data-name="{{ $namaPenulis }}">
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
            <h4 class="font-bold text-slate-900 text-sm">Tambah Penulis</h4>
            <button type="button" onclick="closeCreateModal()" class="text-slate-400 hover:text-slate-700 text-xl leading-none cursor-pointer">&times;</button>
        </div>
        <form action="{{ route('admin.authors.store') }}" method="POST" class="px-4 py-3 space-y-3">
            @csrf
            <div>
                <label for="create_nama_penulis" class="block text-xs font-semibold text-slate-700 mb-1">
                    Nama Penulis
                </label>
                <input type="text" id="create_nama_penulis" name="nama_penulis"
                       value="{{ old('nama_penulis') }}" maxlength="150" required
                       placeholder="Contoh: Tere Liye"
                       class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
            </div>
            <div>
                <label for="create_biografi" class="block text-xs font-semibold text-slate-700 mb-1">
                    Biografi (Opsional)
                </label>
                <textarea id="create_biografi" name="biografi" rows="3"
                          placeholder="Latar belakang, asal kota, atau identitas singkat penulis"
                          class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">{{ old('biografi') }}</textarea>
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
            <h4 class="font-bold text-slate-900 text-sm">Edit Penulis</h4>
            <button type="button" onclick="closeEditModal()" class="text-slate-400 hover:text-slate-700 text-xl leading-none cursor-pointer">&times;</button>
        </div>
        <form id="editForm" method="POST" class="px-4 py-3 space-y-3">
            @csrf
            @method('PUT')
            <div>
                <label for="edit_nama_penulis" class="block text-xs font-semibold text-slate-700 mb-1">
                    Nama Penulis
                </label>
                <input type="text" id="edit_nama_penulis" name="nama_penulis" maxlength="150" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
            </div>
            <div>
                <label for="edit_biografi" class="block text-xs font-semibold text-slate-700 mb-1">
                    Biografi (Opsional)
                </label>
                <textarea id="edit_biografi" name="biografi" rows="3"
                          placeholder="Latar belakang, asal kota, atau identitas singkat penulis"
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
        $('#authorsTable').DataTable({
            responsive: true,
            pageLength: 10,
            columnDefs: [
                { orderable: false, targets: [0, 4] }
            ],
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ penulis",
                infoEmpty: "Menampilkan 0 penulis",
                infoFiltered: "(disaring dari _MAX_ total penulis)",
                zeroRecords: "Data penulis tidak ditemukan",
                emptyTable: "Belum ada data penulis",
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
            const namaPenulis = $(this).data('name') || 'penulis ini';

            Swal.fire({
                title: 'Hapus Penulis?',
                html: `Data penulis <strong>${namaPenulis}</strong> akan dihapus.`,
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
    const editNamaInput = document.getElementById('edit_nama_penulis');
    const editBiografiInput = document.getElementById('edit_biografi');
    const updateUrlTemplate = "{{ Route::has('admin.authors.update') ? route('admin.authors.update', ':id') : '/admin/authors/:id' }}";

    function openCreateModal() {
        createModal.classList.remove('hidden');
        createModal.classList.add('flex');
        document.getElementById('create_nama_penulis')?.focus();
    }

    function closeCreateModal() {
        createModal.classList.add('hidden');
        createModal.classList.remove('flex');
    }

    function openEditModal(author) {
        editForm.action = updateUrlTemplate.replace(':id', author.id);
        editNamaInput.value = author.nama_penulis || '';
        editBiografiInput.value = author.biografi || '';
        editModal.classList.remove('hidden');
        editModal.classList.add('flex');
        editNamaInput.focus();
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

    @if ($errors->any() && (old('nama_penulis') !== null || old('biografi') !== null))
        document.addEventListener('DOMContentLoaded', () => openCreateModal());
    @endif
</script>
@endpush