<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Denda;
use App\Models\Ebook;
use App\Models\Member;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBuku = Book::count();

        $totalEbook = Ebook::count();

        $totalAnggota = Member::count();

        $peminjamanAktif = Peminjaman::where('status', 'aktif')->count();

        $dendaBelumLunas = Denda::whereIn('status_pembayaran', ['belum lunas', 'sebagian'])
            ->selectRaw('COALESCE(SUM(nominal_total - jumlah_dibayar), 0) as sisa_denda')
            ->value('sisa_denda') ?? 0;

        $peminjamanTerbaru = Peminjaman::with([
            'user',
            'petugas',
            'detailPeminjaman.eksemplar.buku',
        ])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(5)
            ->get()
            ->map(function (Peminjaman $item) {
                $judulBuku = $item->detailPeminjaman
                    ->map(fn ($detail) => $detail->eksemplar?->buku?->judul)
                    ->filter()
                    ->unique()
                    ->implode(', ');

                $item->nama_peminjam = $item->user?->nama;
                $item->nama_petugas = $item->petugas?->nama;
                $item->judul_buku = $judulBuku !== '' ? $judulBuku : '-';

                return $item;
            });

        $stokMenipis = Book::whereNotNull('stok_tersedia')
            ->where('stok_tersedia', '<=', 3)
            ->orderBy('stok_tersedia', 'asc')
            ->orderBy('id', 'asc')
            ->limit(5)
            ->get(['id', 'judul', 'isbn', 'stok_tersedia', 'total_stok']);

        return view('admin.dashboard', compact(
            'totalBuku',
            'totalEbook',
            'totalAnggota',
            'peminjamanAktif',
            'dendaBelumLunas',
            'peminjamanTerbaru',
            'stokMenipis'
        ));
    }
}