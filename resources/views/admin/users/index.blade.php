@extends('layouts.app')

@section('title', 'Daftar Akun Pengguna - Perpustakaan Digital')
@section('header', 'Daftar Akun')

@section('content')
@php
    $authRole = strtolower((string) (auth()->user()?->role?->role ?? ''));
@endphp

<!-- Header Halaman & Pintasan -->
<div class="bg-white rounded-xl border border-slate-200/90 p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h3 class="text-lg font-bold text-slate-900">Daftar Akun Pengguna</h3>
        <p class="text-sm text-slate-500 mt-0.5">Lihat seluruh akun pengguna, status aktivasi, dan setujui pendaftaran anggota baru.</p>
    </div>
    <div class="flex flex-wrap items-center gap-2 shrink-0">
        @if ($authRole === 'admin')
            <a href="{{ route('admin.petugas.index') }}"
               class="inline-flex items-center justify-center gap-1.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-sm font-medium px-3.5 py-2 transition">
                <span>Kelola Petugas</span>
            </a>
        @endif
        <a href="{{ route('admin.members.index') }}"
           class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium px-3.5 py-2 transition">
            <span>Kelola Member</span>
        </a>
    </div>
</div>

<!-- Notifikasi -->
@if (session('success'))
<div class="rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm font-medium flex items-center justify-between gap-3">
    <span>{{ session('success') }}</span>
    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-950 font-bold leading-none cursor-pointer">&times;</button>
</div>
@endif

@if (session('error'))
<div class="rounded-xl bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-sm font-medium flex items-center justify-between gap-3">
    <span>{{ session('error') }}</span>
    <button type="button" onclick="this.parentElement.remove()" class="text-rose-700 hover:text-rose-950 font-bold leading-none cursor-pointer">&times;</button>
</div>
@endif

<!-- Filter Server-Side -->
<div class="bg-white rounded-xl border border-slate-200/90 p-4">
    <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap items-center gap-2.5">
        <label for="filter_search" class="text-xs font-semibold text-slate-700 shrink-0">Pencarian:</label>
        <input type="text"
               id="filter_search"
               name="search"
               value="{{ request('search') }}"
               placeholder="Nama, email, atau no kartu..."
               class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 w-full sm:w-60">

        <label for="filter_role" class="text-xs font-semibold text-slate-700 shrink-0">Role:</label>
        <select id="filter_role"
                name="role"
                class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 w-full sm:w-40">
            <option value="">-- Semua Role --</option>
            @foreach ($roles as $r)
                <option value="{{ $r->role }}" {{ request('role') === $r->role ? 'selected' : '' }}>
                    {{ ucfirst($r->role) }}
                </option>
            @endforeach
        </select>

        <label for="filter_status" class="text-xs font-semibold text-slate-700 shrink-0">Status:</label>
        <select id="filter_status"
                name="status"
                class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 w-full sm:w-44">
            <option value="">-- Semua Status --</option>
            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Menunggu Persetujuan</option>
        </select>

        <div class="flex items-center gap-2">
            <button type="submit"
                    class="rounded-lg bg-slate-800 hover:bg-slate-900 text-white text-xs font-medium px-3.5 py-2 transition cursor-pointer">
                Terapkan
            </button>
            @if (request('search') || request('role') || request('status'))
                <a href="{{ route('admin.users.index') }}"
                   class="rounded-lg border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-medium px-3.5 py-2 transition">
                    Reset
                </a>
            @endif
        </div>
    </form>
</div>

<!-- Tabel Daftar Akun -->
<div class="bg-white rounded-xl border border-slate-200/90 p-4 overflow-hidden">
    <div class="overflow-x-auto">
        <table id="tableUsers" class="w-full text-sm text-left">
            <thead class="bg-slate-50/80 text-[11px] uppercase tracking-wider text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3 font-semibold w-14">No</th>
                    <th class="px-4 py-3 font-semibold">Nama Pengguna</th>
                    <th class="px-4 py-3 font-semibold">Email</th>
                    <th class="px-4 py-3 font-semibold">Role</th>
                    <th class="px-4 py-3 font-semibold">No. Kartu Member</th>
                    <th class="px-4 py-3 font-semibold">Status</th>
                    <th class="px-4 py-3 font-semibold">Terakhir Login</th>
                    <th class="px-4 py-3 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($users as $item)
                @php
                    $roleName = strtolower((string) ($item->role?->role ?? '-'));
                    $roleBadge = match ($roleName) {
                        'admin'   => 'bg-purple-50 border-purple-200 text-purple-700',
                        'petugas' => 'bg-blue-50 border-blue-200 text-blue-700',
                        'anggota' => 'bg-slate-100 border-slate-200 text-slate-700',
                        default   => 'bg-slate-100 border-slate-200 text-slate-600',
                    };

                    $isActive = $item->status === 'active';
                    $statusBadge = $isActive
                        ? 'bg-emerald-50 border-emerald-200 text-emerald-700'
                        : 'bg-amber-50 border-amber-200 text-amber-700';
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
                        <span class="inline-flex items-center rounded-md border text-xs font-semibold capitalize px-2.5 py-0.5 {{ $roleBadge }}">
                            {{ $roleName }}
                        </span>
                    </td>
                    <td class="px-4 py-3.5 font-mono text-xs text-slate-700 whitespace-nowrap">
                        {{ $item->member?->no_kartu_member ?? '-' }}
                    </td>
                    <td class="px-4 py-3.5 whitespace-nowrap">
                        <span class="inline-flex items-center rounded-md border text-xs font-semibold px-2.5 py-0.5 {{ $statusBadge }}">
                            {{ $isActive ? 'Active' : 'Menunggu Persetujuan' }}
                        </span>
                    </td>
                    <td class="px-4 py-3.5 text-xs text-slate-600 whitespace-nowrap">
                        {{ $item->last_login ? \Carbon\Carbon::parse($item->last_login)->format('d M Y H:i') : '-' }}
                    </td>
                    <td class="px-4 py-3.5 text-right whitespace-nowrap">
                        @if ($roleName === 'anggota' && $item->member && ! $isActive)
                            <form action="{{ route('admin.members.approve', $item->member->id) }}" method="POST" class="inline form-approve-user" data-name="{{ $item->nama }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="inline-flex items-center rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-3 py-1.5 transition cursor-pointer">
                                    Setujui
                                </button>
                            </form>
                        @elseif ($roleName === 'petugas' && $authRole === 'admin')
                            <a href="{{ route('admin.petugas.index', ['search' => $item->email]) }}"
                               class="inline-flex items-center rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-medium px-3 py-1.5 transition">
                                Detail Petugas
                            </a>
                        @elseif ($roleName === 'anggota')
                            <a href="{{ route('admin.members.index', ['search' => $item->email]) }}"
                               class="inline-flex items-center rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-medium px-3 py-1.5 transition">
                                Detail Member
                            </a>
                        @else
                            <span class="text-xs text-slate-400">-</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $('#tableUsers').DataTable({
            responsive: true,
            pageLength: 10,
            columnDefs: [
                { orderable: false, targets: [0, 7] }
            ],
            language: {
                search: 'Cari:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ akun',
                infoEmpty: 'Menampilkan 0 akun',
                infoFiltered: '(disaring dari _MAX_ total akun)',
                zeroRecords: 'Data akun tidak ditemukan',
                emptyTable: 'Belum ada data akun pengguna',
                paginate: {
                    first: 'Awal',
                    last: 'Akhir',
                    next: 'Berikutnya',
                    previous: 'Sebelumnya'
                }
            }
        });

        $(document).on('submit', '.form-approve-user', function (e) {
            e.preventDefault();
            const form = this;
            const namaUser = $(this).data('name') || 'anggota ini';

            Swal.fire({
                title: 'Setujui Pendaftaran?',
                html: `Akun <strong>${namaUser}</strong> akan diaktifkan dan dapat digunakan untuk login.`,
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
    });
</script>
@endpush