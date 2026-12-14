<?php

namespace App\Http\Controllers;

use App\Models\Denda;
use App\Models\DetailPengembalian;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

class DendaController extends Controller
{
    private function indexRouteName(): string
    {
        return Route::has('admin.denda.index')
            ? 'admin.denda.index'
            : 'denda.index';
    }

    public function index(Request $request)
    {
        $relations = [
            'detailPengembalian.detailPeminjaman.eksemplar.buku',
            'detailPengembalian.detailPeminjaman.eksemplar.rak',
            'detailPengembalian.pengembalian.petugas',
            'detailPengembalian.pengembalian.peminjaman.user',
            'detailPengembalian.pengembalian.peminjaman.petugas',
        ];

        $query = Denda::with($relations);

        if ($request->filled('jenis_denda') && in_array($request->jenis_denda, ['terlambat', 'rusak', 'hilang'], true)) {
            $query->where('jenis_denda', $request->jenis_denda);
        }

        if ($request->filled('status_pembayaran') && in_array($request->status_pembayaran, ['belum lunas', 'sebagian', 'lunas'], true)) {
            $query->where('status_pembayaran', $request->status_pembayaran);
        }

        $denda = $query->orderByDesc('id')->get();

        $detailPengembalianList = DetailPengembalian::with([
            'detailPeminjaman.eksemplar.buku',
            'detailPeminjaman.eksemplar.rak',
            'pengembalian.petugas',
            'pengembalian.peminjaman.user',
            'pengembalian.peminjaman.petugas',
        ])->orderByDesc('id')->get();

        return view('admin.denda.index', compact('denda', 'detailPengembalianList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'detail_pengembalian_id' => ['required', 'integer', 'exists:detail_pengembalian,id'],
            'jenis_denda'            => ['required', Rule::in(['terlambat', 'rusak', 'hilang'])],
            'nominal_total'          => ['required', 'integer', 'min:0'],
            'jumlah_dibayar'         => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'status_pembayaran'      => ['nullable', Rule::in(['belum lunas', 'sebagian', 'lunas'])],
            'tgl_pembayaran'         => ['nullable', 'date'],
            'keterangan'             => ['nullable', 'string'],
        ]);

        $nominalTotal = (int) $validated['nominal_total'];
        $jumlahDibayar = isset($validated['jumlah_dibayar']) && $validated['jumlah_dibayar'] !== ''
            ? round((float) $validated['jumlah_dibayar'], 2)
            : 0.00;

        $statusPembayaran = $validated['status_pembayaran']
            ?? $this->resolveStatusPembayaran($jumlahDibayar, $nominalTotal);

        $tglPembayaran = ! empty($validated['tgl_pembayaran'])
            ? Carbon::parse($validated['tgl_pembayaran'])
            : ($jumlahDibayar > 0 ? now() : null);

        DB::transaction(function () use (
            $validated,
            $nominalTotal,
            $jumlahDibayar,
            $statusPembayaran,
            $tglPembayaran
        ) {
            Denda::create([
                'detail_pengembalian_id' => (int) $validated['detail_pengembalian_id'],
                'jenis_denda'            => $validated['jenis_denda'],
                'nominal_total'          => $nominalTotal,
                'jumlah_dibayar'         => number_format($jumlahDibayar, 2, '.', ''),
                'status_pembayaran'      => $statusPembayaran,
                'tgl_pembayaran'         => $tglPembayaran,
                'keterangan'             => $validated['keterangan'] ?? null,
            ]);
        });

        return redirect()->route($this->indexRouteName())
            ->with('success', 'Data denda berhasil disimpan.');
    }

    public function update(Request $request, Denda $denda)
    {
        $validated = $request->validate([
            'detail_pengembalian_id' => ['required', 'integer', 'exists:detail_pengembalian,id'],
            'jenis_denda'            => ['required', Rule::in(['terlambat', 'rusak', 'hilang'])],
            'nominal_total'          => ['required', 'integer', 'min:0'],
            'jumlah_dibayar'         => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'status_pembayaran'      => ['nullable', Rule::in(['belum lunas', 'sebagian', 'lunas'])],
            'tgl_pembayaran'         => ['nullable', 'date'],
            'keterangan'             => ['nullable', 'string'],
        ]);

        $nominalTotal = (int) $validated['nominal_total'];
        $jumlahDibayar = round((float) $validated['jumlah_dibayar'], 2);

        $statusPembayaran = $validated['status_pembayaran']
            ?? $this->resolveStatusPembayaran($jumlahDibayar, $nominalTotal);

        $tglPembayaran = ! empty($validated['tgl_pembayaran'])
            ? Carbon::parse($validated['tgl_pembayaran'])
            : ($jumlahDibayar > 0 ? ($denda->tgl_pembayaran ?? now()) : null);

        DB::transaction(function () use (
            $denda,
            $validated,
            $nominalTotal,
            $jumlahDibayar,
            $statusPembayaran,
            $tglPembayaran
        ) {
            $denda->update([
                'detail_pengembalian_id' => (int) $validated['detail_pengembalian_id'],
                'jenis_denda'            => $validated['jenis_denda'],
                'nominal_total'          => $nominalTotal,
                'jumlah_dibayar'         => number_format($jumlahDibayar, 2, '.', ''),
                'status_pembayaran'      => $statusPembayaran,
                'tgl_pembayaran'         => $tglPembayaran,
                'keterangan'             => $validated['keterangan'] ?? null,
            ]);
        });

        return redirect()->route($this->indexRouteName())
            ->with('success', 'Data denda berhasil diperbarui.');
    }

    public function destroy(Denda $denda)
    {
        try {
            DB::transaction(function () use ($denda) {
                $denda->delete();
            });
        } catch (QueryException) {
            return redirect()->route($this->indexRouteName())
                ->with('error', 'Data denda tidak dapat dihapus karena masih terkait dengan data lain.');
        }

        return redirect()->route($this->indexRouteName())
            ->with('success', 'Data denda berhasil dihapus.');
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