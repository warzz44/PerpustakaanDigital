<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuthorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Author::query()->withCount('books');

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where('nama_penulis', 'like', "%{$search}%");
        }

        $authors = $query->latest('id')->get();

        return view('admin.authors.index', compact('authors'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.authors.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_penulis' => ['required', 'string', 'max:150'],
        ], [
            'nama_penulis.required' => 'Nama penulis wajib diisi.',
            'nama_penulis.string'   => 'Nama penulis harus berupa teks.',
            'nama_penulis.max'      => 'Nama penulis maksimal 150 karakter.',
        ]);

        DB::transaction(function () use ($validated) {
            Author::create([
                'nama_penulis' => trim($validated['nama_penulis']),
            ]);
        });

        return redirect()
            ->route('admin.authors.index')
            ->with('success', 'Data penulis berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Author $author)
    {
        $author->load('books');

        return view('admin.authors.show', compact('author'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Author $author)
    {
        return view('admin.authors.edit', compact('author'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Author $author)
    {
        $validated = $request->validate([
            'nama_penulis' => ['required', 'string', 'max:150'],
        ], [
            'nama_penulis.required' => 'Nama penulis wajib diisi.',
            'nama_penulis.string'   => 'Nama penulis harus berupa teks.',
            'nama_penulis.max'      => 'Nama penulis maksimal 150 karakter.',
        ]);

        DB::transaction(function () use ($author, $validated) {
            $author->update([
                'nama_penulis' => trim($validated['nama_penulis']),
            ]);
        });

        return redirect()
            ->route('admin.authors.index')
            ->with('success', 'Data penulis berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Author $author)
    {
        if ($author->books()->exists()) {
            return redirect()
                ->route('admin.authors.index')
                ->with('error', 'Penulis tidak dapat dihapus karena masih terhubung dengan data buku.');
        }

        try {
            DB::transaction(function () use ($author) {
                $author->delete();
            });
        } catch (QueryException) {
            return redirect()
                ->route('admin.authors.index')
                ->with('error', 'Data penulis gagal dihapus karena masih terkait dengan data lain.');
        }

        return redirect()
            ->route('admin.authors.index')
            ->with('success', 'Data penulis berhasil dihapus.');
    }
}