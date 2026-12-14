<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Denda;
use App\Models\Ebook;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class AnggotaPortalController extends Controller
{
    public function dashboard(Request $request)
    {
        $user = $request->user()->load('member');
        $member = $user->member;

        $peminjamanAktif = Peminjaman::with(['detailPeminjaman.eksemplar.buku'])
            ->where('user_id', $user->id)
            ->where('status', 'aktif')
            ->orderByDesc('id')
            ->get();

        $jumlahBukuDipinjam = $peminjamanAktif->sum(function ($pinjam) {
            return $pinjam->detailPeminjaman->where('status', 'dipinjam')->count();
        });

        $riwayatPeminjaman = Peminjaman::with(['detailPeminjaman.eksemplar.buku', 'petugas'])
            ->where('user_id', $user->id)
            ->orderByDesc('id')
            ->limit(10)
            ->get();

        $dendaSaya = Denda::with(['detailPengembalian.detailPeminjaman.eksemplar.buku'])
            ->whereHas('detailPengembalian.detailPeminjaman.peminjaman', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->orderByDesc('id')
            ->get();

        $sisaTagihanDenda = $dendaSaya
            ->whereIn('status_pembayaran', ['belum lunas', 'sebagian'])
            ->sum(fn ($d) => max(0, (int) $d->nominal_total - (float) $d->jumlah_dibayar));

        $limitPinjam = (int) ($member->limit_pinjam_buku ?? 3);
        $sisaKuotaPinjam = max(0, $limitPinjam - $jumlahBukuDipinjam);

        return view('anggota.dashboard', compact(
            'user',
            'member',
            'peminjamanAktif',
            'jumlahBukuDipinjam',
            'limitPinjam',
            'sisaKuotaPinjam',
            'riwayatPeminjaman',
            'dendaSaya',
            'sisaTagihanDenda'
        ));
    }

    public function katalog(Request $request)
    {
        $query = Book::with(['publisher', 'categories', 'authors', 'ebooks']);

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('isbn', 'like', "%{$search}%")
                    ->orWhereHas('authors', fn ($a) => $a->where('nama_penulis', 'like', "%{$search}%"))
                    ->orWhereHas('categories', fn ($c) => $c->where('nama_kategori', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('kategori')) {
            $query->whereHas('categories', fn ($c) => $c->where('categories.id', $request->kategori));
        }

        $books = $query->orderByDesc('id')->paginate(12)->withQueryString();
        $totalEbook = Ebook::count();

        return view('anggota.katalog', compact('books', 'totalEbook'));
    }
}