@extends('layouts.app')

@section('title', 'Data Petugas - Perpustakaan Digital')
@section('header', 'Data Petugas')

@section('content')
@php
    $authRole = strtolower((string) (auth()->user()?->role?->role ?? ''));
@endphp

@if ($authRole !== 'admin')
    <div class="bg-white rounded-xl border border-rose-200 p-6 text-center space-y-2">
        <h3 class="text-base font-bold text-rose-700">Akses Dibatasi</h3>
        <p class="text-sm text-slate-600">
            Halaman pengelolaan akun petugas hanya dapat diakses oleh <strong>Admin</strong>.
        </p>
        <div class="pt-2">
            <a href="{{ route('admin.dashboard') }}"
               class="inline-flex items-center rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-xs font-semibold px-4 py-2 transition">
                Kembali ke Dashboard
            </a>
        </div>
    </div>
@else
    <!-- Header Halaman & Tombol Tambah -->
    <div class="bg-white rounded-xl border border-slate-200/90 p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h3 class="text-lg font-bold text-slate-900">Manajemen Akun Petugas</h3>
            <p class="text-sm text-slate-500 mt-0.5">Kelola akun petugas sirkulasi, status aktif/nonaktif, dan riwayat login.</p>
        </div>
        <button type="button"
                onclick="openCreatePetugasModal()"
                @disabled(! ($rolePetugasId ?? true))
                class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-blue-700 hover:bg-blue-800 disabled:opacity-50 text-white text-sm font-medium px-4 py-2.5 transition cursor-pointer shrink-0">
            <span>+ Tambah Petugas</span>
        </button>
    </div>

    <!-- Notifikasi Sukses -->
    @if (session('success'))
    <div class="rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm font-medium flex items-center justify-between gap-3">
        <span>{{ session('success') }}</span>
        <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-950 font-bold leading-none cursor-pointer">&times;</button>
    </div>
    @endif

    <!-- Notifikasi Error -->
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

    <!-- Filter Server-Side -->
    <div class="bg-white rounded-xl border border-slate-200/90 p-4">
        <form method="GET" action="{{ route('admin.petugas.index') }}" class="flex flex-wrap items-center gap-2.5">
            <label for="filter_search" class="text-xs font-semibold text-slate-700 shrink-0">Pencarian:</label>
            <input type="text"
                   id="filter_search"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Cari nama atau email petugas..."
                   class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 w-full sm:w-64">

            <label for="filter_status" class="text-xs font-semibold text-slate-700 shrink-0">Status:</label>
            <select id="filter_status"
                    name="status"
                    class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 w-full sm:w-40">
                <option value="">-- Semua --</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>

            <div class="flex items-center gap-2">
                <button type="submit"
                        class="rounded-lg bg-slate-800 hover:bg-slate-900 text-white text-xs font-medium px-3.5 py-2 transition cursor-pointer">
                    Terapkan
                </button>
                @if (request('search') || request('status'))
                    <a href="{{ route('admin.petugas.index') }}"
                       class="rounded-lg border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-medium px-3.5 py-2 transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Data Petugas -->
    <div class="bg-white rounded-xl border border-slate-200/90 p-4 overflow-hidden">
        <div class="overflow-x-auto">
            <table id="tablePetugas" class="w-full text-sm text-left">
                <thead class="bg-slate-50/80 text-[11px] uppercase tracking-wider text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3 font-semibold w-14">No</th>
                        <th class="px-4 py-3 font-semibold">Nama Petugas</th>
                        <th class="px-4 py-3 font-semibold">Email</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 font-semibold">Terakhir Login</th>
                        <th class="px-4 py-3 font-semibold w-40 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($petugas as $item)
                    @php
                        $isActive = $item->status === 'active';
                        $statusBadge = $isActive
                            ? 'bg-emerald-50 border-emerald-200 text-emerald-700'
                            : 'bg-slate-100 border-slate-200 text-slate-600';

                        $editPayload = [
                            'id' => $item->id,
                            'nama' => $item->nama,
                            'email' => $item->email,
                            'status' => $item->status,
                        ];
                    @endphp
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="px-4 py-3.5 text-slate-500">
                            {{ $loop->iteration }}
                        </td>
                        <td class="px-4 py-3.5 font-semibold text-slate-900">
                            {{ $item->nama }}
                        </td>
                        <td class="px-4 py-3.5 text-slate-700">
                            {{ $item->email }}
                        </td>
                        <td class="px-4 py-3.5 whitespace-nowrap">
                            <span class="inline-flex items-center rounded-md border text-xs font-semibold capitalize px-2.5 py-0.5 {{ $statusBadge }}">
                                {{ $item->status }}
                            </span>
                        </td>
                        <td class="px-4 py-3.5 text-xs text-slate-600 whitespace-nowrap font-medium">
                            {{ $item->last_login ? \Carbon\Carbon::parse($item->last_login)->format('d M Y H:i') : '-' }}
                        </td>
                        <td class="px-4 py-3.5 text-right space-x-1.5 whitespace-nowrap">
                            <button type="button"
                                    onclick='openEditPetugas(@json($editPayload))'
                                    class="inline-flex items-center rounded-lg border border-slate-200 bg-white hover:bg-amber-50 hover:text-amber-700 hover:border-amber-200 text-slate-700 text-xs font-medium px-3 py-1.5 transition cursor-pointer">
                                Edit
                            </button>

                            <form action="{{ route('admin.petugas.destroy', $item->id) }}"
                                  method="POST"
                                  class="inline form-hapus-petugas"
                                  data-name="{{ $item->nama }}">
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
@endif
@endsection

@if (($authRole ?? strtolower((string) (auth()->user()?->role?->role ?? ''))) === 'admin')
@push('modals')
<!-- Modal Tambah Petugas -->
<div id="modalTambahPetugas"
     style="background-color: rgba(15, 23, 42, 0.55);"
     class="fixed inset-0 z-50 hidden items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-xl border border-slate-200 shadow-xl w-full max-w-md overflow-hidden my-auto">
        <div class="px-4 py-2.5 border-b border-slate-200 flex items-center justify-between">
            <h4 class="font-bold text-slate-900 text-sm">Tambah Akun Petugas</h4>
            <button type="button" onclick="closeModal('modalTambahPetugas')" class="text-slate-400 hover:text-slate-700 text-xl leading-none cursor-pointer">&times;</button>
        </div>

        <form action="{{ route('admin.petugas.store') }}" method="POST" class="px-4 py-3 space-y-3">
            @csrf

            <div>
                <label for="create_nama" class="block text-xs font-semibold text-slate-700 mb-1">
                    Nama Petugas
                </label>
                <input type="text"
                       id="create_nama"
                       name="nama"
                       value="{{ old('nama') }}"
                       maxlength="100"
                       required
                       placeholder="Masukkan nama lengkap"
                       class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
            </div>

            <div>
                <label for="create_email" class="block text-xs font-semibold text-slate-700 mb-1">
                    Email
                </label>
                <input type="email"
                       id="create_email"
                       name="email"
                       value="{{ old('email') }}"
                       maxlength="155"
                       required
                       placeholder="petugas@perpustakaan.test"
                       class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
            </div>

            <div>
                <label for="create_password" class="block text-xs font-semibold text-slate-700 mb-1">
                    Password
                </label>
                <input type="password"
                       id="create_password"
                       name="password"
                       minlength="6"
                       maxlength="255"
                       required
                       placeholder="Minimal 6 karakter"
                       class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
            </div>

            <div>
                <label for="create_status" class="block text-xs font-semibold text-slate-700 mb-1">
                    Status Akun
                </label>
                <select id="create_status"
                        name="status"
                        required
                        class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                    <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <div class="flex justify-end gap-2 pt-1">
                <button type="button"
                        onclick="closeModal('modalTambahPetugas')"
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

<!-- Modal Edit Petugas -->
<div id="modalEditPetugas"
     style="background-color: rgba(15, 23, 42, 0.55);"
     class="fixed inset-0 z-50 hidden items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-xl border border-slate-200 shadow-xl w-full max-w-md overflow-hidden my-auto">
        <div class="px-4 py-2.5 border-b border-slate-200 flex items-center justify-between">
            <h4 class="font-bold text-slate-900 text-sm">Edit Data Petugas</h4>
            <button type="button" onclick="closeModal('modalEditPetugas')" class="text-slate-400 hover:text-slate-700 text-xl leading-none cursor-pointer">&times;</button>
        </div>

        <form id="formEditPetugas" method="POST" class="px-4 py-3 space-y-3">
            @csrf
            @method('PUT')

            <div>
                <label for="editNama" class="block text-xs font-semibold text-slate-700 mb-1">
                    Nama Petugas
                </label>
                <input type="text"
                       id="editNama"
                       name="nama"
                       maxlength="100"
                       required
                       class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
            </div>

            <div>
                <label for="editEmail" class="block text-xs font-semibold text-slate-700 mb-1">
                    Email
                </label>
                <input type="email"
                       id="editEmail"
                       name="email"
                       maxlength="155"
                       required
                       class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
            </div>

            <div>
                <label for="editPassword" class="block text-xs font-semibold text-slate-700 mb-1">
                    Password Baru <span class="font-normal text-slate-400">(opsional)</span>
                </label>
                <input type="password"
                       id="editPassword"
                       name="password"
                       minlength="6"
                       maxlength="255"
                       placeholder="Kosongkan jika tidak diubah"
                       class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
            </div>

            <div>
                <label for="editStatus" class="block text-xs font-semibold text-slate-700 mb-1">
                    Status Akun
                </label>
                <select id="editStatus"
                        name="status"
                        required
                        class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>

            <div class="flex justify-end gap-2 pt-1">
                <button type="button"
                        onclick="closeModal('modalEditPetugas')"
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
    const updateUrlTemplate = "{{ route('admin.petugas.update', ':id') }}";

    function openModal(id) {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.remove('hidden');
        el.classList.add('flex');
    }

    function openCreatePetugasModal() {
        openModal('modalTambahPetugas');
        document.getElementById('create_nama')?.focus();
    }

    function closeModal(id) {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.add('hidden');
        el.classList.remove('flex');
    }

    function openEditPetugas(item) {
        const form = document.getElementById('formEditPetugas');
        form.action = updateUrlTemplate.replace(':id', item.id);
        document.getElementById('editNama').value = item.nama ?? '';
        document.getElementById('editEmail').value = item.email ?? '';
        document.getElementById('editPassword').value = '';
        document.getElementById('editStatus').value = item.status ?? 'active';
        openModal('modalEditPetugas');
        document.getElementById('editNama')?.focus();
    }

    document.getElementById('modalTambahPetugas')?.addEventListener('click', (e) => {
        if (e.target.id === 'modalTambahPetugas') closeModal('modalTambahPetugas');
    });

    document.getElementById('modalEditPetugas')?.addEventListener('click', (e) => {
        if (e.target.id === 'modalEditPetugas') closeModal('modalEditPetugas');
    });

    $(document).ready(function () {
        $('#tablePetugas').DataTable({
            responsive: true,
            pageLength: 10,
            columnDefs: [
                { orderable: false, targets: [0, 5] }
            ],
            language: {
                search: 'Cari:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ petugas',
                infoEmpty: 'Menampilkan 0 petugas',
                infoFiltered: '(disaring dari _MAX_ total petugas)',
                zeroRecords: 'Data petugas tidak ditemukan',
                emptyTable: 'Belum ada data petugas',
                paginate: {
                    first: 'Awal',
                    last: 'Akhir',
                    next: 'Berikutnya',
                    previous: 'Sebelumnya'
                }
            }
        });

        $(document).on('submit', '.form-hapus-petugas', function (e) {
            e.preventDefault();
            const form = this;
            const namaPetugas = $(this).data('name') || 'akun petugas ini';

            Swal.fire({
                title: 'Hapus Data Petugas?',
                html: `Akun <strong>${namaPetugas}</strong> akan dihapus dari sistem.`,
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

    @if ($errors->any())
        document.addEventListener('DOMContentLoaded', () => openCreatePetugasModal());
    @endif
</script>
@endpush
@endif