<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\EksemplarBuku;
use App\Models\RakBuku;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class EksemplarBukuController extends Controller
{
    public function index(Request $request)
    {
        $query = EksemplarBuku::with(['buku', 'book', 'rak'])->withCount('detailPeminjaman');

        if ($request->filled('buku_id')) {
            $query->where('buku_id', (int) $request->buku_id);
        }

        if ($request->filled('rak_id')) {
            $query->where('rak_id', (int) $request->rak_id);
        }

        if ($request->filled('kondisi') && in_array($request->kondisi, ['bagus', 'rusak', 'hilang'], true)) {
            $query->where('kondisi', $request->kondisi);
        }

        if ($request->filled('status') && in_array($request->status, ['tersedia', 'dipinjam', 'perawatan'], true)) {
            $query->where('status', $request->status);
        }

        $eksemplar = $query->orderByDesc('id')->get();
        $book = Book::orderBy('judul')->get();
        $rak = RakBuku::orderBy('kode_rak')->orderBy('id')->get();

        return view('admin.eksemplar-buku.index', compact('eksemplar', 'book', 'rak'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'buku_id'      => ['required', 'integer', 'exists:books,id'],
            'rak_id'       => ['required', 'integer', 'exists:rak_buku,id'],
            'kode_barcode' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('eksemplar_buku', 'kode_barcode')->whereNull('deleted_at'),
            ],
            'kondisi'      => ['required', Rule::in(['bagus', 'rusak', 'hilang'])],
            'status'       => ['required', Rule::in(['tersedia', 'dipinjam', 'perawatan'])],
        ]);

        DB::transaction(function () use ($validated) {
            $selectedBook = Book::find((int) $validated['buku_id']);
            $kodeBarcode = ! empty($validated['kode_barcode'])
                ? trim((string) $validated['kode_barcode'])
                : $this->generateUniqueBarcode($selectedBook);

            $eksemplar = EksemplarBuku::create([
                'buku_id'      => (int) $validated['buku_id'],
                'rak_id'       => (int) $validated['rak_id'],
                'kode_barcode' => $kodeBarcode,
                'kondisi'      => $validated['kondisi'],
                'status'       => $validated['status'],
            ]);

            $this->syncBookStock((int) $eksemplar->buku_id);
        });

        return redirect()->route('admin.eksemplar-buku.index')
            ->with('success', 'Data eksemplar buku berhasil ditambahkan.');
    }

    public function update(Request $request, EksemplarBuku $eksemplarBuku)
    {
        $oldBukuId = (int) $eksemplarBuku->buku_id;

        $validated = $request->validate([
            'buku_id'      => ['required', 'integer', 'exists:books,id'],
            'rak_id'       => ['required', 'integer', 'exists:rak_buku,id'],
            'kode_barcode' => [
                'required',
                'string',
                'max:100',
                Rule::unique('eksemplar_buku', 'kode_barcode')
                    ->ignore($eksemplarBuku->id)
                    ->whereNull('deleted_at'),
            ],
            'kondisi'      => ['required', Rule::in(['bagus', 'rusak', 'hilang'])],
            'status'       => ['required', Rule::in(['tersedia', 'dipinjam', 'perawatan'])],
        ]);

        DB::transaction(function () use ($eksemplarBuku, $validated, $oldBukuId) {
            $eksemplarBuku->update([
                'buku_id'      => (int) $validated['buku_id'],
                'rak_id'       => (int) $validated['rak_id'],
                'kode_barcode' => trim((string) $validated['kode_barcode']),
                'kondisi'      => $validated['kondisi'],
                'status'       => $validated['status'],
            ]);

            $newBukuId = (int) $eksemplarBuku->buku_id;
            $this->syncBookStock($oldBukuId);

            if ($newBukuId !== $oldBukuId) {
                $this->syncBookStock($newBukuId);
            }
        });

        return redirect()->route('admin.eksemplar-buku.index')
            ->with('success', 'Data eksemplar buku berhasil diperbarui.');
    }

    public function destroy(EksemplarBuku $eksemplarBuku)
    {
        if ($eksemplarBuku->detailPeminjaman()->exists()) {
            return redirect()->route('admin.eksemplar-buku.index')
                ->with('error', 'Eksemplar buku tidak dapat dihapus karena masih tercatat pada riwayat peminjaman.');
        }

        $bukuId = (int) $eksemplarBuku->buku_id;

        try {
            DB::transaction(function () use ($eksemplarBuku, $bukuId) {
                $eksemplarBuku->delete();
                $this->syncBookStock($bukuId);
            });
        } catch (QueryException) {
            return redirect()->route('admin.eksemplar-buku.index')
                ->with('error', 'Data eksemplar buku gagal dihapus karena masih terkait dengan data lain.');
        }

        return redirect()->route('admin.eksemplar-buku.index')
            ->with('success', 'Data eksemplar buku berhasil dihapus.');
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

    private function generateUniqueBarcode(?Book $book): string
    {
        $titlePart = $this->formatTitleCode($book?->judul ?? '');
        $isbnDigits = preg_replace('/\D/', '', (string) ($book?->isbn ?? ''));

        $existingItems = EksemplarBuku::withTrashed()
            ->where('buku_id', $book?->id ?? 0)
            ->pluck('kode_barcode');

        $maxSeq = $existingItems->count();
        foreach ($existingItems as $code) {
            if (preg_match('/-(\d{3,})$/', (string) $code, $matches)) {
                $maxSeq = max($maxSeq, (int) $matches[1]);
            }
        }
        $seqPart = str_pad((string) ($maxSeq + 1), 3, '0', STR_PAD_LEFT);

        for ($i = 0; $i < 20; $i++) {
            if ($isbnDigits !== '') {
                $isbnPart = '';
                $len = strlen($isbnDigits);
                for ($d = 0; $d < 3; $d++) {
                    $isbnPart .= $isbnDigits[random_int(0, $len - 1)];
                }
            } else {
                $isbnPart = str_pad((string) random_int(0, 999), 3, '0', STR_PAD_LEFT);
            }

            $candidate = "{$titlePart}-{$isbnPart}-{$seqPart}";
            $exists = EksemplarBuku::withTrashed()
                ->where('kode_barcode', $candidate)
                ->exists();

            if (! $exists) {
                return $candidate;
            }
        }

        return "{$titlePart}-" . strtoupper(Str::random(4)) . "-{$seqPart}";
    }

    private function formatTitleCode(string $judul): string
    {
        $clean = strtoupper(preg_replace('/[^A-Za-z0-9\s]/', ' ', $judul));
        $words = array_values(array_filter(preg_split('/\s+/', trim($clean))));

        if (count($words) === 0) {
            return 'BK';
        }
        if (count($words) === 1) {
            return substr($words[0], 0, 3);
        }

        $initials = '';
        foreach (array_slice($words, 0, 4) as $word) {
            $initials .= $word[0];
        }

        return $initials;
    }
}