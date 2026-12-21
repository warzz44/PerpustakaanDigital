<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use App\Models\Publisher;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with(['publisher', 'authors', 'categories'])->withCount('eksemplarBuku');

        if ($request->filled('publisher_id')) {
            $query->where('publisher_id', $request->publisher_id);
        }

        if ($request->filled('author_id')) {
            $query->whereHas('authors', fn ($q) => $q->where('authors.id', $request->author_id));
        }

        if ($request->filled('category_id')) {
            $query->whereHas('categories', fn ($q) => $q->where('categories.id', $request->category_id));
        }

        $books = $query->latest('id')->get();
        $publishers = Publisher::orderBy('nama_penerbit')->get();
        $authors = Author::orderBy('nama_penulis')->get();
        $categories = Category::orderBy('nama_kategori')->get();

        return view('admin.books.index', compact('books', 'publishers', 'authors', 'categories'));
    }

    public function create()
    {
        $publishers = Publisher::orderBy('nama_penerbit')->get();
        $authors = Author::orderBy('nama_penulis')->get();
        $categories = Category::orderBy('nama_kategori')->get();

        return view('admin.books.create', compact('publishers', 'authors', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'publisher_id'   => ['required', 'exists:publishers,id'],
            'author_ids'     => ['nullable', 'array'],
            'author_ids.*'   => ['integer', 'exists:authors,id'],
            'category_ids'   => ['nullable', 'array'],
            'category_ids.*' => ['integer', 'exists:categories,id'],
            'judul'          => ['required', 'string', 'max:255'],
            'isbn'           => [
                'required',
                'string',
                'max:13',
                Rule::unique('books', 'isbn')->whereNull('deleted_at'),
            ],
            'tahun_terbit'   => ['required', 'digits:4', 'integer', 'min:1901', 'max:' . date('Y')],
            'edisi'          => ['nullable', 'string', 'max:100'],
            'bahasa'         => ['nullable', 'string', 'max:50'],
            'jumlah_halaman' => ['required', 'integer', 'min:1'],
            'sinopsis'       => ['nullable', 'string'],
            'cover_image'    => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'total_stok'     => ['nullable', 'integer', 'min:0'],
            'stok_tersedia'  => ['nullable', 'integer', 'min:0'],
        ]);

        $coverPath = null;
        if ($request->hasFile('cover_image')) {
            $coverPath = $request->file('cover_image')->store('covers', 'public');
        }

        $totalStok = isset($validated['total_stok']) ? (int) $validated['total_stok'] : 0;
        $stokTersedia = isset($validated['stok_tersedia'])
            ? min((int) $validated['stok_tersedia'], $totalStok)
            : $totalStok;

        DB::transaction(function () use ($validated, $coverPath, $totalStok, $stokTersedia) {
            $book = Book::create([
                'publisher_id'   => (int) $validated['publisher_id'],
                'judul'          => trim($validated['judul']),
                'isbn'           => trim($validated['isbn']),
                'tahun_terbit'   => (int) $validated['tahun_terbit'],
                'edisi'          => $validated['edisi'] ?? null,
                'bahasa'         => $validated['bahasa'] ?? null,
                'jumlah_halaman' => (int) $validated['jumlah_halaman'],
                'sinopsis'       => $validated['sinopsis'] ?? null,
                'cover_image'    => $coverPath,
                'total_stok'     => $totalStok,
                'stok_tersedia'  => $stokTersedia,
            ]);

            $book->authors()->sync($validated['author_ids'] ?? []);
            $book->categories()->sync($validated['category_ids'] ?? []);
        });

        return redirect()->route('admin.books.index')
            ->with('success', 'Data buku berhasil ditambahkan.');
    }

    public function edit(Book $book)
    {
        $book->load(['publisher', 'authors', 'categories']);
        $publishers = Publisher::orderBy('nama_penerbit')->get();
        $authors = Author::orderBy('nama_penulis')->get();
        $categories = Category::orderBy('nama_kategori')->get();

        return view('admin.books.edit', compact('book', 'publishers', 'authors', 'categories'));
    }

    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'publisher_id'   => ['required', 'exists:publishers,id'],
            'author_ids'     => ['nullable', 'array'],
            'author_ids.*'   => ['integer', 'exists:authors,id'],
            'category_ids'   => ['nullable', 'array'],
            'category_ids.*' => ['integer', 'exists:categories,id'],
            'judul'          => ['required', 'string', 'max:255'],
            'isbn'           => [
                'required',
                'string',
                'max:13',
                Rule::unique('books', 'isbn')->ignore($book->id)->whereNull('deleted_at'),
            ],
            'tahun_terbit'   => ['required', 'digits:4', 'integer', 'min:1901', 'max:' . date('Y')],
            'edisi'          => ['nullable', 'string', 'max:100'],
            'bahasa'         => ['nullable', 'string', 'max:50'],
            'jumlah_halaman' => ['required', 'integer', 'min:1'],
            'sinopsis'       => ['nullable', 'string'],
            'cover_image'    => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'total_stok'     => ['nullable', 'integer', 'min:0'],
            'stok_tersedia'  => ['nullable', 'integer', 'min:0'],
        ]);

        $coverPath = $book->cover_image;
        if ($request->hasFile('cover_image')) {
            if ($book->cover_image && Storage::disk('public')->exists($book->cover_image)) {
                Storage::disk('public')->delete($book->cover_image);
            }
            $coverPath = $request->file('cover_image')->store('covers', 'public');
        }

        $totalStok = array_key_exists('total_stok', $validated) && $validated['total_stok'] !== null
            ? (int) $validated['total_stok']
            : (int) ($book->total_stok ?? 0);

        $stokTersedia = array_key_exists('stok_tersedia', $validated) && $validated['stok_tersedia'] !== null
            ? min((int) $validated['stok_tersedia'], $totalStok)
            : min((int) ($book->stok_tersedia ?? $totalStok), $totalStok);

        DB::transaction(function () use ($book, $validated, $coverPath, $totalStok, $stokTersedia) {
            $book->update([
                'publisher_id'   => (int) $validated['publisher_id'],
                'judul'          => trim($validated['judul']),
                'isbn'           => trim($validated['isbn']),
                'tahun_terbit'   => (int) $validated['tahun_terbit'],
                'edisi'          => $validated['edisi'] ?? null,
                'bahasa'         => $validated['bahasa'] ?? null,
                'jumlah_halaman' => (int) $validated['jumlah_halaman'],
                'sinopsis'       => $validated['sinopsis'] ?? null,
                'cover_image'    => $coverPath,
                'total_stok'     => $totalStok,
                'stok_tersedia'  => $stokTersedia,
            ]);

            $book->authors()->sync($validated['author_ids'] ?? []);
            $book->categories()->sync($validated['category_ids'] ?? []);
        });

        return redirect()->route('admin.books.index')
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroy(Book $book)
    {
        if ($book->eksemplarBuku()->exists()) {
            return redirect()->route('admin.books.index')
                ->with('error', 'Buku tidak dapat dihapus karena masih memiliki data eksemplar.');
        }

        try {
            DB::transaction(function () use ($book) {
                $book->delete();
            });
        } catch (QueryException) {
            return redirect()->route('admin.books.index')
                ->with('error', 'Data buku gagal dihapus karena masih terkait dengan data lain.');
        }

        return redirect()->route('admin.books.index')
            ->with('success', 'Data buku berhasil dihapus.');
    }
}