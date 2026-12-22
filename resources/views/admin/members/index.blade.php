@extends('layouts.app')

@section('title', 'Data Member - Perpustakaan Digital')
@section('header', 'Data Member')

@section('content')
@php
    $totalMembers = $members->count();
    $totalPending = $members->filter(fn ($m) => strtolower($m->user?->status ?? 'active') !== 'active')->count();
    $hasFilter = request()->filled('search') || request()->filled('jenis_kelamin') || request()->filled('status');
@endphp

<!-- Header Halaman & Ringkasan -->
<div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-blue-700 via-blue-800 to-indigo-950 text-white p-5 sm:p-6 shadow-sm">
    <div class="pointer-events-none absolute -right-12 -top-12 w-52 h-52 rounded-full bg-sky-400/15 blur-2xl"></div>
    <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
        <div class="space-y-1.5">
            <div class="inline-flex items-center gap-2 rounded-full bg-white/10 border border-white/15 px-3 py-1 text-[11px] font-semibold text-sky-100">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                <span>Pengguna &amp; Keanggotaan</span>
            </div>
            <h3 class="text-xl sm:text-2xl font-extrabold tracking-tight">Manajemen Data Member</h3>
            <p class="text-sm text-blue-100/90 max-w-2xl">
                Tambah akun login (<code class="text-white">users.status</code>: active/inactive, role otomatis <strong class="text-white">Anggota</strong>) sekaligus biodata member dalam satu form.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
            <div class="hidden sm:flex items-center gap-3 rounded-xl bg-white/10 border border-white/15 px-3.5 py-2 text-xs">
                <div>
                    <span class="block text-blue-200/80 text-[10px] uppercase tracking-wider">Total</span>
                    <strong class="text-sm font-extrabold text-white">{{ number_format($totalMembers) }}</strong>
                </div>
                <span class="h-6 w-px bg-white/15"></span>
                <div>
                    <span class="block text-blue-200/80 text-[10px] uppercase tracking-wider">Pending</span>
                    <strong class="text-sm font-extrabold {{ $totalPending > 0 ? 'text-amber-300' : 'text-emerald-300' }}">{{ number_format($totalPending) }}</strong>
                </div>
            </div>

            <button type="button" onclick="openCreateModal()"
                    class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-white hover:bg-blue-50 text-blue-900 text-sm font-bold px-4 py-2.5 shadow-sm transition cursor-pointer shrink-0">
                <span>+ Tambah Member</span>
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

<!-- Filter Server-Side -->
<div class="bg-white rounded-2xl border border-slate-200/90 p-4 shadow-sm">
    <form method="GET" action="{{ route('admin.members.index') }}" class="flex flex-wrap items-center gap-2.5">
        <label for="filter_search" class="text-xs font-bold uppercase tracking-wider text-slate-500 shrink-0">Pencarian:</label>
        <input type="text"
               id="filter_search"
               name="search"
               value="{{ request('search') }}"
               placeholder="No kartu, nama, email, no telp..."
               class="rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 transition w-full sm:w-60">

        <label for="filter_jk" class="text-xs font-bold uppercase tracking-wider text-slate-500 shrink-0 sm:ml-1">Gender:</label>
        <select id="filter_jk"
                name="jenis_kelamin"
                class="rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 transition w-full sm:w-36">
            <option value="">-- Semua --</option>
            <option value="L" {{ request('jenis_kelamin') === 'L' ? 'selected' : '' }}>Laki-laki</option>
            <option value="P" {{ request('jenis_kelamin') === 'P' ? 'selected' : '' }}>Perempuan</option>
        </select>

        <label for="filter_status" class="text-xs font-bold uppercase tracking-wider text-slate-500 shrink-0 sm:ml-1">Status Akun:</label>
        <select id="filter_status"
                name="status"
                class="rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 transition w-full sm:w-44">
            <option value="">-- Semua --</option>
            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive (Menunggu Persetujuan)</option>
        </select>

        <div class="flex items-center gap-2">
            <button type="submit"
                    class="rounded-xl bg-gradient-to-r from-blue-700 to-indigo-900 hover:from-blue-800 hover:to-indigo-950 text-white text-xs font-semibold px-4 py-2.5 shadow-sm transition cursor-pointer">
                Terapkan
            </button>
            @if ($hasFilter)
                <a href="{{ route('admin.members.index') }}"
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
        <table id="membersTable" class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3 font-bold w-12">No</th>
                    <th class="px-4 py-3 font-bold">No. Kartu</th>
                    <th class="px-4 py-3 font-bold">Nama &amp; Alamat</th>
                    <th class="px-4 py-3 font-bold">Kontak</th>
                    <th class="px-4 py-3 font-bold">Gender / Limit</th>
                    <th class="px-4 py-3 font-bold">Status Akun</th>
                    <th class="px-4 py-3 font-bold w-52 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($members as $member)
                @php
                    $accountStatus = strtolower($member->user?->status ?? 'active');
                    $isActive = $accountStatus === 'active';
                    $badgeClass = $isActive
                        ? 'bg-emerald-50 border-emerald-200 text-emerald-700'
                        : 'bg-amber-50 border-amber-200 text-amber-700';

                    $editPayload = [
                        'id'                => $member->id,
                        'nama'              => $member->user?->nama ?? '',
                        'email'             => $member->user?->email ?? '',
                        'status'            => $isActive ? 'active' : 'inactive',
                        'no_kartu_member'   => $member->no_kartu_member,
                        'limit_pinjam_buku' => $member->limit_pinjam_buku,
                        'jenis_kelamin'     => $member->jenis_kelamin,
                        'no_telp'           => $member->no_telp,
                        'alamat'            => $member->alamat,
                    ];
                @endphp
                <tr class="hover:bg-blue-50/35 transition align-middle">
                    <td class="px-4 py-3.5 text-slate-400 font-semibold">
                        {{ $loop->iteration }}
                    </td>
                    <td class="px-4 py-3.5 whitespace-nowrap">
                        <span class="inline-flex items-center rounded-lg bg-slate-100 border border-slate-200/90 px-2.5 py-1 font-mono text-xs font-bold text-slate-900">
                            {{ $member->no_kartu_member }}
                        </span>
                    </td>
                    <td class="px-4 py-3.5">
                        <div class="font-bold text-slate-900">{{ $member->user?->nama ?? '-' }}</div>
                        <div class="text-xs text-slate-500 truncate max-w-[220px]">{{ $member->alamat ?: '-' }}</div>
                    </td>
                    <td class="px-4 py-3.5 text-slate-700">
                        <div class="text-xs font-semibold text-slate-800">{{ $member->no_telp ?: '-' }}</div>
                        <div class="text-xs text-slate-500 truncate max-w-[190px]">{{ $member->user?->email ?? '-' }}</div>
                    </td>
                    <td class="px-4 py-3.5 whitespace-nowrap">
                        <div class="text-xs font-semibold text-slate-800">
                            {{ $member->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                        </div>
                        <div class="text-xs text-slate-500">Maks. {{ $member->limit_pinjam_buku }} buku</div>
                    </td>
                    <td class="px-4 py-3.5 whitespace-nowrap">
                        <span class="inline-flex items-center rounded-full border text-[11px] font-bold px-2.5 py-0.5 {{ $badgeClass }}">
                            {{ $isActive ? 'Active' : 'Inactive' }}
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
                                        class="inline-flex items-center rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-2.5 py-1.5 transition cursor-pointer">
                                    Setujui
                                </button>
                            </form>
                        @endif

                        <button type="button"
                                onclick='openEditModal(@json($editPayload))'
                                class="inline-flex items-center rounded-xl border border-slate-200 bg-white hover:bg-amber-50 hover:text-amber-700 hover:border-amber-200 text-slate-700 text-xs font-semibold px-2.5 py-1.5 transition cursor-pointer">
                            Edit
                        </button>

                        <form action="{{ route('admin.members.destroy', $member->id) }}"
                              method="POST"
                              class="inline form-delete"
                              data-name="{{ $member->no_kartu_member }} - {{ $member->user?->nama ?? '' }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="inline-flex items-center rounded-xl border border-slate-200 bg-white hover:bg-rose-50 hover:text-rose-700 hover:border-rose-200 text-slate-700 text-xs font-semibold px-2.5 py-1.5 transition cursor-pointer">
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
<!-- Modal Tambah Member (Sekaligus Akun Role Anggota) -->
<div id="createModal"
     class="fixed inset-0 z-50 hidden items-center justify-center p-4 overflow-y-auto bg-slate-950/60 backdrop-blur-[2px]">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-lg overflow-hidden my-auto">
        <div class="px-5 py-3.5 bg-gradient-to-r from-blue-700 to-indigo-900 text-white flex items-center justify-between">
            <div>
                <h4 class="font-bold text-sm">Tambah Data Member &amp; Akun</h4>
                <p class="text-[11px] text-blue-100/90">Akun baru otomatis dibuat dengan role <strong>Anggota</strong>.</p>
            </div>
            <button type="button" onclick="closeCreateModal()" class="text-blue-100 hover:text-white text-xl leading-none cursor-pointer">&times;</button>
        </div>

        <form action="{{ route('admin.members.store') }}" method="POST" class="px-5 py-4 space-y-3.5">
            @csrf

            <!-- Bagian Akun Login Baru -->
            <div class="rounded-xl border border-blue-100 bg-blue-50/50 p-3.5 space-y-3">
                <p class="text-[11px] font-bold uppercase tracking-wider text-blue-800">Informasi Akun Login</p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="create_nama" class="block text-xs font-semibold text-slate-700 mb-1">
                            Nama Lengkap
                        </label>
                        <input type="text" id="create_nama" name="nama"
                               value="{{ old('nama') }}" maxlength="100" required placeholder="Nama lengkap anggota"
                               class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                    </div>
                    <div>
                        <label for="create_email" class="block text-xs font-semibold text-slate-700 mb-1">
                            Email Login
                        </label>
                        <input type="email" id="create_email" name="email"
                               value="{{ old('email') }}" maxlength="155" required placeholder="anggota@email.com"
                               class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="create_password" class="block text-xs font-semibold text-slate-700 mb-1">
                            Password
                        </label>
                        <input type="password" id="create_password" name="password"
                               minlength="6" required placeholder="Minimal 6 karakter"
                               class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                    </div>
                    <div>
                        <label for="create_status" class="block text-xs font-semibold text-slate-700 mb-1">
                            Status Akun
                        </label>
                        <select id="create_status" name="status" required
                                class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                            <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Bagian Biodata Member -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="create_no_kartu_member" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        No. Kartu Member
                    </label>
                    <input type="text" id="create_no_kartu_member" name="no_kartu_member"
                           value="{{ old('no_kartu_member', $nextNoKartu) }}" maxlength="10" required
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-mono font-semibold text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
                <div>
                    <label for="create_limit_pinjam_buku" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Limit Pinjam Buku
                    </label>
                    <input type="number" id="create_limit_pinjam_buku" name="limit_pinjam_buku"
                           value="{{ old('limit_pinjam_buku', 3) }}" min="1" required
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="create_jenis_kelamin" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Jenis Kelamin
                    </label>
                    <select id="create_jenis_kelamin" name="jenis_kelamin" required
                            class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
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
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
            </div>

            <div>
                <label for="create_alamat" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Alamat (Opsional)
                </label>
                <textarea id="create_alamat" name="alamat" rows="2" placeholder="Alamat domisili member"
                          class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">{{ old('alamat') }}</textarea>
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

<!-- Modal Edit Member -->
<div id="editModal"
     class="fixed inset-0 z-50 hidden items-center justify-center p-4 overflow-y-auto bg-slate-950/60 backdrop-blur-[2px]">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-lg overflow-hidden my-auto">
        <div class="px-5 py-3.5 bg-gradient-to-r from-blue-700 to-indigo-900 text-white flex items-center justify-between">
            <h4 class="font-bold text-sm">Edit Data Member</h4>
            <button type="button" onclick="closeEditModal()" class="text-blue-100 hover:text-white text-xl leading-none cursor-pointer">&times;</button>
        </div>

        <form id="editForm" method="POST" class="px-5 py-4 space-y-3.5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="edit_nama" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Nama Lengkap
                    </label>
                    <input type="text" id="edit_nama" name="nama" maxlength="100" required
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
                <div>
                    <label for="edit_email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Email
                    </label>
                    <input type="email" id="edit_email" name="email" maxlength="155" required
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="edit_no_kartu_member" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        No. Kartu Member
                    </label>
                    <input type="text" id="edit_no_kartu_member" name="no_kartu_member" maxlength="10" required
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-mono font-semibold text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
                <div>
                    <label for="edit_limit_pinjam_buku" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Limit Pinjam Buku
                    </label>
                    <input type="number" id="edit_limit_pinjam_buku" name="limit_pinjam_buku" min="1" required
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                <div>
                    <label for="edit_jenis_kelamin" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Jenis Kelamin
                    </label>
                    <select id="edit_jenis_kelamin" name="jenis_kelamin" required
                            class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                        <option value="L">Laki-laki (L)</option>
                        <option value="P">Perempuan (P)</option>
                    </select>
                </div>
                <div>
                    <label for="edit_no_telp" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        No. Telepon
                    </label>
                    <input type="text" id="edit_no_telp" name="no_telp" maxlength="13"
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
                <div>
                    <label for="edit_status" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Status Akun
                    </label>
                    <select id="edit_status" name="status" required
                            class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="edit_alamat" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Alamat (Opsional)
                </label>
                <textarea id="edit_alamat" name="alamat" rows="2"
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

        function escapeHtml(text) {
            return String(text)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        $(document).on('submit', '.form-approve', function (e) {
            e.preventDefault();
            const form = this;
            const namaMember = escapeHtml($(this).data('name') || 'member ini');

            Swal.fire({
                title: 'Setujui Pendaftaran Member?',
                html: `Status akun <strong>${namaMember}</strong> akan diubah menjadi <strong>active</strong>.`,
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
            const namaAnggota = escapeHtml($(this).data('name') || 'member ini');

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