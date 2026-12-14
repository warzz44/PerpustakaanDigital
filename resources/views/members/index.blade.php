@extends('layouts.app')

@section('title', 'Data Anggota - Perpustakaan Digital')
@section('header', 'Data Anggota')

@section('content')
<!-- Header Halaman & Tombol Tambah -->
<div class="bg-white rounded-xl border border-slate-200/90 p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h3 class="text-lg font-bold text-slate-900">Manajemen Data Anggota</h3>
        <p class="text-sm text-slate-500 mt-0.5">Kelola identitas anggota, kontak, status keanggotaan, dan masa berlaku kartu.</p>
    </div>
    <button type="button" onclick="openCreateModal()"
            class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium px-4 py-2.5 transition cursor-pointer shrink-0">
        <span>+ Tambah Anggota</span>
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
        <table id="membersTable" class="w-full text-sm text-left">
            <thead class="bg-slate-50/80 text-[11px] uppercase tracking-wider text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3 font-semibold w-14">No</th>
                    <th class="px-4 py-3 font-semibold">Kode / NIS</th>
                    <th class="px-4 py-3 font-semibold">Nama Anggota</th>
                    <th class="px-4 py-3 font-semibold">Kontak</th>
                    <th class="px-4 py-3 font-semibold">Status</th>
                    <th class="px-4 py-3 font-semibold w-40 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($members as $member)
                @php
                    $status = strtolower($member->status ?? 'aktif');
                    $badgeClass = match ($status) {
                        'aktif'     => 'bg-emerald-50 border-emerald-200 text-emerald-700',
                        'nonaktif'  => 'bg-slate-100 border-slate-200 text-slate-700',
                        'diblokir'  => 'bg-rose-50 border-rose-200 text-rose-700',
                        default     => 'bg-amber-50 border-amber-200 text-amber-700',
                    };
                    $statusLabel = match ($status) {
                        'aktif'     => 'Aktif',
                        'nonaktif'  => 'Nonaktif',
                        'diblokir'  => 'Diblokir',
                        default     => ucfirst($status),
                    };
                    $editPayload = [
                        'id' => $member->id,
                        'kode_anggota' => $member->kode_anggota,
                        'nama' => $member->nama,
                        'email' => $member->email,
                        'no_hp' => $member->no_hp,
                        'alamat' => $member->alamat,
                        'status' => $member->status ?? 'aktif',
                    ];
                @endphp
                <tr class="hover:bg-slate-50/80 transition">
                    <td class="px-4 py-3.5 text-slate-500">
                        {{ $loop->iteration }}
                    </td>
                    <td class="px-4 py-3.5 font-mono font-semibold text-slate-900 whitespace-nowrap">
                        {{ $member->kode_anggota }}
                    </td>
                    <td class="px-4 py-3.5">
                        <div class="font-semibold text-slate-900">{{ $member->nama }}</div>
                        <div class="text-xs text-slate-500 truncate max-w-[240px]">{{ $member->alamat ?: '-' }}</div>
                    </td>
                    <td class="px-4 py-3.5 text-slate-700">
                        <div class="text-xs font-medium text-slate-800">{{ $member->no_hp ?: '-' }}</div>
                        <div class="text-xs text-slate-500 truncate max-w-[200px]">{{ $member->email ?: '-' }}</div>
                    </td>
                    <td class="px-4 py-3.5 whitespace-nowrap">
                        <span class="inline-flex items-center rounded-md border text-xs font-semibold px-2.5 py-0.5 {{ $badgeClass }}">
                            {{ $statusLabel }}
                        </span>
                    </td>
                    <td class="px-4 py-3.5 text-right space-x-1.5 whitespace-nowrap">
                        <button type="button"
                                onclick='openEditModal(@json($editPayload))'
                                class="inline-flex items-center rounded-lg border border-slate-200 bg-white hover:bg-amber-50 hover:text-amber-700 hover:border-amber-200 text-slate-700 text-xs font-medium px-3 py-1.5 transition cursor-pointer">
                            Edit
                        </button>
                        <form action="{{ route('admin.members.destroy', $member->id) }}" method="POST"
                              class="inline form-delete" data-name="{{ $member->kode_anggota }} - {{ $member->nama }}">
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
<!-- Modal Tambah Anggota -->
<div id="createModal"
     style="background-color: rgba(15, 23, 42, 0.55);"
     class="fixed inset-0 z-50 hidden items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-xl border border-slate-200 shadow-xl w-full max-w-lg overflow-hidden my-auto">
        <div class="px-4 py-2.5 border-b border-slate-200 flex items-center justify-between">
            <h4 class="font-bold text-slate-900 text-sm">Tambah Anggota</h4>
            <button type="button" onclick="closeCreateModal()" class="text-slate-400 hover:text-slate-700 text-xl leading-none cursor-pointer">&times;</button>
        </div>
        <form action="{{ route('admin.members.store') }}" method="POST" class="px-4 py-3 space-y-3">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="create_kode_anggota" class="block text-xs font-semibold text-slate-700 mb-1">
                        Kode Anggota / NIS
                    </label>
                    <input type="text" id="create_kode_anggota" name="kode_anggota"
                           value="{{ old('kode_anggota') }}" maxlength="50" required placeholder="AGT-001"
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm font-mono text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
                <div>
                    <label for="create_nama" class="block text-xs font-semibold text-slate-700 mb-1">
                        Nama Lengkap
                    </label>
                    <input type="text" id="create_nama" name="nama"
                           value="{{ old('nama') }}" maxlength="120" required placeholder="Nama anggota"
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="create_no_hp" class="block text-xs font-semibold text-slate-700 mb-1">
                        No. HP / WhatsApp
                    </label>
                    <input type="text" id="create_no_hp" name="no_hp"
                           value="{{ old('no_hp') }}" maxlength="25" placeholder="08xxxxxxxxxx"
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
                <div>
                    <label for="create_email" class="block text-xs font-semibold text-slate-700 mb-1">
                        Email (Opsional)
                    </label>
                    <input type="email" id="create_email" name="email"
                           value="{{ old('email') }}" maxlength="120" placeholder="anggota@email.com"
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
            </div>

            <div>
                <label for="create_status" class="block text-xs font-semibold text-slate-700 mb-1">
                    Status Keanggotaan
                </label>
                <select id="create_status" name="status"
                        class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                    <option value="aktif" {{ old('status', 'aktif') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ old('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    <option value="diblokir" {{ old('status') === 'diblokir' ? 'selected' : '' }}>Diblokir</option>
                </select>
            </div>

            <div>
                <label for="create_alamat" class="block text-xs font-semibold text-slate-700 mb-1">
                    Alamat (Opsional)
                </label>
                <textarea id="create_alamat" name="alamat" rows="2" placeholder="Alamat domisili anggota"
                          class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">{{ old('alamat') }}</textarea>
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

<!-- Modal Edit Anggota -->
<div id="editModal"
     style="background-color: rgba(15, 23, 42, 0.55);"
     class="fixed inset-0 z-50 hidden items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-xl border border-slate-200 shadow-xl w-full max-w-lg overflow-hidden my-auto">
        <div class="px-4 py-2.5 border-b border-slate-200 flex items-center justify-between">
            <h4 class="font-bold text-slate-900 text-sm">Edit Anggota</h4>
            <button type="button" onclick="closeEditModal()" class="text-slate-400 hover:text-slate-700 text-xl leading-none cursor-pointer">&times;</button>
        </div>
        <form id="editForm" method="POST" class="px-4 py-3 space-y-3">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="edit_kode_anggota" class="block text-xs font-semibold text-slate-700 mb-1">
                        Kode Anggota / NIS
                    </label>
                    <input type="text" id="edit_kode_anggota" name="kode_anggota" maxlength="50" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm font-mono text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
                <div>
                    <label for="edit_nama" class="block text-xs font-semibold text-slate-700 mb-1">
                        Nama Lengkap
                    </label>
                    <input type="text" id="edit_nama" name="nama" maxlength="120" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="edit_no_hp" class="block text-xs font-semibold text-slate-700 mb-1">
                        No. HP / WhatsApp
                    </label>
                    <input type="text" id="edit_no_hp" name="no_hp" maxlength="25"
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
                <div>
                    <label for="edit_email" class="block text-xs font-semibold text-slate-700 mb-1">
                        Email (Opsional)
                    </label>
                    <input type="email" id="edit_email" name="email" maxlength="120"
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
            </div>

            <div>
                <label for="edit_status" class="block text-xs font-semibold text-slate-700 mb-1">
                    Status Keanggotaan
                </label>
                <select id="edit_status" name="status"
                        class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Nonaktif</option>
                    <option value="diblokir">Diblokir</option>
                </select>
            </div>

            <div>
                <label for="edit_alamat" class="block text-xs font-semibold text-slate-700 mb-1">
                    Alamat (Opsional)
                </label>
                <textarea id="edit_alamat" name="alamat" rows="2"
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
        $('#membersTable').DataTable({
            responsive: true,
            pageLength: 10,
            columnDefs: [
                { orderable: false, targets: [0, 5] }
            ],
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ anggota",
                infoEmpty: "Menampilkan 0 anggota",
                infoFiltered: "(disaring dari _MAX_ total anggota)",
                zeroRecords: "Data anggota tidak ditemukan",
                emptyTable: "Belum ada data anggota",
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
            const namaAnggota = $(this).data('name') || 'anggota ini';

            Swal.fire({
                title: 'Hapus Anggota?',
                html: `Anggota <strong>${namaAnggota}</strong> akan dihapus dari daftar.`,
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
    const updateUrlTemplate = "{{ route('admin.members.update', ':id') }}";

    function openCreateModal() {
        createModal.classList.remove('hidden');
        createModal.classList.add('flex');
        document.getElementById('create_kode_anggota')?.focus();
    }

    function closeCreateModal() {
        createModal.classList.add('hidden');
        createModal.classList.remove('flex');
    }

    function openEditModal(member) {
        editForm.action = updateUrlTemplate.replace(':id', member.id);
        document.getElementById('edit_kode_anggota').value = member.kode_anggota ?? '';
        document.getElementById('edit_nama').value = member.nama ?? '';
        document.getElementById('edit_no_hp').value = member.no_hp ?? '';
        document.getElementById('edit_email').value = member.email ?? '';
        document.getElementById('edit_status').value = member.status ?? 'aktif';
        document.getElementById('edit_alamat').value = member.alamat ?? '';

        editModal.classList.remove('hidden');
        editModal.classList.add('flex');
        document.getElementById('edit_kode_anggota')?.focus();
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