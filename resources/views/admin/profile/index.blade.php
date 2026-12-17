@extends('layouts.app')

@section('title', 'Profil Saya - Perpustakaan Digital')
@section('header', 'Profil Saya')

@section('content')
@php
    $roleName = strtolower((string) ($user->role?->role ?? 'pengguna'));
    $member = $user->member;
    $logoutRoute = \Illuminate\Support\Facades\Route::has('logout') ? route('logout') : '#';
@endphp

<!-- Header Profil + Dropdown -->
<div class="bg-white rounded-xl border border-slate-200/90 p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div class="flex items-center gap-3.5 min-w-0">
        <div class="w-12 h-12 rounded-full bg-blue-700 text-white flex items-center justify-center font-bold text-lg uppercase shrink-0">
            {{ mb_strtoupper(mb_substr($user->nama ?? $user->email, 0, 1)) }}
        </div>
        <div class="min-w-0">
            <h3 class="text-lg font-bold text-slate-900 truncate">{{ $user->nama }}</h3>
            <p class="text-sm text-slate-500 truncate">
                {{ $user->email }} &bull;
                <span class="font-semibold text-blue-700 capitalize">{{ $roleName }}</span> &bull;
                <span class="capitalize {{ $user->status === 'active' ? 'text-emerald-700 font-semibold' : 'text-amber-700 font-semibold' }}">
                    {{ $user->status }}
                </span>
            </p>
        </div>
    </div>

    <!-- Dropdown Menu Profil -->
    <div class="relative shrink-0" id="profilePageDropdownWrap">
        <button type="button"
                id="profilePageDropdownBtn"
                aria-expanded="false"
                class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-sm font-medium px-3.5 py-2 transition cursor-pointer">
            <span>Menu Profil</span>
            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
            </svg>
        </button>

        <div id="profilePageDropdownMenu"
             class="hidden absolute right-0 mt-2 w-52 rounded-xl bg-white border border-slate-200 shadow-lg py-1.5 z-30 text-sm">
            <a href="#form-biodata"
               onclick="closeProfilePageDropdown()"
               class="block px-4 py-2 text-slate-700 hover:bg-slate-50 font-medium">
                Edit Data Akun
            </a>
            <a href="#form-password"
               onclick="document.getElementById('password')?.focus(); closeProfilePageDropdown();"
               class="block px-4 py-2 text-slate-700 hover:bg-slate-50 font-medium">
                Ganti Password
            </a>
            <div class="my-1 border-t border-slate-100"></div>
            <form method="POST" action="{{ $logoutRoute }}">
                @csrf
                <button type="submit"
                        class="w-full text-left px-4 py-2 text-rose-600 hover:bg-rose-50 font-medium cursor-pointer">
                    Keluar
                </button>
            </form>
        </div>
    </div>
</div>

@if (session('success'))
    <div class="rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm font-medium flex items-center justify-between gap-3">
        <span>{{ session('success') }}</span>
        <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-950 font-bold leading-none cursor-pointer">&times;</button>
    </div>
@endif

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

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Detail Tabel Users -->
    <div class="bg-white rounded-xl border border-slate-200/90 p-5 space-y-3 h-fit">
        <h4 class="text-base font-bold text-slate-900">Detail Akun</h4>
        <div class="text-xs space-y-2.5 text-slate-600">
            <div class="flex justify-between gap-2 py-1.5 border-b border-slate-100">
                <span class="text-slate-500">ID Pengguna</span>
                <span class="font-mono font-semibold text-slate-800">#{{ $user->id }}</span>
            </div>
            <div class="flex justify-between gap-2 py-1.5 border-b border-slate-100">
                <span class="text-slate-500">Role</span>
                <span class="font-semibold text-slate-800 capitalize">{{ $roleName }}</span>
            </div>
            <div class="flex justify-between gap-2 py-1.5 border-b border-slate-100">
                <span class="text-slate-500">Status</span>
                <span class="font-semibold capitalize {{ $user->status === 'active' ? 'text-emerald-700' : 'text-amber-700' }}">
                    {{ $user->status }}
                </span>
            </div>
            @if ($member)
                <div class="flex justify-between gap-2 py-1.5 border-b border-slate-100">
                    <span class="text-slate-500">No. Kartu Member</span>
                    <span class="font-mono font-semibold text-slate-900">{{ $member->no_kartu_member }}</span>
                </div>
                <div class="flex justify-between gap-2 py-1.5 border-b border-slate-100">
                    <span class="text-slate-500">Limit Pinjam</span>
                    <span class="font-semibold text-slate-800">{{ $member->limit_pinjam_buku }} buku</span>
                </div>
            @endif
            <div class="flex justify-between gap-2 py-1.5 border-b border-slate-100">
                <span class="text-slate-500">Terakhir Login</span>
                <span class="font-medium text-slate-800">
                    {{ $user->last_login ? \Carbon\Carbon::parse($user->last_login)->format('d M Y H:i') : '-' }}
                </span>
            </div>
            <div class="flex justify-between gap-2 py-1.5">
                <span class="text-slate-500">Terdaftar Sejak</span>
                <span class="font-medium text-slate-800">
                    {{ $user->created_at ? $user->created_at->format('d M Y') : '-' }}
                </span>
            </div>
        </div>
    </div>

    <!-- Form Update Users (nama, email, password) -->
    <div id="form-biodata" class="lg:col-span-2 bg-white rounded-xl border border-slate-200/90 p-5">
        <h4 class="text-base font-bold text-slate-900 mb-4">Edit Profil Akun</h4>

        <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="nama" class="block text-xs font-semibold text-slate-700 mb-1">
                        Nama Lengkap
                    </label>
                    <input type="text"
                           id="nama"
                           name="nama"
                           value="{{ old('nama', $user->nama) }}"
                           maxlength="100"
                           required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>

                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">
                        Email
                    </label>
                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email', $user->email) }}"
                           maxlength="155"
                           required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
            </div>

            @if ($member)
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-slate-100">
                    <div>
                        <label for="jenis_kelamin" class="block text-xs font-semibold text-slate-700 mb-1">
                            Jenis Kelamin
                        </label>
                        <select id="jenis_kelamin"
                                name="jenis_kelamin"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                            <option value="L" {{ old('jenis_kelamin', $member->jenis_kelamin) === 'L' ? 'selected' : '' }}>Laki-laki (L)</option>
                            <option value="P" {{ old('jenis_kelamin', $member->jenis_kelamin) === 'P' ? 'selected' : '' }}>Perempuan (P)</option>
                        </select>
                    </div>

                    <div>
                        <label for="no_telp" class="block text-xs font-semibold text-slate-700 mb-1">
                            No. Telepon
                        </label>
                        <input type="text"
                               id="no_telp"
                               name="no_telp"
                               value="{{ old('no_telp', $member->no_telp) }}"
                               maxlength="13"
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                    </div>
                </div>

                <div>
                    <label for="alamat" class="block text-xs font-semibold text-slate-700 mb-1">
                        Alamat
                    </label>
                    <textarea id="alamat"
                              name="alamat"
                              rows="2"
                              class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">{{ old('alamat', $member->alamat) }}</textarea>
                </div>
            @endif

            <div id="form-password" class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-slate-100">
                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 mb-1">
                        Password Baru <span class="font-normal text-slate-400">(opsional)</span>
                    </label>
                    <input type="password"
                           id="password"
                           name="password"
                           minlength="6"
                           maxlength="255"
                           placeholder="Kosongkan jika tidak diubah"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1">
                        Konfirmasi Password Baru
                    </label>
                    <input type="password"
                           id="password_confirmation"
                           name="password_confirmation"
                           minlength="6"
                           maxlength="255"
                           placeholder="Ulangi password baru"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit"
                        class="rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium px-4 py-2 transition cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const pageDropdownBtn = document.getElementById('profilePageDropdownBtn');
    const pageDropdownMenu = document.getElementById('profilePageDropdownMenu');
    const pageDropdownWrap = document.getElementById('profilePageDropdownWrap');

    function closeProfilePageDropdown() {
        pageDropdownMenu?.classList.add('hidden');
        pageDropdownBtn?.setAttribute('aria-expanded', 'false');
    }

    pageDropdownBtn?.addEventListener('click', (e) => {
        e.stopPropagation();
        const isHidden = pageDropdownMenu?.classList.contains('hidden');
        if (isHidden) {
            pageDropdownMenu?.classList.remove('hidden');
            pageDropdownBtn.setAttribute('aria-expanded', 'true');
        } else {
            closeProfilePageDropdown();
        }
    });

    document.addEventListener('click', (e) => {
        if (pageDropdownWrap && !pageDropdownWrap.contains(e.target)) {
            closeProfilePageDropdown();
        }
    });
</script>
@endpush