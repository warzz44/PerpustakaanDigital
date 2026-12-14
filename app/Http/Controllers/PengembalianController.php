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
use Illuminate\Validation\Rule;

class PengembalianController extends Controller
{
    private const TARIF_DENDA_PER_HARI = 2000;

    private function indexRouteName(): string
    {
        return Route::has('admin.pengembalian.index')
            ? 'admin.pengembalian.index'
            : 'pengembalian.index';
    }

    public function index(Request $request)
    {
        $query = Pengembalian::with([
            'peminjaman.user',
            'peminjaman.petugas',
            'peminjaman.detailPeminjaman.eksemplar.buku',
            'peminjaman.detailPeminjaman.eksemplar.rak',
            'petugas',
            'detailPengembalian.detailPeminjaman.eksemplar.buku',
            'detailPengembalian.detailPeminjaman.eksemplar.rak',
            'detailPengembalian.denda',
        ]);

        if ($request->filled('tanggal')) {
            $query->whereDate('waktu_pengembalian', $request->tanggal);
        }

        if ($request->filled('petugas_id')) {
            $query->where('petugas_id', (int) $request->petugas_id);
        }

        $pengembalian = $query->orderByDesc('id')->get();

        $daftarPeminjamanAktif = Peminjaman::with([
            'user',
            'petugas',
            'detailPeminjaman.eksemplar.buku',
            'detailPeminjaman.eksemplar.rak',
        ])
            ->where('status', 'aktif')
            ->orderByDesc('id')
            ->get();

        $petugasList = User::orderBy('nama')->orderBy('id')->get();
        $nextKodePengembalian = $this->generateNextKodePengembalian();

        return view('admin.pengembalian.index', compact(
            'pengembalian',
            'daftarPeminjamanAktif',
            'petugasList',
            'nextKodePengembalian'
        ));
    }

    public function store(Request $request)
    {
        if (! $request->filled('petugas_id') && Auth::check()) {
            $request->merge(['petugas_id' => Auth::id()]);
        }

        $validated = $request->validate([
            'kode_pengembalian'   => [
                'required',
                'string',
                'max:50',
                Rule::unique('pengembalian', 'kode_pengembalian')->whereNull('deleted_at'),
            ],
            'peminjaman_id'       => ['required', 'integer', 'exists:peminjaman,id'],
            'petugas_id'          => ['required', 'integer', 'exists:users,id'],
            'waktu_pengembalian'  => ['nullable', 'date'],
            'status_penyelesaian' => [
                'nullable',
                Rule::in(['dikembalikan baik', 'dikembalikan rusak', 'dinyatakan hilang']),
            ],
            'catatan_kondisi'     => ['nullable', 'string'],
            'ada_denda'           => ['nullable', 'boolean'],
            'jenis_denda'         => ['nullable', Rule::in(['terlambat', 'rusak', 'hilang'])],
            'nominal_total'       => ['nullable', 'integer', 'min:0'],
            'jumlah_dibayar'      => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'status_pembayaran'   => ['nullable', Rule::in(['belum lunas', 'sebagian', 'lunas'])],
            'keterangan_denda'    => ['nullable', 'string'],
        ]);

        $waktuKembali = ! empty($validated['waktu_pengembalian'])
            ? Carbon::parse($validated['waktu_pengembalian'])
            : now();

        $statusPenyelesaian = $validated['status_penyelesaian'] ?? 'dikembalikan baik';

        $errorMessage = null;

        DB::transaction(function () use (
            $request,
            $validated,
            $waktuKembali,
            $statusPenyelesaian,
            &$errorMessage
        ) {
            $peminjaman = Peminjaman::with('detailPeminjaman.eksemplar')->findOrFail((int) $validated['peminjaman_id']);

            $detailPeminjaman = DetailPeminjaman::where('peminjaman_id', $peminjaman->id)->first();

            if (! $detailPeminjaman) {
                $errorMessage = 'Data detail peminjaman / eksemplar buku tidak ditemukan untuk transaksi ini.';
                return;
            }

            $detailPeminjaman->update(['status' => 'dikembalikan']);

            $eksemplar = EksemplarBuku::find($detailPeminjaman->eksemplar_id);
            if ($eksemplar) {
                $kondisiEks = match ($statusPenyelesaian) {
                    'dikembalikan rusak' => 'rusak',
                    'dinyatakan hilang'  => 'hilang',
                    default              => 'bagus',
                };

                $statusEks = match ($statusPenyelesaian) {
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

            $pengembalian = Pengembalian::create([
                'kode_pengembalian'  => trim((string) $validated['kode_pengembalian']),
                'peminjaman_id'      => (int) $peminjaman->id,
                'petugas_id'         => (int) $validated['petugas_id'],
                'waktu_pengembalian' => $waktuKembali,
            ]);

            $peminjaman->update([
                'tgl_kembali' => $waktuKembali->toDateString(),
                'status'      => 'selesai',
            ]);

            $hariTerlambat = $this->hitungHariTerlambat($peminjaman->tgl_jatuh_tempo, $waktuKembali);
            $estimasiTerlambat = $hariTerlambat * self::TARIF_DENDA_PER_HARI;

            $catatanKondisi = ! empty($validated['catatan_kondisi'])
                ? $validated['catatan_kondisi']
                : ($hariTerlambat > 0
                    ? "Terlambat {$hariTerlambat} hari ({$statusPenyelesaian})"
                    : "Status penyelesaian: {$statusPenyelesaian}");

            $detailPengembalian = DetailPengembalian::create([
                'pengembalian_id'      => (int) $pengembalian->id,
                'detail_peminjaman_id' => (int) $detailPeminjaman->id,
                'status_penyelesaian'  => $statusPenyelesaian,
                'catatan_kondisi'      => $catatanKondisi,
            ]);

            $adaDenda = $request->boolean('ada_denda')
                || $hariTerlambat > 0
                || in_array($statusPenyelesaian, ['dikembalikan rusak', 'dinyatakan hilang'], true);

            $nominalTotal = isset($validated['nominal_total']) && $validated['nominal_total'] !== ''
                ? (int) $validated['nominal_total']
                : ($adaDenda ? $estimasiTerlambat : 0);

            if ($adaDenda || $nominalTotal > 0) {
                $jenisDenda = $validated['jenis_denda'] ?? match ($statusPenyelesaian) {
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
                        ? "Denda keterlambatan {$hariTerlambat} hari ({$pengembalian->kode_pengembalian})"
                        : "Denda {$jenisDenda} pada pengembalian {$pengembalian->kode_pengembalian}");

                Denda::create([
                    'detail_pengembalian_id' => (int) $detailPengembalian->id,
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
            ->with('success', 'Data pengembalian dan denda berhasil dicatat.');
    }

    public function update(Request $request, Pengembalian $pengembalian)
    {
        if (! $request->filled('petugas_id')) {
            $request->merge(['petugas_id' => $pengembalian->petugas_id ?? Auth::id()]);
        }

        $validated = $request->validate([
            'kode_pengembalian'  => [
                'required',
                'string',
                'max:50',
                Rule::unique('pengembalian', 'kode_pengembalian')
                    ->ignore($pengembalian->id)
                    ->whereNull('deleted_at'),
            ],
            'peminjaman_id'      => ['required', 'integer', 'exists:peminjaman,id'],
            'petugas_id'         => ['required', 'integer', 'exists:users,id'],
            'waktu_pengembalian' => ['required', 'date'],
        ]);

        DB::transaction(function () use ($pengembalian, $validated) {
            $waktuKembali = Carbon::parse($validated['waktu_pengembalian']);

            $pengembalian->update([
                'kode_pengembalian'  => trim((string) $validated['kode_pengembalian']),
                'peminjaman_id'      => (int) $validated['peminjaman_id'],
                'petugas_id'         => (int) $validated['petugas_id'],
                'waktu_pengembalian' => $waktuKembali,
            ]);

            Peminjaman::where('id', (int) $validated['peminjaman_id'])->update([
                'tgl_kembali' => $waktuKembali->toDateString(),
                'status'      => 'selesai',
            ]);
        });

        return redirect()->route($this->indexRouteName())
            ->with('success', 'Data pengembalian berhasil diperbarui.');
    }

    public function destroy(Pengembalian $pengembalian)
    {
        try {
            DB::transaction(function () use ($pengembalian) {
                $detailKembaliList = DetailPengembalian::where('pengembalian_id', $pengembalian->id)->get();

                foreach ($detailKembaliList as $detailKembali) {
                    Denda::where('detail_pengembalian_id', $detailKembali->id)->delete();
                    $detailKembali->delete();
                }

                $pengembalian->delete();
            });
        } catch (QueryException) {
            return redirect()->route($this->indexRouteName())
                ->with('error', 'Data pengembalian tidak dapat dihapus karena masih terkait dengan data lain.');
        }

        return redirect()->route($this->indexRouteName())
            ->with('success', 'Data pengembalian berhasil dihapus.');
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

    private function generateNextKodePengembalian(): string
    {
        $lastId = (int) Pengembalian::withTrashed()->max('id');
        $nextNumber = $lastId + 1;

        do {
            $kode = 'KBL-' . now()->format('Ymd') . '-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
            $exists = Pengembalian::withTrashed()->where('kode_pengembalian', $kode)->exists();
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