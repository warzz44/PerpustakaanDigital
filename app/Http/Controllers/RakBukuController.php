<?php

namespace App\Http\Controllers;

use App\Models\RakBuku;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RakBukuController extends Controller
{
    public function index(Request $request)
    {
        $query = RakBuku::query()->withCount('eksemplarBuku');

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('kode_rak', 'like', "%{$search}%")
                    ->orWhere('nama_rak', 'like', "%{$search}%")
                    ->orWhere('deskripsi_lokasi', 'like', "%{$search}%");
            });
        }

        $rak = $query->orderBy('kode_rak')->orderByDesc('id')->get();

        return view('admin.rak_buku.index', compact('rak'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_rak'         => ['required', 'string', 'max:100'],
            'nama_rak'         => ['required', 'string', 'max:100'],
            'deskripsi_lokasi' => ['nullable', 'string'],
        ], [
            'kode_rak.required' => 'Kode rak wajib diisi.',
            'kode_rak.max'      => 'Kode rak maksimal 100 karakter.',
            'nama_rak.required' => 'Nama rak wajib diisi.',
            'nama_rak.max'      => 'Nama rak maksimal 100 karakter.',
        ]);

        try {
            DB::transaction(function () use ($validated) {
                RakBuku::create([
                    'kode_rak'         => trim((string) $validated['kode_rak']),
                    'nama_rak'         => trim((string) $validated['nama_rak']),
                    'deskripsi_lokasi' => isset($validated['deskripsi_lokasi']) && trim((string) $validated['deskripsi_lokasi']) !== ''
                        ? trim((string) $validated['deskripsi_lokasi'])
                        : null,
                ]);
            });
        } catch (QueryException) {
            return redirect()->route('admin.racks.index')
                ->with('error', 'Data rak buku gagal ditambahkan.');
        }

        return redirect()->route('admin.racks.index')
            ->with('success', 'Data rak buku berhasil ditambahkan.');
    }

    public function update(Request $request, RakBuku $rack)
    {
        $validated = $request->validate([
            'kode_rak'         => ['required', 'string', 'max:100'],
            'nama_rak'         => ['required', 'string', 'max:100'],
            'deskripsi_lokasi' => ['nullable', 'string'],
        ], [
            'kode_rak.required' => 'Kode rak wajib diisi.',
            'kode_rak.max'      => 'Kode rak maksimal 100 karakter.',
            'nama_rak.required' => 'Nama rak wajib diisi.',
            'nama_rak.max'      => 'Nama rak maksimal 100 karakter.',
        ]);

        try {
            DB::transaction(function () use ($rack, $validated) {
                $rack->update([
                    'kode_rak'         => trim((string) $validated['kode_rak']),
                    'nama_rak'         => trim((string) $validated['nama_rak']),
                    'deskripsi_lokasi' => isset($validated['deskripsi_lokasi']) && trim((string) $validated['deskripsi_lokasi']) !== ''
                        ? trim((string) $validated['deskripsi_lokasi'])
                        : null,
                ]);
            });
        } catch (QueryException) {
            return redirect()->route('admin.racks.index')
                ->with('error', 'Data rak buku gagal diperbarui.');
        }

        return redirect()->route('admin.racks.index')
            ->with('success', 'Data rak buku berhasil diperbarui.');
    }

    public function destroy(RakBuku $rack)
    {
        if ($rack->eksemplarBuku()->exists()) {
            return redirect()->route('admin.racks.index')
                ->with('error', 'Rak tidak dapat dihapus karena masih digunakan oleh data eksemplar buku.')
                ->withErrors(['delete' => 'Rak tidak dapat dihapus karena masih digunakan oleh data eksemplar buku.']);
        }

        try {
            DB::transaction(function () use ($rack) {
                $rack->delete();
            });

            return redirect()->route('admin.racks.index')
                ->with('success', 'Data rak buku berhasil dihapus.');
        } catch (QueryException) {
            return redirect()->route('admin.racks.index')
                ->with('error', 'Rak tidak dapat dihapus karena masih digunakan oleh data eksemplar buku.')
                ->withErrors(['delete' => 'Rak tidak dapat dihapus karena masih digunakan oleh data eksemplar buku.']);
        }
    }
}