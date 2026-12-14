<?php

namespace App\Http\Controllers;

use App\Models\Publisher;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PublisherController extends Controller
{
    public function index(Request $request)
    {
        $query = Publisher::query()->withCount('books');

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where('nama_penerbit', 'like', "%{$search}%");
        }

        $publishers = $query->orderBy('nama_penerbit')->orderByDesc('id')->get();

        return view('admin.publishers.index', compact('publishers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_penerbit' => ['required', 'string', 'max:150'],
        ], [
            'nama_penerbit.required' => 'Nama penerbit wajib diisi.',
            'nama_penerbit.string'   => 'Nama penerbit harus berupa teks.',
            'nama_penerbit.max'      => 'Nama penerbit maksimal 150 karakter.',
        ]);

        try {
            DB::transaction(function () use ($validated) {
                Publisher::create([
                    'nama_penerbit' => trim((string) $validated['nama_penerbit']),
                ]);
            });
        } catch (QueryException) {
            return redirect()->route('admin.publishers.index')
                ->with('error', 'Data penerbit gagal ditambahkan.');
        }

        return redirect()->route('admin.publishers.index')
            ->with('success', 'Data penerbit berhasil ditambahkan.');
    }

    public function update(Request $request, Publisher $publisher)
    {
        $validated = $request->validate([
            'nama_penerbit' => ['required', 'string', 'max:150'],
        ], [
            'nama_penerbit.required' => 'Nama penerbit wajib diisi.',
            'nama_penerbit.string'   => 'Nama penerbit harus berupa teks.',
            'nama_penerbit.max'      => 'Nama penerbit maksimal 150 karakter.',
        ]);

        try {
            DB::transaction(function () use ($publisher, $validated) {
                $publisher->update([
                    'nama_penerbit' => trim((string) $validated['nama_penerbit']),
                ]);
            });
        } catch (QueryException) {
            return redirect()->route('admin.publishers.index')
                ->with('error', 'Data penerbit gagal diperbarui.');
        }

        return redirect()->route('admin.publishers.index')
            ->with('success', 'Data penerbit berhasil diperbarui.');
    }

    public function destroy(Publisher $publisher)
    {
        if ($publisher->books()->exists()) {
            return redirect()->route('admin.publishers.index')
                ->with('error', 'Penerbit tidak dapat dihapus karena masih digunakan pada data buku.')
                ->withErrors(['delete' => 'Penerbit tidak dapat dihapus karena masih digunakan pada data buku.']);
        }

        try {
            DB::transaction(function () use ($publisher) {
                $publisher->delete();
            });

            return redirect()->route('admin.publishers.index')
                ->with('success', 'Data penerbit berhasil dihapus.');
        } catch (QueryException) {
            return redirect()->route('admin.publishers.index')
                ->with('error', 'Penerbit tidak dapat dihapus karena masih digunakan pada data buku.')
                ->withErrors(['delete' => 'Penerbit tidak dapat dihapus karena masih digunakan pada data buku.']);
        }
    }
}