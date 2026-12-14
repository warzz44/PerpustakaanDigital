@extends('layouts.app')

@section('title', 'Peminjaman - Perpustakaan Digital')
@section('header', 'Data Peminjaman')

@section('content')
<div class="bg-white rounded-xl border border-slate-200/90 p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h3 class="text-lg font-bold text-slate-900">Manajemen Peminjaman</h3>
        <p class="text-sm text-slate-500 mt-0.5">Kelola kode transaksi, peminjam, eksemplar buku, rak, tanggal pinjam/jatuh tempo, dan pengembalian.</p>
    </div>
    <button type="button" onclick="openCreateModal()"
            class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium px-4 py-2.5 transition cursor-pointer shrink-0">
        <span>+ Tambah Peminjaman</span>
    </button>
</div>

@if (session('success'))
<div class="rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm font-medium">
    {{ session('success') }}
</div>
@endif

@if (session('error'))
<div class="rounded-xl bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-sm font-medium">
    {{ session('error') }}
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

<div class="bg-white rounded-xl border border-slate-200/90 p-4">
    <form method="GET" action="{{ route('admin.peminjaman.index') }}" class="flex flex-wrap items-center gap-2.5">
        <label for="filter_status" class="text-xs font-semibold text-slate-700 shrink-0">Status:</label>
        <select id="filter_status" name="status"
                class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 w-full sm:w-40">
            <option value="">-- Semua --</option>
            <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
        </select>

        <label for="filter_tgl_peminjaman" class="text-xs font-semibold text-slate-700 shrink-0">Tgl Pinjam:</label>
        <input type="date" id="filter_tgl_peminjaman" name="tgl_peminjaman"
               value="{{ request('tgl_peminjaman') }}"
               class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 w-full sm:w-44">

        <label for="filter_tgl_jatuh_tempo" class="text-xs font-semibold text-slate-700 shrink-0">Jatuh Tempo:</label>
        <input type="date" id="filter_tgl_jatuh_tempo" name="tgl_jatuh_tempo"
               value="{{ request('tgl_jatuh_tempo') }}"
               class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 w-full sm:w-44">

        <div class="flex items-center gap-2">
            <button type="submit"
                    class="rounded-lg bg-slate-800 hover:bg-slate-900 text-white text-xs font-medium px-3.5 py-2 transition cursor-pointer">
                Terapkan
            </button>
            @if (request('status') || request('tgl_peminjaman') || request('tgl_jatuh_tempo'))
                <a href="{{ route('admin.peminjaman.index') }}"
                   class="rounded-lg border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-medium px-3.5 py-2 transition">
                    Reset
                </a>
            @endif
        </div>
    </form>
</div>

<div class="bg-white rounded-xl border border-slate-200/90 p-4 overflow-hidden">
    <div class="overflow-x-auto">
        <table id="peminjamanTable" class="w-full text-sm text-left">
            <thead class="bg-slate-50/80 text-[11px] uppercase tracking-wider text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3 font-semibold w-14">No</th>
                    <th class="px-4 py-3 font-semibold">Kode Transaksi</th>
                    <th class="px-4 py-3 font-semibold">Peminjam</th>
                    <th class="px-4 py-3 font-semibold">Eksemplar, Buku &amp; Rak</th>
                    <th class="px-4 py-3 font-semibold">Tanggal</th>
                    <th class="px-4 py-3 font-semibold">Status</th>
                    <th class="px-4 py-3 font-semibold w-48 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($peminjaman as $item)
                @php
                    $isTerlambat = $item->status === 'aktif'
                        && $item->tgl_jatuh_tempo
                        && \Carbon\Carbon::parse($item->tgl_jatuh_tempo)->isPast();

                    $statusBadge = match (true) {
                        $item->status === 'selesai' => 'bg-emerald-50 border-emerald-200 text-emerald-700',
                        $isTerlambat                => 'bg-rose-50 border-rose-200 text-rose-700',
                        default                     => 'bg-amber-50 border-amber-200 text-amber-700',
                    };

                    $statusLabel = $isTerlambat ? 'Aktif (Lewat Tempo)' : ucfirst($item->status);

                    $userLabel = $item->user
                        ? ($item->user->nama ?? $item->user->nama_lengkap ?? $item->user->name ?? $item->user->username ?? ('User #' . $item->user->id))
                        : null;

                    $detailPjm = $item->detailPeminjaman?->first();
                    $eksemplar = $detailPjm?->eksemplar;
                    $bukuTampil = $eksemplar?->buku ?? $eksemplar?->book ?? $item->buku ?? $item->book ?? null;
                    $rakTampil = $eksemplar?->rak ?? $eksemplar?->rack ?? null;
                    $labelRak = $rakTampil
                        ? ($rakTampil->nama_rak ?? $rakTampil->nama ?? $rakTampil->kode_rak ?? ('Rak #' . $rakTampil->id))
                        : null;

                    $editPayload = [
                        'id' => $item->id,
                        'kode_transaksi' => $item->kode_transaksi,
                        'user_id' => $item->user_id,
                        'eksemplar_id' => $detailPjm?->eksemplar_id,
                        'tgl_peminjaman' => $item->tgl_peminjaman ? \Carbon\Carbon::parse($item->tgl_peminjaman)->format('Y-m-d') : '',
                        'tgl_jatuh_tempo' => $item->tgl_jatuh_tempo ? \Carbon\Carbon::parse($item->tgl_jatuh_tempo)->format('Y-m-d') : '',
                        'tgl_kembali' => $item->tgl_kembali ? \Carbon\Carbon::parse($item->tgl_kembali)->format('Y-m-d') : '',
                        'status' => $item->status,
                    ];
                @endphp
                <tr class="hover:bg-slate-50/80 transition">
                    <td class="px-4 py-3.5 text-slate-500">
                        {{ $loop->iteration }}
                    </td>
                    <td class="px-4 py-3.5 font-mono font-semibold text-slate-900 whitespace-nowrap">
                        {{ $item->kode_transaksi }}
                    </td>
                    <td class="px-4 py-3.5">
                        @if ($userLabel)
                            <div class="font-semibold text-slate-900">{{ $userLabel }}</div>
                            @if (!empty($item->user->email))
                                <div class="text-xs text-slate-500 mt-0.5">{{ $item->user->email }}</div>
                            @endif
                        @else
                            <span class="text-slate-400 italic">-</span>
                        @endif
                    </td>
                    <td class="px-4 py-3.5">
                        @if ($bukuTampil || $eksemplar)
                            <div class="flex items-center gap-3">
                                @if (!empty($bukuTampil?->cover_image))
                                    <img src="{{ asset('storage/' . $bukuTampil->cover_image) }}"
                                         alt="Cover {{ $bukuTampil->judul }}"
                                         class="w-10 h-14 object-cover rounded-lg border border-slate-200 shrink-0">
                                @else
                                    <div class="w-10 h-14 rounded-lg border border-slate-200 bg-slate-100 flex items-center justify-center text-[10px] font-medium text-slate-500 text-center px-1 shrink-0">
                                        No Cover
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <div class="font-semibold text-slate-900">{{ $bukuTampil->judul ?? 'Buku' }}</div>
                                    @if ($eksemplar?->kode_barcode)
                                        <div class="font-mono text-xs text-blue-700 font-medium mt-0.5">Barcode: {{ $eksemplar->kode_barcode }}</div>
                                    @endif
                                    @if ($labelRak)
                                        <div class="text-xs text-slate-600 mt-0.5">Rak: {{ $labelRak }}</div>
                                    @endif
                                    @if (!empty($bukuTampil?->isbn))
                                        <div class="font-mono text-xs text-slate-500 mt-0.5">ISBN: {{ $bukuTampil->isbn }}</div>
                                    @endif
                                    @if ($detailPjm?->status)
                                        <div class="text-[11px] text-slate-500 mt-0.5">
                                            Status Detail: <span class="font-medium text-slate-700">{{ ucfirst($detailPjm->status) }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @else
                            <span class="text-slate-400 italic">-</span>
                        @endif
                    </td>
                    <td class="px-4 py-3.5 whitespace-nowrap text-xs">
                        <div class="text-slate-800 font-medium">
                            Pinjam: {{ $item->tgl_peminjaman ? \Carbon\Carbon::parse($item->tgl_peminjaman)->format('d M Y') : '-' }}
                        </div>
                        <div class="text-slate-500 mt-0.5">
                            Jatuh Tempo: {{ $item->tgl_jatuh_tempo ? \Carbon\Carbon::parse($item->tgl_jatuh_tempo)->format('d M Y') : '-' }}
                        </div>
                        @if ($item->tgl_kembali)
                            <div class="text-emerald-700 font-medium mt-0.5">
                                Kembali: {{ \Carbon\Carbon::parse($item->tgl_kembali)->format('d M Y') }}
                            </div>
                        @endif
                    </td>
                    <td class="px-4 py-3.5 whitespace-nowrap">
                        <span class="inline-flex items-center rounded-md border text-xs font-semibold px-2.5 py-0.5 {{ $statusBadge }}">
                            {{ $statusLabel }}
                        </span>
                    </td>
                    <td class="px-4 py-3.5 text-right space-x-1.5 whitespace-nowrap">
                        @if ($item->status === 'aktif' && \Illuminate\Support\Facades\Route::has('admin.peminjaman.complete'))
                            <form action="{{ route('admin.peminjaman.complete', $item->id) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="inline-flex items-center rounded-lg border border-emerald-200 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-medium px-2.5 py-1.5 transition cursor-pointer">
                                    Selesai
                                </button>
                            </form>
                        @endif

                        <button type="button"
                                onclick='openEditModal(@json($editPayload))'
                                class="inline-flex items-center rounded-lg border border-slate-200 bg-white hover:bg-amber-50 hover:text-amber-700 hover:border-amber-200 text-slate-700 text-xs font-medium px-3 py-1.5 transition cursor-pointer">
                            Edit
                        </button>

                        <form action="{{ route('admin.peminjaman.destroy', $item->id) }}" method="POST"
                              class="inline form-delete" data-name="{{ $item->kode_transaksi }}">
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
<div id="createModal"
     style="background-color: rgba(15, 23, 42, 0.55);"
     class="fixed inset-0 z-50 hidden items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-xl border border-slate-200 shadow-xl w-full max-w-lg overflow-hidden my-auto">
        <div class="px-4 py-2.5 border-b border-slate-200 flex items-center justify-between">
            <h4 class="font-bold text-slate-900 text-sm">Tambah Peminjaman</h4>
            <button type="button" onclick="closeCreateModal()" class="text-slate-400 hover:text-slate-700 text-xl leading-none cursor-pointer">&times;</button>
        </div>
        <form action="{{ route('admin.peminjaman.store') }}" method="POST" class="px-4 py-3 space-y-3">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="create_kode_transaksi" class="block text-xs font-semibold text-slate-700 mb-1">
                        Kode Transaksi (Otomatis)
                    </label>
                    <input type="text" id="create_kode_transaksi" name="kode_transaksi"
                           value="{{ old('kode_transaksi', $nextKodeTransaksi ?? '') }}" maxlength="20" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm font-mono text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>

                <div>
                    <label for="create_user_id" class="block text-xs font-semibold text-slate-700 mb-1">
                        Peminjam (User)
                    </label>
                    <select id="create_user_id" name="user_id" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                        <option value="">-- Pilih User --</option>
                        @foreach ($users as $u)
                            <option value="{{ $u->id }}" {{ old('user_id') == $u->id ? 'selected' : '' }}>
                                {{ $u->nama ?? $u->nama_lengkap ?? $u->name ?? $u->username ?? ('User #' . $u->id) }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="create_eksemplar_id" class="block text-xs font-semibold text-slate-700 mb-1">
                    Eksemplar Buku
                </label>
                <select id="create_eksemplar_id" name="eksemplar_id" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                    <option value="">-- Pilih Eksemplar --</option>
                    @foreach ($eksemplarList as $eks)
                        @php
                            $b = $eks->buku ?? $eks->book ?? null;
                            $rak = $eks->rak ?? $eks->rack ?? null;
                            $namaRak = $rak
                                ? ($rak->nama_rak ?? $rak->nama ?? $rak->kode_rak ?? ('Rak #' . $rak->id))
                                : '-';
                            $judulEks = $b?->judul ?? 'Buku';
                        @endphp
                        <option value="{{ $eks->id }}"
                                data-buku-id="{{ $eks->buku_id }}"
                                data-rak="{{ $namaRak }}"
                                data-cover="{{ $b?->cover_image ? asset('storage/' . $b->cover_image) : '' }}"
                                data-judul="{{ $judulEks }}"
                                data-kode="{{ $eks->kode_barcode }}"
                                data-kondisi="{{ $eks->kondisi }}"
                                data-status="{{ $eks->status }}"
                                data-isbn="{{ $b?->isbn }}"
                                {{ old('eksemplar_id') == $eks->id ? 'selected' : '' }}>
                            {{ $eks->kode_barcode }} — {{ $judulEks }} • Rak: {{ $namaRak }} ({{ ucfirst($eks->status) }})
                        </option>
                    @endforeach
                </select>

                <div id="create_eksemplar_preview" class="hidden mt-2 p-2.5 rounded-lg border border-slate-200 bg-slate-50/70 flex items-center gap-3">
                    <img id="create_book_cover" src="" alt="Cover Buku" class="hidden w-10 h-14 object-cover rounded-md border border-slate-200 shrink-0">
                    <div id="create_book_nocover" class="hidden w-10 h-14 rounded-md border border-slate-200 bg-slate-100 items-center justify-center text-[10px] font-medium text-slate-500 text-center px-1 shrink-0">
                        No Cover
                    </div>
                    <div class="min-w-0">
                        <div id="create_book_title" class="text-xs font-semibold text-slate-900 truncate"></div>
                        <div id="create_eksemplar_code" class="font-mono text-[11px] text-blue-700 font-medium mt-0.5"></div>
                        <div id="create_eksemplar_rak" class="text-[11px] text-slate-600"></div>
                        <div id="create_book_isbn" class="font-mono text-[11px] text-slate-500"></div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="create_tgl_peminjaman" class="block text-xs font-semibold text-slate-700 mb-1">
                        Tanggal Peminjaman
                    </label>
                    <input type="date" id="create_tgl_peminjaman" name="tgl_peminjaman"
                           value="{{ old('tgl_peminjaman', date('Y-m-d')) }}" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>

                <div>
                    <label for="create_tgl_jatuh_tempo" class="block text-xs font-semibold text-slate-700 mb-1">
                        Tanggal Jatuh Tempo (Opsional)
                    </label>
                    <input type="date" id="create_tgl_jatuh_tempo" name="tgl_jatuh_tempo"
                           value="{{ old('tgl_jatuh_tempo', date('Y-m-d', strtotime('+7 days'))) }}"
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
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

<div id="editModal"
     style="background-color: rgba(15, 23, 42, 0.55);"
     class="fixed inset-0 z-50 hidden items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-xl border border-slate-200 shadow-xl w-full max-w-lg overflow-hidden my-auto">
        <div class="px-4 py-2.5 border-b border-slate-200 flex items-center justify-between">
            <h4 class="font-bold text-slate-900 text-sm">Edit Peminjaman</h4>
            <button type="button" onclick="closeEditModal()" class="text-slate-400 hover:text-slate-700 text-xl leading-none cursor-pointer">&times;</button>
        </div>
        <form id="editForm" method="POST" class="px-4 py-3 space-y-3">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="edit_kode_transaksi" class="block text-xs font-semibold text-slate-700 mb-1">
                        Kode Transaksi
                    </label>
                    <input type="text" id="edit_kode_transaksi" name="kode_transaksi" maxlength="20" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm font-mono text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>

                <div>
                    <label for="edit_user_id" class="block text-xs font-semibold text-slate-700 mb-1">
                        Peminjam (User)
                    </label>
                    <select id="edit_user_id" name="user_id" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                        <option value="">-- Pilih User --</option>
                        @foreach ($users as $u)
                            <option value="{{ $u->id }}">
                                {{ $u->nama ?? $u->nama_lengkap ?? $u->name ?? $u->username ?? ('User #' . $u->id) }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="edit_eksemplar_id" class="block text-xs font-semibold text-slate-700 mb-1">
                    Eksemplar Buku
                </label>
                <select id="edit_eksemplar_id" name="eksemplar_id" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                    <option value="">-- Pilih Eksemplar --</option>
                    @foreach ($eksemplarList as $eks)
                        @php
                            $b = $eks->buku ?? $eks->book ?? null;
                            $rak = $eks->rak ?? $eks->rack ?? null;
                            $namaRak = $rak
                                ? ($rak->nama_rak ?? $rak->nama ?? $rak->kode_rak ?? ('Rak #' . $rak->id))
                                : '-';
                            $judulEks = $b?->judul ?? 'Buku';
                        @endphp
                        <option value="{{ $eks->id }}">
                            {{ $eks->kode_barcode }} — {{ $judulEks }} • Rak: {{ $namaRak }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label for="edit_tgl_peminjaman" class="block text-xs font-semibold text-slate-700 mb-1">
                        Tgl Pinjam
                    </label>
                    <input type="date" id="edit_tgl_peminjaman" name="tgl_peminjaman" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>

                <div>
                    <label for="edit_tgl_jatuh_tempo" class="block text-xs font-semibold text-slate-700 mb-1">
                        Jatuh Tempo
                    </label>
                    <input type="date" id="edit_tgl_jatuh_tempo" name="tgl_jatuh_tempo"
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>

                <div>
                    <label for="edit_tgl_kembali" class="block text-xs font-semibold text-slate-700 mb-1">
                        Tgl Kembali
                    </label>
                    <input type="date" id="edit_tgl_kembali" name="tgl_kembali"
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
            </div>

            <div>
                <label for="edit_status" class="block text-xs font-semibold text-slate-700 mb-1">
                    Status
                </label>
                <select id="edit_status" name="status" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                    <option value="aktif">Aktif</option>
                    <option value="selesai">Selesai</option>
                </select>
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
        $('#peminjamanTable').DataTable({
            responsive: true,
            pageLength: 10,
            columnDefs: [
                { orderable: false, targets: [0, 6] }
            ],
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ peminjaman",
                infoEmpty: "Menampilkan 0 peminjaman",
                infoFiltered: "(disaring dari _MAX_ total peminjaman)",
                zeroRecords: "Data peminjaman tidak ditemukan",
                emptyTable: "Belum ada data peminjaman",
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
            const kode = $(this).data('name') || 'transaksi ini';

            Swal.fire({
                title: 'Hapus Peminjaman?',
                html: `Transaksi <strong>${kode}</strong> akan dihapus dari daftar.`,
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
    const updateUrlTemplate = "{{ route('admin.peminjaman.update', ':id') }}";
    const defaultNextKodeTransaksi = @json($nextKodeTransaksi ?? '');

    function formatDateInput(val) {
        if (!val) return '';
        return String(val).slice(0, 10);
    }

    function updateEksemplarPreview() {
        const select = document.getElementById('create_eksemplar_id');
        const previewBox = document.getElementById('create_eksemplar_preview');
        const coverImg = document.getElementById('create_book_cover');
        const noCoverBox = document.getElementById('create_book_nocover');
        const titleEl = document.getElementById('create_book_title');
        const codeEl = document.getElementById('create_eksemplar_code');
        const rakEl = document.getElementById('create_eksemplar_rak');
        const isbnEl = document.getElementById('create_book_isbn');

        if (!select || !previewBox) return;
        const option = select.options[select.selectedIndex];
        if (!select.value || !option) {
            previewBox.classList.add('hidden');
            return;
        }

        const cover = option.dataset.cover || '';
        const judul = option.dataset.judul || '';
        const kode = option.dataset.kode || '';
        const rak = option.dataset.rak || '';
        const isbn = option.dataset.isbn || '';

        titleEl.textContent = judul;
        codeEl.textContent = kode ? `Barcode: ${kode}` : '';
        rakEl.textContent = rak ? `Rak: ${rak}` : '';
        isbnEl.textContent = isbn ? `ISBN: ${isbn}` : '';

        if (cover) {
            coverImg.src = cover;
            coverImg.classList.remove('hidden');
            noCoverBox.classList.add('hidden');
            noCoverBox.classList.remove('flex');
        } else {
            coverImg.src = '';
            coverImg.classList.add('hidden');
            noCoverBox.classList.remove('hidden');
            noCoverBox.classList.add('flex');
        }

        previewBox.classList.remove('hidden');
    }

    document.getElementById('create_eksemplar_id')?.addEventListener('change', () => {
        updateEksemplarPreview();
        const kodeInput = document.getElementById('create_kode_transaksi');
        if (kodeInput && !kodeInput.value.trim() && defaultNextKodeTransaksi) {
            kodeInput.value = defaultNextKodeTransaksi;
        }
    });

    function openCreateModal() {
        updateEksemplarPreview();
        createModal.classList.remove('hidden');
        createModal.classList.add('flex');
        document.getElementById('create_user_id')?.focus();
    }

    function closeCreateModal() {
        createModal.classList.add('hidden');
        createModal.classList.remove('flex');
    }

    function openEditModal(item) {
        editForm.action = updateUrlTemplate.replace(':id', item.id);
        document.getElementById('edit_kode_transaksi').value = item.kode_transaksi ?? '';
        document.getElementById('edit_user_id').value = item.user_id ?? '';
        document.getElementById('edit_eksemplar_id').value = item.eksemplar_id ?? '';
        document.getElementById('edit_tgl_peminjaman').value = formatDateInput(item.tgl_peminjaman);
        document.getElementById('edit_tgl_jatuh_tempo').value = formatDateInput(item.tgl_jatuh_tempo);
        document.getElementById('edit_tgl_kembali').value = formatDateInput(item.tgl_kembali);
        document.getElementById('edit_status').value = item.status ?? 'aktif';

        editModal.classList.remove('hidden');
        editModal.classList.add('flex');
        document.getElementById('edit_kode_transaksi')?.focus();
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