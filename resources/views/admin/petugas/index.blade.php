@extends('layouts.app')

@section('title', 'Data Petugas - Perpustakaan Digital')
@section('header', 'Data Petugas')

@section('content')
@php
    $authRole = strtolower((string) (auth()->user()?->role?->role ?? ''));
    $totalPetugas = isset($petugas) ? $petugas->count() : 0;
    $totalActive = isset($petugas) ? $petugas->filter(fn ($p) => strtolower($p->status ?? 'inactive') === 'active')->count() : 0;
    $hasFilter = request()->filled('search') || request()->filled('status');
@endphp

@if ($authRole !== 'admin')
    <div class="bg-white rounded-2xl border border-rose-200 p-6 sm:p-8 text-center space-y-2.5 shadow-sm">
        <h3 class="text-base font-bold text-rose-700">Akses Dibatasi</h3>
        <p class="text-sm text-slate-600">
            Halaman pengelolaan akun petugas hanya dapat diakses oleh <strong>Admin</strong>.
        </p>
        <div class="pt-2">
            <a href="{{ route('admin.dashboard') }}"
               class="inline-flex items-center rounded-xl bg-gradient-to-r from-blue-700 to-indigo-900 hover:from-blue-800 hover:to-indigo-950 text-white text-xs font-semibold px-4 py-2.5 shadow-sm transition">
                Kembali ke Dashboard
            </a>
        </div>
    </div>
@else
    <!-- Header Halaman & Ringkasan -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-blue-700 via-blue-800 to-indigo-950 text-white p-5 sm:p-6 shadow-sm">
        <div class="pointer-events-none absolute -right-12 -top-12 w-52 h-52 rounded-full bg-sky-400/15 blur-2xl"></div>
        <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
            <div class="space-y-1.5">
                <div class="inline-flex items-center gap-2 rounded-full bg-white/10 border border-white/15 px-3 py-1 text-[11px] font-semibold text-sky-100">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                    <span>Pengguna &amp; Akses Staf</span>
                </div>
                <h3 class="text-xl sm:text-2xl font-extrabold tracking-tight">Manajemen Akun Petugas</h3>
                <p class="text-sm text-blue-100/90 max-w-2xl">
                    Kelola akun petugas sirkulasi, status <code class="text-white">active</code> / <code class="text-white">inactive</code>, dan riwayat login.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <div class="hidden sm:flex items-center gap-3 rounded-xl bg-white/10 border border-white/15 px-3.5 py-2 text-xs">
                    <div>
                        <span class="block text-blue-200/80 text-[10px] uppercase tracking-wider">Total</span>
                        <strong class="text-sm font-extrabold text-white">{{ number_format($totalPetugas) }}</strong>
                    </div>
                    <span class="h-6 w-px bg-white/15"></span>
                    <div>
                        <span class="block text-blue-200/80 text-[10px] uppercase tracking-wider">Active</span>
                        <strong class="text-sm font-extrabold text-emerald-300">{{ number_format($totalActive) }}</strong>
                    </div>
                </div>

                <button type="button"
                        onclick="openCreatePetugasModal()"
                        @disabled(! ($rolePetugasId ?? true))
                        class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-white hover:bg-blue-50 disabled:opacity-50 text-blue-900 text-sm font-bold px-4 py-2.5 shadow-sm transition cursor-pointer shrink-0">
                    <span>+ Tambah Petugas</span>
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

    <!-- Notifikasi Error -->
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

    <!-- Filter Server-Side -->
    <div class="bg-white rounded-2xl border border-slate-200/90 p-4 shadow-sm">
        <form method="GET" action="{{ route('admin.petugas.index') }}" class="flex flex-wrap items-center gap-2.5">
            <label for="filter_search" class="text-xs font-bold uppercase tracking-wider text-slate-500 shrink-0">Pencarian:</label>
            <input type="text"
                   id="filter_search"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Cari nama atau email petugas..."
                   class="rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 transition w-full sm:w-64">

            <label for="filter_status" class="text-xs font-bold uppercase tracking-wider text-slate-500 shrink-0 sm:ml-1">Status:</label>
            <select id="filter_status"
                    name="status"
                    class="rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 transition w-full sm:w-40">
                <option value="">-- Semua --</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>

            <div class="flex items-center gap-2">
                <button type="submit"
                        class="rounded-xl bg-gradient-to-r from-blue-700 to-indigo-900 hover:from-blue-800 hover:to-indigo-950 text-white text-xs font-semibold px-4 py-2.5 shadow-sm transition cursor-pointer">
                    Terapkan
                </button>
                @if ($hasFilter)
                    <a href="{{ route('admin.petugas.index') }}"
                       class="rounded-xl border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-semibold px-3.5 py-2.5 transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Data Petugas -->
    <div class="bg-white rounded-2xl border border-slate-200/90 p-4 sm:p-5 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table id="tablePetugas" class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3 font-bold w-14">No</th>
                        <th class="px-4 py-3 font-bold">Nama Petugas</th>
                        <th class="px-4 py-3 font-bold">Email</th>
                        <th class="px-4 py-3 font-bold">Status</th>
                        <th class="px-4 py-3 font-bold">Terakhir Login</th>
                        <th class="px-4 py-3 font-bold w-40 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($petugas as $item)
                    @php
                        $isActive = strtolower($item->status ?? 'inactive') === 'active';
                        $statusBadge = $isActive
                            ? 'bg-emerald-50 border-emerald-200 text-emerald-700'
                            : 'bg-slate-100 border-slate-200 text-slate-600';

                        $editPayload = [
                            'id' => $item->id,
                            'nama' => $item->nama,
                            'email' => $item->email,
                            'status' => $isActive ? 'active' : 'inactive',
                        ];
                    @endphp
                    <tr class="hover:bg-blue-50/35 transition align-middle">
                        <td class="px-4 py-3.5 text-slate-400 font-semibold">
                            {{ $loop->iteration }}
                        </td>
                        <td class="px-4 py-3.5 font-bold text-slate-900">
                            {{ $item->nama }}
                        </td>
                        <td class="px-4 py-3.5 text-slate-700">
                            {{ $item->email }}
                        </td>
                        <td class="px-4 py-3.5 whitespace-nowrap">
                            <span class="inline-flex items-center rounded-full border text-[11px] font-bold capitalize px-2.5 py-0.5 {{ $statusBadge }}">
                                {{ $isActive ? 'active' : 'inactive' }}
                            </span>
                        </td>
                        <td class="px-4 py-3.5 text-xs text-slate-600 whitespace-nowrap font-medium">
                            {{ $item->last_login ? \Carbon\Carbon::parse($item->last_login)->format('d M Y H:i') : '-' }}
                        </td>
                        <td class="px-4 py-3.5 text-right space-x-1.5 whitespace-nowrap">
                            <button type="button"
                                    onclick='openEditPetugas(@json($editPayload))'
                                    class="inline-flex items-center rounded-xl border border-slate-200 bg-white hover:bg-amber-50 hover:text-amber-700 hover:border-amber-200 text-slate-700 text-xs font-semibold px-3 py-1.5 transition cursor-pointer">
                                Edit
                            </button>

                            <form action="{{ route('admin.petugas.destroy', $item->id) }}"
                                  method="POST"
                                  class="inline form-hapus-petugas"
                                  data-name="{{ $item->nama }}">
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
@endif
@endsection

@if (($authRole ?? strtolower((string) (auth()->user()?->role?->role ?? ''))) === 'admin')
@push('modals')
<!-- Modal Tambah Petugas -->
<div id="modalTambahPetugas"
     class="fixed inset-0 z-50 hidden items-center justify-center p-4 overflow-y-auto bg-slate-950/60 backdrop-blur-[2px]">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-md overflow-hidden my-auto">
        <div class="px-5 py-3.5 bg-gradient-to-r from-blue-700 to-indigo-900 text-white flex items-center justify-between">
            <div>
                <h4 class="font-bold text-sm">Tambah Akun Petugas</h4>
                <p class="text-[11px] text-blue-100/90">Role otomatis diset sebagai <strong>Petugas</strong>.</p>
            </div>
            <button type="button" onclick="closeModal('modalTambahPetugas')" class="text-blue-100 hover:text-white text-xl leading-none cursor-pointer">&times;</button>
        </div>

        <form action="{{ route('admin.petugas.store') }}" method="POST" class="px-5 py-4 space-y-3.5">
            @csrf

            <div>
                <label for="create_nama" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Nama Petugas
                </label>
                <input type="text"
                       id="create_nama"
                       name="nama"
                       value="{{ old('nama') }}"
                       maxlength="100"
                       required
                       placeholder="Masukkan nama lengkap"
                       class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
            </div>

            <div>
                <label for="create_email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Email
                </label>
                <input type="email"
                       id="create_email"
                       name="email"
                       value="{{ old('email') }}"
                       maxlength="155"
                       required
                       placeholder="petugas@perpustakaan.test"
                       class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
            </div>

            <div>
                <label for="create_password" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Password
                </label>
                <input type="password"
                       id="create_password"
                       name="password"
                       minlength="6"
                       maxlength="255"
                       required
                       placeholder="Minimal 6 karakter"
                       class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
            </div>

            <div>
                <label for="create_status" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Status Akun
                </label>
                <select id="create_status"
                        name="status"
                        required
                        class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                    <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                <button type="button"
                        onclick="closeModal('modalTambahPetugas')"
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

<!-- Modal Edit Petugas -->
<div id="modalEditPetugas"
     class="fixed inset-0 z-50 hidden items-center justify-center p-4 overflow-y-auto bg-slate-950/60 backdrop-blur-[2px]">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-md overflow-hidden my-auto">
        <div class="px-5 py-3.5 bg-gradient-to-r from-blue-700 to-indigo-900 text-white flex items-center justify-between">
            <h4 class="font-bold text-sm">Edit Data Petugas</h4>
            <button type="button" onclick="closeModal('modalEditPetugas')" class="text-blue-100 hover:text-white text-xl leading-none cursor-pointer">&times;</button>
        </div>

        <form id="formEditPetugas" method="POST" class="px-5 py-4 space-y-3.5">
            @csrf
            @method('PUT')

            <div>
                <label for="editNama" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Nama Petugas
                </label>
                <input type="text"
                       id="editNama"
                       name="nama"
                       maxlength="100"
                       required
                       class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
            </div>

            <div>
                <label for="editEmail" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Email
                </label>
                <input type="email"
                       id="editEmail"
                       name="email"
                       maxlength="155"
                       required
                       class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
            </div>

            <div>
                <label for="editPassword" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Password Baru <span class="font-normal lowercase text-slate-400">(opsional)</span>
                </label>
                <input type="password"
                       id="editPassword"
                       name="password"
                       minlength="6"
                       maxlength="255"
                       placeholder="Kosongkan jika tidak diubah"
                       class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
            </div>

            <div>
                <label for="editStatus" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Status Akun
                </label>
                <select id="editStatus"
                        name="status"
                        required
                        class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>

            <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                <button type="button"
                        onclick="closeModal('modalEditPetugas')"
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
    const updateUrlTemplate = "{{ route('admin.petugas.update', ':id') }}";

    function escapeHtml(text) {
        return String(text)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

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

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeModal('modalTambahPetugas');
            closeModal('modalEditPetugas');
        }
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
            const namaPetugas = escapeHtml($(this).data('name') || 'akun petugas ini');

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