<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Denda;
use App\Models\DetailPeminjaman;
use App\Models\DetailPengembalian;
use App\Models\EksemplarBuku;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PeminjamanController extends Controller
{
    private const TARIF_DENDA_PER_HARI = 2000;

    private function indexRouteName(): string
    {
        return Route::has('admin.peminjaman.index')
            ? 'admin.peminjaman.index'
            : 'peminjaman.index';
    }

    public function index(Request $request)
    {
        $query = Peminjaman::with([
            'user',
            'petugas',
            'detailPeminjaman.eksemplar.buku',
            'detailPeminjaman.eksemplar.rak',
            'pengembalian',
        ]);

        if ($request->filled('status') && in_array($request->status, ['aktif', 'selesai'], true)) {
            $query->where('status', $request->status);
        }

        if ($request->filled('tgl_peminjaman')) {
            $query->whereDate('tgl_peminjaman', $request->tgl_peminjaman);
        }

        if ($request->filled('tgl_jatuh_tempo')) {
            $query->whereDate('tgl_jatuh_tempo', $request->tgl_jatuh_tempo);
        }

        $peminjaman = $query->orderByDesc('id')->get();
        $users = User::orderBy('nama')->orderBy('id')->get();
        $books = Book::orderBy('judul')->get();
        $eksemplarList = EksemplarBuku::with(['buku', 'book', 'rak'])->orderBy('kode_barcode')->get();
        $nextKodeTransaksi = $this->generateNextKodeTransaksi();

        return view('admin.peminjaman.index', compact(
            'peminjaman',
            'users',
            'books',
            'eksemplarList',
            'nextKodeTransaksi'
        ));
    }

    public function store(Request $request)
    {
        if (! $request->filled('petugas_id') && Auth::check()) {
            $request->merge(['petugas_id' => Auth::id()]);
        }

        $validated = $request->validate([
            'kode_transaksi'  => ['required', 'string', 'max:20', Rule::unique('peminjaman', 'kode_transaksi')->whereNull('deleted_at')],
            'user_id'         => ['required', 'integer', 'exists:users,id'],
            'petugas_id'      => ['required', 'integer', 'exists:users,id'],
            'eksemplar_id'    => ['required', 'integer', 'exists:eksemplar_buku,id'],
            'tgl_peminjaman'  => ['required', 'date'],
            'tgl_jatuh_tempo' => ['nullable', 'date', 'after_or_equal:tgl_peminjaman'],
        ]);

        $errorMessage = null;

        DB::transaction(function () use ($validated, &$errorMessage) {
            $eksemplar = EksemplarBuku::findOrFail((int) $validated['eksemplar_id']);

            if ($eksemplar->status === 'dipinjam') {
                $errorMessage = "Eksemplar {$eksemplar->kode_barcode} sedang dipinjam.";
                return;
            }

            $peminjaman = Peminjaman::create([
                'kode_transaksi'  => trim((string) $validated['kode_transaksi']),
                'user_id'         => (int) $validated['user_id'],
                'petugas_id'      => (int) $validated['petugas_id'],
                'tgl_peminjaman'  => $validated['tgl_peminjaman'],
                'tgl_jatuh_tempo' => $validated['tgl_jatuh_tempo'] ?? null,
                'tgl_kembali'     => null,
                'status'          => 'aktif',
            ]);

            DetailPeminjaman::updateOrCreate(
                ['peminjaman_id' => $peminjaman->id],
                [
                    'eksemplar_id' => (int) $eksemplar->id,
                    'status'       => 'dipinjam',
                ]
            );

            $eksemplar->update([
                'status' => 'dipinjam',
            ]);

            $this->syncBookStock((int) $eksemplar->buku_id);
        });

        if ($errorMessage) {
            return redirect()->route($this->indexRouteName())->with('error', $errorMessage);
        }

        return redirect()->route($this->indexRouteName())
            ->with('success', 'Data peminjaman berhasil ditambahkan.');
    }

    public function update(Request $request, Peminjaman $peminjaman)
    {
        if (! $request->filled('petugas_id')) {
            $request->merge(['petugas_id' => $peminjaman->petugas_id ?? Auth::id()]);
        }

        $validated = $request->validate([
            'kode_transaksi'  => [
                'required',
                'string',
                'max:20',
                Rule::unique('peminjaman', 'kode_transaksi')->ignore($peminjaman->id)->whereNull('deleted_at'),
            ],
            'user_id'         => ['required', 'integer', 'exists:users,id'],
            'petugas_id'      => ['required', 'integer', 'exists:users,id'],
            'eksemplar_id'    => ['required', 'integer', 'exists:eksemplar_buku,id'],
            'tgl_peminjaman'  => ['required', 'date'],
            'tgl_jatuh_tempo' => ['nullable', 'date', 'after_or_equal:tgl_peminjaman'],
            'tgl_kembali'     => ['nullable', 'date'],
            'status'          => ['required', Rule::in(['aktif', 'selesai'])],
        ]);

        DB::transaction(function () use ($peminjaman, $validated) {
            $previousDetail = DetailPeminjaman::where('peminjaman_id', $peminjaman->id)->first();
            $oldEksemplarId = $previousDetail?->eksemplar_id ? (int) $previousDetail->eksemplar_id : null;

            $eksemplar = EksemplarBuku::findOrFail((int) $validated['eksemplar_id']);
            $statusDetail = $validated['status'] === 'selesai' ? 'dikembalikan' : 'dipinjam';

            $peminjaman->update([
                'kode_transaksi'  => trim((string) $validated['kode_transaksi']),
                'user_id'         => (int) $validated['user_id'],
                'petugas_id'      => (int) $validated['petugas_id'],
                'tgl_peminjaman'  => $validated['tgl_peminjaman'],
                'tgl_jatuh_tempo' => $validated['tgl_jatuh_tempo'] ?? null,
                'tgl_kembali'     => $validated['tgl_kembali'] ?? null,
                'status'          => $validated['status'],
            ]);

            DetailPeminjaman::updateOrCreate(
                ['peminjaman_id' => $peminjaman->id],
                [
                    'eksemplar_id' => (int) $eksemplar->id,
                    'status'       => $statusDetail,
                ]
            );

            if ($oldEksemplarId && $oldEksemplarId !== (int) $eksemplar->id) {
                $oldEksemplar = EksemplarBuku::find($oldEksemplarId);
                if ($oldEksemplar) {
                    $oldEksemplar->update(['status' => 'tersedia']);
                    $this->syncBookStock((int) $oldEksemplar->buku_id);
                }
            }

            $eksemplar->update([
                'status' => $validated['status'] === 'selesai' ? 'tersedia' : 'dipinjam',
            ]);

            $this->syncBookStock((int) $eksemplar->buku_id);
        });

        return redirect()->route($this->indexRouteName())
            ->with('success', 'Data peminjaman berhasil diperbarui.');
    }

    public function complete(Request $request, Peminjaman $peminjaman)
    {
        if (! $request->filled('petugas_id') && Auth::check()) {
            $request->merge(['petugas_id' => Auth::id()]);
        }

        $validated = $request->validate([
            'petugas_id'           => ['required', 'integer', 'exists:users,id'],
            'tgl_kembali'          => ['nullable', 'date'],
            'kondisi_pengembalian' => [
                'nullable',
                Rule::in(['dikembalikan baik', 'dikembalikan rusak', 'dinyatakan hilang']),
            ],
            'catatan_kondisi'      => ['nullable', 'string'],
            'ada_denda'            => ['nullable', 'boolean'],
            'jenis_denda'          => ['nullable', Rule::in(['terlambat', 'rusak', 'hilang'])],
            'nominal_total'        => ['nullable', 'integer', 'min:0'],
            'jumlah_dibayar'       => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'status_pembayaran'    => ['nullable', Rule::in(['belum lunas', 'sebagian', 'lunas'])],
            'keterangan_denda'     => ['nullable', 'string'],
        ]);

        $tglKembali = ! empty($validated['tgl_kembali'])
            ? Carbon::parse($validated['tgl_kembali'])
            : now();

        $kondisiPengembalian = $validated['kondisi_pengembalian'] ?? 'dikembalikan baik';

        $errorMessage = null;

        DB::transaction(function () use (
            $request,
            $validated,
            $peminjaman,
            $tglKembali,
            $kondisiPengembalian,
            &$errorMessage
        ) {
            $detailPeminjaman = DetailPeminjaman::where('peminjaman_id', $peminjaman->id)->first();

            if (! $detailPeminjaman) {
                $errorMessage = 'Detail peminjaman / eksemplar buku tidak ditemukan untuk transaksi ini.';
                return;
            }

            $detailPeminjaman->update(['status' => 'dikembalikan']);

            $eksemplar = EksemplarBuku::find($detailPeminjaman->eksemplar_id);
            if ($eksemplar) {
                $kondisiEks = match ($kondisiPengembalian) {
                    'dikembalikan rusak' => 'rusak',
                    'dinyatakan hilang'  => 'hilang',
                    default              => 'bagus',
                };

                $statusEks = match ($kondisiPengembalian) {
                    'dikembalikan baik'  => 'tersedia',
                    'dikembalikan rusak' => 'perawatan',
                    'dinyatakan hilang'  => 'perawatan',
                    default              => 'tersedia',
                };

                $eksemplar->update([
                    'kondisi' => $kondisiEks,
                    'status'  => $statusEks,
                ]);

                $this->syncBookStock((int) $eksemplar->buku_id);
            }

            $peminjaman->update([
                'tgl_kembali' => $tglKembali->toDateString(),
                'status'      => 'selesai',
            ]);

            $hariTerlambat = $this->hitungHariTerlambat($peminjaman->tgl_jatuh_tempo, $tglKembali);
            $estimasiTerlambat = $hariTerlambat * self::TARIF_DENDA_PER_HARI;

            $pengembalian = Pengembalian::create([
                'kode_pengembalian'  => 'KBL-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
                'peminjaman_id'      => $peminjaman->id,
                'petugas_id'         => (int) $validated['petugas_id'],
                'waktu_pengembalian' => $tglKembali,
            ]);

            $catatanKondisi = ! empty($validated['catatan_kondisi'])
                ? $validated['catatan_kondisi']
                : ($hariTerlambat > 0
                    ? "Terlambat {$hariTerlambat} hari ({$kondisiPengembalian})"
                    : "Pengembalian: {$kondisiPengembalian}");

            $detailPengembalian = DetailPengembalian::create([
                'pengembalian_id'      => $pengembalian->id,
                'detail_peminjaman_id' => $detailPeminjaman->id,
                'status_penyelesaian'  => $kondisiPengembalian,
                'catatan_kondisi'      => $catatanKondisi,
            ]);

            $adaDenda = $request->boolean('ada_denda')
                || $hariTerlambat > 0
                || in_array($kondisiPengembalian, ['dikembalikan rusak', 'dinyatakan hilang'], true);

            $nominalTotal = isset($validated['nominal_total']) && $validated['nominal_total'] !== ''
                ? (int) $validated['nominal_total']
                : ($adaDenda ? $estimasiTerlambat : 0);

            if ($adaDenda || $nominalTotal > 0) {
                $jenisDenda = $validated['jenis_denda'] ?? match ($kondisiPengembalian) {
                    'dinyatakan hilang'  => 'hilang',
                    'dikembalikan rusak' => 'rusak',
                    default              => 'terlambat',
                };

                $jumlahDibayar = isset($validated['jumlah_dibayar']) && $validated['jumlah_dibayar'] !== ''
                    ? round((float) $validated['jumlah_dibayar'], 2)
                    : 0.00;

                $statusPembayaran = $validated['status_pembayaran']
                    ?? $this->resolveStatusPembayaran($jumlahDibayar, $nominalTotal);

                $keteranganDenda = ! empty($validated['keterangan_denda'])
                    ? $validated['keterangan_denda']
                    : ($hariTerlambat > 0 && $jenisDenda === 'terlambat'
                        ? "Denda keterlambatan {$hariTerlambat} hari ({$peminjaman->kode_transaksi})"
                        : "Denda {$jenisDenda} pada transaksi {$peminjaman->kode_transaksi}");

                Denda::create([
                    'detail_pengembalian_id' => $detailPengembalian->id,
                    'jenis_denda'            => $jenisDenda,
                    'nominal_total'          => $nominalTotal,
                    'jumlah_dibayar'         => number_format($jumlahDibayar, 2, '.', ''),
                    'status_pembayaran'      => $statusPembayaran,
                    'tgl_pembayaran'         => $jumlahDibayar > 0 ? now() : null,
                    'keterangan'             => $keteranganDenda,
                ]);
            }
        });

        if ($errorMessage) {
            return redirect()->route($this->indexRouteName())->with('error', $errorMessage);
        }

        return redirect()->route($this->indexRouteName())
            ->with('success', 'Peminjaman berhasil diselesaikan beserta data pengembalian dan dendanya.');
    }

    public function destroy(Peminjaman $peminjaman)
    {
        try {
            DB::transaction(function () use ($peminjaman) {
                $details = DetailPeminjaman::where('peminjaman_id', $peminjaman->id)->get();
                $affectedBookIds = [];

                foreach ($details as $detail) {
                    if ($detail->eksemplar_id) {
                        $eksemplar = EksemplarBuku::find($detail->eksemplar_id);
                        if ($eksemplar) {
                            $eksemplar->update(['status' => 'tersedia']);
                            $affectedBookIds[] = (int) $eksemplar->buku_id;
                        }
                    }
                    $detail->delete();
                }

                $peminjaman->delete();

                foreach (array_unique($affectedBookIds) as $bukuId) {
                    $this->syncBookStock($bukuId);
                }
            });
        } catch (QueryException) {
            return redirect()->route($this->indexRouteName())
                ->with('error', 'Data peminjaman tidak dapat dihapus karena masih terkait dengan data lain.');
        }

        return redirect()->route($this->indexRouteName())
            ->with('success', 'Data peminjaman berhasil dihapus.');
    }

    private function syncBookStock(int $bukuId): void
    {
        $book = Book::find($bukuId);
        if (! $book) {
            return;
        }

        $totalStok = EksemplarBuku::where('buku_id', $bukuId)->count();
        $stokTersedia = EksemplarBuku::where('buku_id', $bukuId)
            ->where('status', 'tersedia')
            ->where('kondisi', 'bagus')
            ->count();

        $book->update([
            'total_stok'    => $totalStok,
            'stok_tersedia' => $stokTersedia,
        ]);
    }

    private function generateNextKodeTransaksi(): string
    {
        $lastId = (int) Peminjaman::withTrashed()->max('id');
        $nextNumber = $lastId + 1;

        do {
            $kode = 'PJM-' . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
            $exists = Peminjaman::withTrashed()->where('kode_transaksi', $kode)->exists();
            $nextNumber++;
        } while ($exists);

        return $kode;
    }

    private function hitungHariTerlambat($tglJatuhTempo, Carbon $waktuKembali): int
    {
        if (! $tglJatuhTempo) {
            return 0;
        }

        $jatuhTempo = Carbon::parse($tglJatuhTempo)->startOfDay();
        $kembaliDay = $waktuKembali->copy()->startOfDay();

        if ($kembaliDay->greaterThan($jatuhTempo)) {
            return $jatuhTempo->diffInDays($kembaliDay);
        }

        return 0;
    }

    private function resolveStatusPembayaran(float $jumlahDibayar, int $nominalTotal): string
    {
        if ($nominalTotal <= 0 || $jumlahDibayar >= $nominalTotal) {
            return 'lunas';
        }

        if ($jumlahDibayar > 0) {
            return 'sebagian';
        }

        return 'belum lunas';
    }
}