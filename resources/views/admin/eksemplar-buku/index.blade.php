@extends('layouts.app')

@section('title', 'Eksemplar Buku - Perpustakaan Digital')
@section('header', 'Data Eksemplar Buku')

@section('content')
<div class="bg-white rounded-xl border border-slate-200/90 p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h3 class="text-lg font-bold text-slate-900">Manajemen Eksemplar Buku</h3>
        <p class="text-sm text-slate-500 mt-0.5">Kelola kode barcode eksemplar, rak penyimpanan, kondisi fisik, dan status buku.</p>
    </div>
    <button type="button" onclick="openCreateModal()"
            class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium px-4 py-2.5 transition cursor-pointer shrink-0">
        <span>+ Tambah Eksemplar</span>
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
    <form method="GET" action="{{ route('admin.eksemplar-buku.index') }}" class="flex flex-wrap items-center gap-2.5">
        <label for="filter_buku" class="text-xs font-semibold text-slate-700 shrink-0">Buku:</label>
        <select id="filter_buku" name="buku_id"
                class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 w-full sm:w-52">
            <option value="">-- Semua Buku --</option>
            @foreach ($book as $itemBook)
                <option value="{{ $itemBook->id }}" {{ request('buku_id') == $itemBook->id ? 'selected' : '' }}>
                    {{ $itemBook->judul }}
                </option>
            @endforeach
        </select>

        <label for="filter_rak" class="text-xs font-semibold text-slate-700 shrink-0">Rak:</label>
        <select id="filter_rak" name="rak_id"
                class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 w-full sm:w-44">
            <option value="">-- Semua Rak --</option>
            @foreach ($rak as $itemRak)
                <option value="{{ $itemRak->id }}" {{ request('rak_id') == $itemRak->id ? 'selected' : '' }}>
                    {{ $itemRak->kode_rak ?? $itemRak->nama_rak ?? ('Rak #' . $itemRak->id) }}
                </option>
            @endforeach
        </select>

        <label for="filter_kondisi" class="text-xs font-semibold text-slate-700 shrink-0">Kondisi:</label>
        <select id="filter_kondisi" name="kondisi"
                class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 w-full sm:w-36">
            <option value="">-- Semua --</option>
            <option value="bagus" {{ request('kondisi') == 'bagus' ? 'selected' : '' }}>Bagus</option>
            <option value="rusak" {{ request('kondisi') == 'rusak' ? 'selected' : '' }}>Rusak</option>
            <option value="hilang" {{ request('kondisi') == 'hilang' ? 'selected' : '' }}>Hilang</option>
        </select>

        <label for="filter_status" class="text-xs font-semibold text-slate-700 shrink-0">Status:</label>
        <select id="filter_status" name="status"
                class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 w-full sm:w-36">
            <option value="">-- Semua --</option>
            <option value="tersedia" {{ request('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
            <option value="dipinjam" {{ request('status') == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
            <option value="perawatan" {{ request('status') == 'perawatan' ? 'selected' : '' }}>Perawatan</option>
        </select>

        <div class="flex items-center gap-2">
            <button type="submit"
                    class="rounded-lg bg-slate-800 hover:bg-slate-900 text-white text-xs font-medium px-3.5 py-2 transition cursor-pointer">
                Terapkan
            </button>
            @if (request('buku_id') || request('rak_id') || request('kondisi') || request('status'))
                <a href="{{ route('admin.eksemplar-buku.index') }}"
                   class="rounded-lg border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-medium px-3.5 py-2 transition">
                    Reset
                </a>
            @endif
        </div>
    </form>
</div>

<div class="bg-white rounded-xl border border-slate-200/90 p-4 overflow-hidden">
    <div class="overflow-x-auto">
        <table id="eksemplarTable" class="w-full text-sm text-left">
            <thead class="bg-slate-50/80 text-[11px] uppercase tracking-wider text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3 font-semibold w-14">No</th>
                    <th class="px-4 py-3 font-semibold">Kode Barcode</th>
                    <th class="px-4 py-3 font-semibold">Buku</th>
                    <th class="px-4 py-3 font-semibold">Rak</th>
                    <th class="px-4 py-3 font-semibold">Kondisi</th>
                    <th class="px-4 py-3 font-semibold">Status</th>
                    <th class="px-4 py-3 font-semibold w-40 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($eksemplar as $item)
                @php
                    $relBook = $item->book ?? $item->buku ?? null;
                    $relRack = $item->rack ?? $item->rak ?? null;

                    $kondisiBadge = match ($item->kondisi) {
                        'bagus'  => 'bg-emerald-50 border-emerald-200 text-emerald-700',
                        'rusak'  => 'bg-orange-50 border-orange-200 text-orange-700',
                        'hilang' => 'bg-rose-50 border-rose-200 text-rose-700',
                        default  => 'bg-slate-100 border-slate-200 text-slate-700',
                    };

                    $statusBadge = match ($item->status) {
                        'tersedia'  => 'bg-sky-50 border-sky-200 text-sky-700',
                        'dipinjam'  => 'bg-amber-50 border-amber-200 text-amber-700',
                        'perawatan' => 'bg-purple-50 border-purple-200 text-purple-700',
                        default     => 'bg-slate-100 border-slate-200 text-slate-700',
                    };

                    $editPayload = [
                        'id' => $item->id,
                        'buku_id' => $item->buku_id,
                        'rak_id' => $item->rak_id,
                        'kode_barcode' => $item->kode_barcode,
                        'kondisi' => $item->kondisi,
                        'status' => $item->status,
                    ];
                @endphp
                <tr class="hover:bg-slate-50/80 transition">
                    <td class="px-4 py-3.5 text-slate-500">
                        {{ $loop->iteration }}
                    </td>
                    <td class="px-4 py-3.5 font-mono font-semibold text-slate-900 whitespace-nowrap">
                        {{ $item->kode_barcode }}
                    </td>
                    <td class="px-4 py-3.5">
                        @if ($relBook)
                            <div class="flex items-center gap-3">
                                @if ($relBook->cover_image)
                                    <img src="{{ asset('storage/' . $relBook->cover_image) }}"
                                         alt="Cover {{ $relBook->judul }}"
                                         class="w-10 h-14 object-cover rounded-lg border border-slate-200 shrink-0">
                                @else
                                    <div class="w-10 h-14 rounded-lg border border-slate-200 bg-slate-100 flex items-center justify-center text-[10px] font-medium text-slate-500 text-center px-1 shrink-0">
                                        No Cover
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <div class="font-semibold text-slate-900">{{ $relBook->judul }}</div>
                                    @if ($relBook->isbn)
                                        <div class="font-mono text-xs text-slate-500 mt-0.5">ISBN: {{ $relBook->isbn }}</div>
                                    @endif
                                </div>
                            </div>
                        @else
                            <span class="text-slate-400 italic">-</span>
                        @endif
                    </td>
                    <td class="px-4 py-3.5 whitespace-nowrap">
                        @if ($relRack)
                            <div class="font-semibold text-slate-800">{{ $relRack->kode_rak ?? ('Rak #' . $relRack->id) }}</div>
                            @if ($relRack->nama_rak)
                                <div class="text-xs text-slate-500 mt-0.5">{{ $relRack->nama_rak }}</div>
                            @endif
                        @else
                            <span class="text-slate-400">-</span>
                        @endif
                    </td>
                    <td class="px-4 py-3.5 whitespace-nowrap">
                        <span class="inline-flex items-center rounded-md border text-xs font-semibold capitalize px-2.5 py-0.5 {{ $kondisiBadge }}">
                            {{ $item->kondisi }}
                        </span>
                    </td>
                    <td class="px-4 py-3.5 whitespace-nowrap">
                        <span class="inline-flex items-center rounded-md border text-xs font-semibold capitalize px-2.5 py-0.5 {{ $statusBadge }}">
                            {{ $item->status }}
                        </span>
                    </td>
                    <td class="px-4 py-3.5 text-right space-x-1.5 whitespace-nowrap">
                        <button type="button"
                                onclick='openEditModal(@json($editPayload))'
                                class="inline-flex items-center rounded-lg border border-slate-200 bg-white hover:bg-amber-50 hover:text-amber-700 hover:border-amber-200 text-slate-700 text-xs font-medium px-3 py-1.5 transition cursor-pointer">
                            Edit
                        </button>
                        <form action="{{ route('admin.eksemplar-buku.destroy', $item->id) }}" method="POST"
                              class="inline form-delete" data-name="{{ $item->kode_barcode }}">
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
            <h4 class="font-bold text-slate-900 text-sm">Tambah Eksemplar Buku</h4>
            <button type="button" onclick="closeCreateModal()" class="text-slate-400 hover:text-slate-700 text-xl leading-none cursor-pointer">&times;</button>
        </div>
        <form action="{{ route('admin.eksemplar-buku.store') }}" method="POST" class="px-4 py-3 space-y-3">
            @csrf
            <div>
                <label for="create_buku_id" class="block text-xs font-semibold text-slate-700 mb-1">
                    Buku
                </label>
                <select id="create_buku_id" name="buku_id" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                    <option value="">-- Pilih Buku --</option>
                    @foreach ($book as $itemBook)
                        <option value="{{ $itemBook->id }}"
                                data-cover="{{ $itemBook->cover_image ? asset('storage/' . $itemBook->cover_image) : '' }}"
                                data-judul="{{ $itemBook->judul }}"
                                data-isbn="{{ $itemBook->isbn }}"
                                {{ old('buku_id') == $itemBook->id ? 'selected' : '' }}>
                            {{ $itemBook->judul }}
                        </option>
                    @endforeach
                </select>

                <div id="create_book_preview" class="hidden mt-2 p-2.5 rounded-lg border border-slate-200 bg-slate-50/70 flex items-center gap-3">
                    <img id="create_book_cover" src="" alt="Cover Buku" class="hidden w-10 h-14 object-cover rounded-md border border-slate-200 shrink-0">
                    <div id="create_book_nocover" class="hidden w-10 h-14 rounded-md border border-slate-200 bg-slate-100 items-center justify-center text-[10px] font-medium text-slate-500 text-center px-1 shrink-0">
                        No Cover
                    </div>
                    <div class="min-w-0">
                        <div id="create_book_title" class="text-xs font-semibold text-slate-900 truncate"></div>
                        <div id="create_book_isbn" class="font-mono text-[11px] text-slate-500 mt-0.5"></div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="create_rak_id" class="block text-xs font-semibold text-slate-700 mb-1">
                        Rak Penyimpanan
                    </label>
                    <select id="create_rak_id" name="rak_id" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                        <option value="">-- Pilih Rak --</option>
                        @foreach ($rak as $itemRak)
                            <option value="{{ $itemRak->id }}" {{ old('rak_id') == $itemRak->id ? 'selected' : '' }}>
                                {{ $itemRak->kode_rak ? $itemRak->kode_rak . ' - ' : '' }}{{ $itemRak->nama_rak ?? ('Rak #' . $itemRak->id) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="create_kode_barcode" class="block text-xs font-semibold text-slate-700 mb-1">
                        Kode Barcode (Otomatis)
                    </label>
                    <input type="text" id="create_kode_barcode" name="kode_barcode"
                           value="{{ old('kode_barcode') }}" maxlength="100" required readonly
                           placeholder="Pilih buku terlebih dahulu"
                           class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 text-sm font-mono text-slate-800 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="create_kondisi" class="block text-xs font-semibold text-slate-700 mb-1">
                        Kondisi
                    </label>
                    <select id="create_kondisi" name="kondisi" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                        <option value="bagus" {{ old('kondisi', 'bagus') == 'bagus' ? 'selected' : '' }}>Bagus</option>
                        <option value="rusak" {{ old('kondisi') == 'rusak' ? 'selected' : '' }}>Rusak</option>
                        <option value="hilang" {{ old('kondisi') == 'hilang' ? 'selected' : '' }}>Hilang</option>
                    </select>
                </div>

                <div>
                    <label for="create_status" class="block text-xs font-semibold text-slate-700 mb-1">
                        Status
                    </label>
                    <select id="create_status" name="status" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                        <option value="tersedia" {{ old('status', 'tersedia') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="dipinjam" {{ old('status') == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                        <option value="perawatan" {{ old('status') == 'perawatan' ? 'selected' : '' }}>Perawatan</option>
                    </select>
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
            <h4 class="font-bold text-slate-900 text-sm">Edit Eksemplar Buku</h4>
            <button type="button" onclick="closeEditModal()" class="text-slate-400 hover:text-slate-700 text-xl leading-none cursor-pointer">&times;</button>
        </div>
        <form id="editForm" method="POST" class="px-4 py-3 space-y-3">
            @csrf
            @method('PUT')
            <div>
                <label for="edit_buku_id" class="block text-xs font-semibold text-slate-700 mb-1">
                    Buku
                </label>
                <select id="edit_buku_id" name="buku_id" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                    @foreach ($book as $itemBook)
                        <option value="{{ $itemBook->id }}"
                                data-cover="{{ $itemBook->cover_image ? asset('storage/' . $itemBook->cover_image) : '' }}"
                                data-judul="{{ $itemBook->judul }}"
                                data-isbn="{{ $itemBook->isbn }}">
                            {{ $itemBook->judul }}
                        </option>
                    @endforeach
                </select>

                <div id="edit_book_preview" class="hidden mt-2 p-2.5 rounded-lg border border-slate-200 bg-slate-50/70 flex items-center gap-3">
                    <img id="edit_book_cover" src="" alt="Cover Buku" class="hidden w-10 h-14 object-cover rounded-md border border-slate-200 shrink-0">
                    <div id="edit_book_nocover" class="hidden w-10 h-14 rounded-md border border-slate-200 bg-slate-100 items-center justify-center text-[10px] font-medium text-slate-500 text-center px-1 shrink-0">
                        No Cover
                    </div>
                    <div class="min-w-0">
                        <div id="edit_book_title" class="text-xs font-semibold text-slate-900 truncate"></div>
                        <div id="edit_book_isbn" class="font-mono text-[11px] text-slate-500 mt-0.5"></div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="edit_rak_id" class="block text-xs font-semibold text-slate-700 mb-1">
                        Rak Penyimpanan
                    </label>
                    <select id="edit_rak_id" name="rak_id" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                        @foreach ($rak as $itemRak)
                            <option value="{{ $itemRak->id }}">
                                {{ $itemRak->kode_rak ? $itemRak->kode_rak . ' - ' : '' }}{{ $itemRak->nama_rak ?? ('Rak #' . $itemRak->id) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="edit_kode_barcode" class="block text-xs font-semibold text-slate-700 mb-1">
                        Kode Barcode
                    </label>
                    <input type="text" id="edit_kode_barcode" name="kode_barcode" maxlength="100" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm font-mono text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="edit_kondisi" class="block text-xs font-semibold text-slate-700 mb-1">
                        Kondisi
                    </label>
                    <select id="edit_kondisi" name="kondisi" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                        <option value="bagus">Bagus</option>
                        <option value="rusak">Rusak</option>
                        <option value="hilang">Hilang</option>
                    </select>
                </div>

                <div>
                    <label for="edit_status" class="block text-xs font-semibold text-slate-700 mb-1">
                        Status
                    </label>
                    <select id="edit_status" name="status" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                        <option value="tersedia">Tersedia</option>
                        <option value="dipinjam">Dipinjam</option>
                        <option value="perawatan">Perawatan</option>
                    </select>
                </div>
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
        $('#eksemplarTable').DataTable({
            responsive: true,
            pageLength: 10,
            columnDefs: [
                { orderable: false, targets: [0, 6] }
            ],
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ eksemplar",
                infoEmpty: "Menampilkan 0 eksemplar",
                infoFiltered: "(disaring dari _MAX_ total eksemplar)",
                zeroRecords: "Data eksemplar tidak ditemukan",
                emptyTable: "Belum ada data eksemplar",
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
            const kodeBarcode = $(this).data('name') || 'eksemplar ini';

            Swal.fire({
                title: 'Hapus Eksemplar?',
                html: `Eksemplar <strong>${kodeBarcode}</strong> akan dihapus dari daftar.`,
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
    const updateUrlTemplate = "{{ route('admin.eksemplar-buku.update', ':id') }}";

    const existingEksemplars = @json($eksemplar->map(fn($e) => ['buku_id' => $e->buku_id, 'kode_barcode' => $e->kode_barcode])->values());
    const existingBarcodes = new Set(existingEksemplars.map(item => item.kode_barcode));
    const sessionIsbnCodeMap = new Map();

    function getTitleInitials(judul) {
        const words = (judul || '')
            .toUpperCase()
            .replace(/[^A-Z0-9\s]/g, ' ')
            .trim()
            .split(/\s+/)
            .filter(Boolean);

        if (words.length === 0) return 'BK';
        if (words.length === 1) return words[0].slice(0, 3);
        return words.map(w => w[0]).join('');
    }

    function pickRandomIsbnDigits(isbn) {
        const digits = (isbn || '').replace(/\D/g, '');
        if (digits.length === 0) {
            return String(Math.floor(Math.random() * 1000)).padStart(3, '0');
        }

        let code = '';
        for (let i = 0; i < 3; i++) {
            const idx = Math.floor(Math.random() * digits.length);
            code += digits[idx];
        }
        return code;
    }

    function getOrCreateBookIsbnCode(bookId, isbn) {
        const key = String(bookId);
        if (sessionIsbnCodeMap.has(key)) {
            return sessionIsbnCodeMap.get(key);
        }

        const existingForBook = existingEksemplars.find(item => String(item.buku_id) === key);
        if (existingForBook && existingForBook.kode_barcode) {
            const parts = String(existingForBook.kode_barcode).split('-');
            if (parts.length >= 3 && /^\d{3}$/.test(parts[parts.length - 2])) {
                sessionIsbnCodeMap.set(key, parts[parts.length - 2]);
                return parts[parts.length - 2];
            }
        }

        const generated = pickRandomIsbnDigits(isbn);
        sessionIsbnCodeMap.set(key, generated);
        return generated;
    }

    function getNextSequence(bookId) {
        const key = String(bookId);
        const bookItems = existingEksemplars.filter(item => String(item.buku_id) === key);

        let maxNum = 0;
        bookItems.forEach(item => {
            const match = String(item.kode_barcode || '').match(/-(\d{3,})$/);
            if (match) {
                const n = parseInt(match[1], 10);
                if (n > maxNum) maxNum = n;
            }
        });

        const nextNum = Math.max(maxNum + 1, bookItems.length + 1);
        return String(nextNum).padStart(3, '0');
    }

    function generateBarcodeFromSelectedBook() {
        const select = document.getElementById('create_buku_id');
        const barcodeInput = document.getElementById('create_kode_barcode');
        if (!select || !barcodeInput) return;

        const bookId = select.value;
        const option = select.options[select.selectedIndex];

        if (!bookId || !option) {
            barcodeInput.value = '';
            return;
        }

        const judul = option.dataset.judul || '';
        const isbn = option.dataset.isbn || '';

        const initials = getTitleInitials(judul);
        const seq = getNextSequence(bookId);
        let isbnCode = getOrCreateBookIsbnCode(bookId, isbn);
        let candidate = `${initials}-${isbnCode}-${seq}`;

        let guard = 0;
        while (existingBarcodes.has(candidate) && guard < 15) {
            isbnCode = pickRandomIsbnDigits(isbn);
            sessionIsbnCodeMap.set(String(bookId), isbnCode);
            candidate = `${initials}-${isbnCode}-${seq}`;
            guard++;
        }

        barcodeInput.value = candidate;
    }

    function updateBookPreview(selectId, prefix) {
        const select = document.getElementById(selectId);
        const previewBox = document.getElementById(`${prefix}_book_preview`);
        const coverImg = document.getElementById(`${prefix}_book_cover`);
        const noCoverBox = document.getElementById(`${prefix}_book_nocover`);
        const titleEl = document.getElementById(`${prefix}_book_title`);
        const isbnEl = document.getElementById(`${prefix}_book_isbn`);

        if (!select || !previewBox) return;

        const option = select.options[select.selectedIndex];
        if (!select.value || !option) {
            previewBox.classList.add('hidden');
            return;
        }

        const cover = option.dataset.cover || '';
        const judul = option.dataset.judul || '';
        const isbn = option.dataset.isbn || '';

        titleEl.textContent = judul;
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

    document.getElementById('create_buku_id')?.addEventListener('change', () => {
        updateBookPreview('create_buku_id', 'create');
        generateBarcodeFromSelectedBook();
    });

    document.getElementById('edit_buku_id')?.addEventListener('change', () => {
        updateBookPreview('edit_buku_id', 'edit');
    });

    function openCreateModal() {
        updateBookPreview('create_buku_id', 'create');
        if (!document.getElementById('create_kode_barcode')?.value) {
            generateBarcodeFromSelectedBook();
        }
        createModal.classList.remove('hidden');
        createModal.classList.add('flex');
        document.getElementById('create_buku_id')?.focus();
    }

    function closeCreateModal() {
        createModal.classList.add('hidden');
        createModal.classList.remove('flex');
    }

    function openEditModal(item) {
        editForm.action = updateUrlTemplate.replace(':id', item.id);
        document.getElementById('edit_buku_id').value = item.buku_id ?? '';
        document.getElementById('edit_rak_id').value = item.rak_id ?? '';
        document.getElementById('edit_kode_barcode').value = item.kode_barcode ?? '';
        document.getElementById('edit_kondisi').value = item.kondisi ?? 'bagus';
        document.getElementById('edit_status').value = item.status ?? 'tersedia';

        updateBookPreview('edit_buku_id', 'edit');

        editModal.classList.remove('hidden');
        editModal.classList.add('flex');
        document.getElementById('edit_rak_id')?.focus();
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