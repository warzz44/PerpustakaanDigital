@extends('layouts.app')

@section('title', 'Data Member - Perpustakaan Digital')
@section('header', 'Data Member')

@section('content')
<!-- Header Halaman & Tombol Tambah -->
<div class="bg-white rounded-xl border border-slate-200/90 p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h3 class="text-lg font-bold text-slate-900">Manajemen Data Member</h3>
        <p class="text-sm text-slate-500 mt-0.5">Kelola data anggota, kartu member, limit pinjam, dan persetujuan pendaftaran baru.</p>
    </div>
    <button type="button" onclick="openCreateModal()"
            class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium px-4 py-2.5 transition cursor-pointer shrink-0">
        <span>+ Tambah Member</span>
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

<!-- Filter Server-Side -->
<div class="bg-white rounded-xl border border-slate-200/90 p-4">
    <form method="GET" action="{{ route('admin.members.index') }}" class="flex flex-wrap items-center gap-2.5">
        <label for="filter_search" class="text-xs font-semibold text-slate-700 shrink-0">Pencarian:</label>
        <input type="text"
               id="filter_search"
               name="search"
               value="{{ request('search') }}"
               placeholder="No kartu, nama, email, no telp..."
               class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 w-full sm:w-60">

        <label for="filter_jk" class="text-xs font-semibold text-slate-700 shrink-0">Gender:</label>
        <select id="filter_jk"
                name="jenis_kelamin"
                class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 w-full sm:w-36">
            <option value="">-- Semua --</option>
            <option value="L" {{ request('jenis_kelamin') === 'L' ? 'selected' : '' }}>Laki-laki</option>
            <option value="P" {{ request('jenis_kelamin') === 'P' ? 'selected' : '' }}>Perempuan</option>
        </select>

        <label for="filter_status" class="text-xs font-semibold text-slate-700 shrink-0">Status Akun:</label>
        <select id="filter_status"
                name="status"
                class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 w-full sm:w-44">
            <option value="">-- Semua --</option>
            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Menunggu Persetujuan</option>
            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
        </select>

        <div class="flex items-center gap-2">
            <button type="submit"
                    class="rounded-lg bg-slate-800 hover:bg-slate-900 text-white text-xs font-medium px-3.5 py-2 transition cursor-pointer">
                Terapkan
            </button>
            @if (request('search') || request('jenis_kelamin') || request('status'))
                <a href="{{ route('admin.members.index') }}"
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
        <table id="membersTable" class="w-full text-sm text-left">
            <thead class="bg-slate-50/80 text-[11px] uppercase tracking-wider text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3 font-semibold w-12">No</th>
                    <th class="px-4 py-3 font-semibold">No. Kartu</th>
                    <th class="px-4 py-3 font-semibold">Nama &amp; Alamat</th>
                    <th class="px-4 py-3 font-semibold">Kontak</th>
                    <th class="px-4 py-3 font-semibold">Gender / Limit</th>
                    <th class="px-4 py-3 font-semibold">Status Akun</th>
                    <th class="px-4 py-3 font-semibold w-52 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($members as $member)
                @php
                    $accountStatus = strtolower($member->user?->status ?? 'inactive');
                    $isActive = $accountStatus === 'active';
                    $badgeClass = $isActive
                        ? 'bg-emerald-50 border-emerald-200 text-emerald-700'
                        : 'bg-amber-50 border-amber-200 text-amber-700';

                    $editPayload = [
                        'id'                => $member->id,
                        'nama'              => $member->user?->nama ?? '',
                        'email'             => $member->user?->email ?? '',
                        'status'            => $member->user?->status ?? 'inactive',
                        'no_kartu_member'   => $member->no_kartu_member,
                        'limit_pinjam_buku' => $member->limit_pinjam_buku,
                        'jenis_kelamin'     => $member->jenis_kelamin,
                        'no_telp'           => $member->no_telp,
                        'alamat'            => $member->alamat,
                    ];
                @endphp
                <tr class="hover:bg-slate-50/80 transition">
                    <td class="px-4 py-3.5 text-slate-500">
                        {{ $loop->iteration }}
                    </td>
                    <td class="px-4 py-3.5 font-mono font-semibold text-slate-900 whitespace-nowrap">
                        {{ $member->no_kartu_member }}
                    </td>
                    <td class="px-4 py-3.5">
                        <div class="font-semibold text-slate-900">{{ $member->user?->nama ?? '-' }}</div>
                        <div class="text-xs text-slate-500 truncate max-w-[220px]">{{ $member->alamat ?: '-' }}</div>
                    </td>
                    <td class="px-4 py-3.5 text-slate-700">
                        <div class="text-xs font-medium text-slate-800">{{ $member->no_telp ?: '-' }}</div>
                        <div class="text-xs text-slate-500 truncate max-w-[190px]">{{ $member->user?->email ?? '-' }}</div>
                    </td>
                    <td class="px-4 py-3.5 whitespace-nowrap">
                        <div class="text-xs font-semibold text-slate-800">
                            {{ $member->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                        </div>
                        <div class="text-xs text-slate-500">Maks. {{ $member->limit_pinjam_buku }} buku</div>
                    </td>
                    <td class="px-4 py-3.5 whitespace-nowrap">
                        <span class="inline-flex items-center rounded-md border text-xs font-semibold px-2.5 py-0.5 {{ $badgeClass }}">
                            {{ $isActive ? 'Active' : 'Menunggu Persetujuan' }}
                        </span>
                    </td>
                    <td class="px-4 py-3.5 text-right space-x-1 whitespace-nowrap">
                        @if (! $isActive)
                            <form action="{{ route('admin.members.approve', $member->id) }}"
                                  method="POST"
                                  class="inline form-approve"
                                  data-name="{{ $member->user?->nama ?? $member->no_kartu_member }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="inline-flex items-center rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-2.5 py-1.5 transition cursor-pointer">
                                    Setujui
                                </button>
                            </form>
                        @endif

                        <button type="button"
                                onclick='openEditModal(@json($editPayload))'
                                class="inline-flex items-center rounded-lg border border-slate-200 bg-white hover:bg-amber-50 hover:text-amber-700 hover:border-amber-200 text-slate-700 text-xs font-medium px-2.5 py-1.5 transition cursor-pointer">
                            Edit
                        </button>

                        <form action="{{ route('admin.members.destroy', $member->id) }}"
                              method="POST"
                              class="inline form-delete"
                              data-name="{{ $member->no_kartu_member }} - {{ $member->user?->nama ?? '' }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="inline-flex items-center rounded-lg border border-slate-200 bg-white hover:bg-rose-50 hover:text-rose-700 hover:border-rose-200 text-slate-700 text-xs font-medium px-2.5 py-1.5 transition cursor-pointer">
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
<!-- Modal Tambah Member -->
<div id="createModal"
     style="background-color: rgba(15, 23, 42, 0.55);"
     class="fixed inset-0 z-50 hidden items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-xl border border-slate-200 shadow-xl w-full max-w-lg overflow-hidden my-auto">
        <div class="px-4 py-2.5 border-b border-slate-200 flex items-center justify-between">
            <h4 class="font-bold text-slate-900 text-sm">Tambah Data Member</h4>
            <button type="button" onclick="closeCreateModal()" class="text-slate-400 hover:text-slate-700 text-xl leading-none cursor-pointer">&times;</button>
        </div>

        <form action="{{ route('admin.members.store') }}" method="POST" class="px-4 py-3 space-y-3">
            @csrf

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Sumber Akun Pengguna</label>
                <div class="grid grid-cols-2 gap-2">
                    <label class="flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-xs font-medium cursor-pointer hover:bg-slate-50">
                        <input type="radio" name="mode_akun" value="new" {{ old('mode_akun', 'new') === 'new' ? 'checked' : '' }} onchange="toggleModeAkun('new')">
                        <span>Buat Akun Baru</span>
                    </label>
                    <label class="flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-xs font-medium cursor-pointer hover:bg-slate-50">
                        <input type="radio" name="mode_akun" value="existing" {{ old('mode_akun') === 'existing' ? 'checked' : '' }} onchange="toggleModeAkun('existing')">
                        <span>Pilih Akun yang Ada</span>
                    </label>
                </div>
            </div>

            <div id="sectionExistingUser" class="{{ old('mode_akun') === 'existing' ? '' : 'hidden' }}">
                <label for="create_user_id" class="block text-xs font-semibold text-slate-700 mb-1">
                    Pilih Akun User
                </label>
                <select id="create_user_id" name="user_id"
                        class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                    <option value="">-- Pilih User --</option>
                    @foreach ($availableUsers as $u)
                        <option value="{{ $u->id }}" {{ (string) old('user_id') === (string) $u->id ? 'selected' : '' }}>
                            {{ $u->nama }} ({{ $u->email }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div id="sectionNewUser" class="space-y-3 {{ old('mode_akun') === 'existing' ? 'hidden' : '' }}">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="create_nama" class="block text-xs font-semibold text-slate-700 mb-1">
                            Nama Lengkap
                        </label>
                        <input type="text" id="create_nama" name="nama"
                               value="{{ old('nama') }}" maxlength="100" placeholder="Nama lengkap anggota"
                               class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                    </div>
                    <div>
                        <label for="create_email" class="block text-xs font-semibold text-slate-700 mb-1">
                            Email
                        </label>
                        <input type="email" id="create_email" name="email"
                               value="{{ old('email') }}" maxlength="155" placeholder="anggota@email.com"
                               class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                    </div>
                </div>

                <div>
                    <label for="create_password" class="block text-xs font-semibold text-slate-700 mb-1">
                        Password
                    </label>
                    <input type="password" id="create_password" name="password"
                           minlength="6" placeholder="Minimal 6 karakter"
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1 border-t border-slate-100">
                <div>
                    <label for="create_no_kartu_member" class="block text-xs font-semibold text-slate-700 mb-1">
                        No. Kartu Member
                    </label>
                    <input type="text" id="create_no_kartu_member" name="no_kartu_member"
                           value="{{ old('no_kartu_member', $nextNoKartu) }}" maxlength="10" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm font-mono text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
                <div>
                    <label for="create_limit_pinjam_buku" class="block text-xs font-semibold text-slate-700 mb-1">
                        Limit Pinjam Buku
                    </label>
                    <input type="number" id="create_limit_pinjam_buku" name="limit_pinjam_buku"
                           value="{{ old('limit_pinjam_buku', 3) }}" min="1" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="create_jenis_kelamin" class="block text-xs font-semibold text-slate-700 mb-1">
                        Jenis Kelamin
                    </label>
                    <select id="create_jenis_kelamin" name="jenis_kelamin" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                        <option value="L" {{ old('jenis_kelamin', 'L') === 'L' ? 'selected' : '' }}>Laki-laki (L)</option>
                        <option value="P" {{ old('jenis_kelamin') === 'P' ? 'selected' : '' }}>Perempuan (P)</option>
                    </select>
                </div>
                <div>
                    <label for="create_no_telp" class="block text-xs font-semibold text-slate-700 mb-1">
                        No. Telepon
                    </label>
                    <input type="text" id="create_no_telp" name="no_telp"
                           value="{{ old('no_telp') }}" maxlength="13" placeholder="08xxxxxxxxxx"
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
            </div>

            <div>
                <label for="create_alamat" class="block text-xs font-semibold text-slate-700 mb-1">
                    Alamat (Opsional)
                </label>
                <textarea id="create_alamat" name="alamat" rows="2" placeholder="Alamat domisili member"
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

<!-- Modal Edit Member -->
<div id="editModal"
     style="background-color: rgba(15, 23, 42, 0.55);"
     class="fixed inset-0 z-50 hidden items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-xl border border-slate-200 shadow-xl w-full max-w-lg overflow-hidden my-auto">
        <div class="px-4 py-2.5 border-b border-slate-200 flex items-center justify-between">
            <h4 class="font-bold text-slate-900 text-sm">Edit Data Member</h4>
            <button type="button" onclick="closeEditModal()" class="text-slate-400 hover:text-slate-700 text-xl leading-none cursor-pointer">&times;</button>
        </div>

        <form id="editForm" method="POST" class="px-4 py-3 space-y-3">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="edit_nama" class="block text-xs font-semibold text-slate-700 mb-1">
                        Nama Lengkap
                    </label>
                    <input type="text" id="edit_nama" name="nama" maxlength="100" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
                <div>
                    <label for="edit_email" class="block text-xs font-semibold text-slate-700 mb-1">
                        Email
                    </label>
                    <input type="email" id="edit_email" name="email" maxlength="155" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="edit_no_kartu_member" class="block text-xs font-semibold text-slate-700 mb-1">
                        No. Kartu Member
                    </label>
                    <input type="text" id="edit_no_kartu_member" name="no_kartu_member" maxlength="10" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm font-mono text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
                <div>
                    <label for="edit_limit_pinjam_buku" class="block text-xs font-semibold text-slate-700 mb-1">
                        Limit Pinjam Buku
                    </label>
                    <input type="number" id="edit_limit_pinjam_buku" name="limit_pinjam_buku" min="1" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label for="edit_jenis_kelamin" class="block text-xs font-semibold text-slate-700 mb-1">
                        Jenis Kelamin
                    </label>
                    <select id="edit_jenis_kelamin" name="jenis_kelamin" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                        <option value="L">Laki-laki (L)</option>
                        <option value="P">Perempuan (P)</option>
                    </select>
                </div>
                <div>
                    <label for="edit_no_telp" class="block text-xs font-semibold text-slate-700 mb-1">
                        No. Telepon
                    </label>
                    <input type="text" id="edit_no_telp" name="no_telp" maxlength="13"
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
                <div>
                    <label for="edit_status" class="block text-xs font-semibold text-slate-700 mb-1">
                        Status Akun
                    </label>
                    <select id="edit_status" name="status"
                            class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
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
                { orderable: false, targets: [0, 6] }
            ],
            language: {
                search: 'Cari:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ member',
                infoEmpty: 'Menampilkan 0 member',
                infoFiltered: '(disaring dari _MAX_ total member)',
                zeroRecords: 'Data member tidak ditemukan',
                emptyTable: 'Belum ada data member',
                paginate: {
                    first: 'Awal',
                    last: 'Akhir',
                    next: 'Berikutnya',
                    previous: 'Sebelumnya'
                }
            }
        });

        $(document).on('submit', '.form-approve', function (e) {
            e.preventDefault();
            const form = this;
            const namaMember = $(this).data('name') || 'member ini';

            Swal.fire({
                title: 'Setujui Pendaftaran Member?',
                html: `Akun <strong>${namaMember}</strong> akan diaktifkan dan dapat langsung login.`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#059669',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Setujui',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });

        $(document).on('submit', '.form-delete', function (e) {
            e.preventDefault();
            const form = this;
            const namaAnggota = $(this).data('name') || 'member ini';

            Swal.fire({
                title: 'Hapus Member?',
                html: `Member <strong>${namaAnggota}</strong> akan dihapus dari daftar.`,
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

    function toggleModeAkun(mode) {
        const sectionNew = document.getElementById('sectionNewUser');
        const sectionExisting = document.getElementById('sectionExistingUser');

        if (mode === 'existing') {
            sectionNew.classList.add('hidden');
            sectionExisting.classList.remove('hidden');
        } else {
            sectionExisting.classList.add('hidden');
            sectionNew.classList.remove('hidden');
        }
    }

    function openCreateModal() {
        createModal.classList.remove('hidden');
        createModal.classList.add('flex');
        document.getElementById('create_nama')?.focus();
    }

    function closeCreateModal() {
        createModal.classList.add('hidden');
        createModal.classList.remove('flex');
    }

    function openEditModal(member) {
        editForm.action = updateUrlTemplate.replace(':id', member.id);
        document.getElementById('edit_nama').value = member.nama ?? '';
        document.getElementById('edit_email').value = member.email ?? '';
        document.getElementById('edit_no_kartu_member').value = member.no_kartu_member ?? '';
        document.getElementById('edit_limit_pinjam_buku').value = member.limit_pinjam_buku ?? 3;
        document.getElementById('edit_jenis_kelamin').value = member.jenis_kelamin ?? 'L';
        document.getElementById('edit_no_telp').value = member.no_telp ?? '';
        document.getElementById('edit_status').value = member.status ?? 'active';
        document.getElementById('edit_alamat').value = member.alamat ?? '';

        editModal.classList.remove('hidden');
        editModal.classList.add('flex');
        document.getElementById('edit_nama')?.focus();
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