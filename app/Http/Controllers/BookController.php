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

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('isbn', 'like', "%{$search}%");
            });
        }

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
        $validated = $request->validate(
            $this->validationRules(),
            $this->validationMessages()
        );

        $coverPath = null;
        if ($request->hasFile('cover_image')) {
            $coverPath = $request->file('cover_image')->store('covers', 'public');
        }

        $totalStok = isset($validated['total_stok']) ? (int) $validated['total_stok'] : 0;
        $stokTersedia = isset($validated['stok_tersedia'])
            ? min((int) $validated['stok_tersedia'], $totalStok)
            : $totalStok;

        $isbn = filled($validated['isbn'] ?? null) ? trim((string) $validated['isbn']) : null;
        $publisherId = !empty($validated['publisher_id']) ? (int) $validated['publisher_id'] : null;

        DB::transaction(function () use ($validated, $coverPath, $totalStok, $stokTersedia, $isbn, $publisherId) {
            $book = Book::create([
                'publisher_id'   => $publisherId,
                'judul'          => trim((string) $validated['judul']),
                'isbn'           => $isbn,
                'tahun_terbit'   => (int) $validated['tahun_terbit'],
                'edisi'          => filled($validated['edisi'] ?? null) ? trim((string) $validated['edisi']) : null,
                'bahasa'         => filled($validated['bahasa'] ?? null) ? trim((string) $validated['bahasa']) : null,
                'jumlah_halaman' => (int) $validated['jumlah_halaman'],
                'sinopsis'       => $validated['sinopsis'] ?? null,
                'cover_image'    => $coverPath,
                'total_stok'     => $totalStok,
                'stok_tersedia'  => $stokTersedia,
            ]);

            $book->authors()->sync($validated['author_ids']);
            $book->categories()->sync($validated['category_ids']);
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
        $validated = $request->validate(
            $this->validationRules($book->id),
            $this->validationMessages()
        );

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

        $isbn = filled($validated['isbn'] ?? null) ? trim((string) $validated['isbn']) : null;
        $publisherId = !empty($validated['publisher_id']) ? (int) $validated['publisher_id'] : null;

        DB::transaction(function () use ($book, $validated, $coverPath, $totalStok, $stokTersedia, $isbn, $publisherId) {
            $book->update([
                'publisher_id'   => $publisherId,
                'judul'          => trim((string) $validated['judul']),
                'isbn'           => $isbn,
                'tahun_terbit'   => (int) $validated['tahun_terbit'],
                'edisi'          => filled($validated['edisi'] ?? null) ? trim((string) $validated['edisi']) : null,
                'bahasa'         => filled($validated['bahasa'] ?? null) ? trim((string) $validated['bahasa']) : null,
                'jumlah_halaman' => (int) $validated['jumlah_halaman'],
                'sinopsis'       => $validated['sinopsis'] ?? null,
                'cover_image'    => $coverPath,
                'total_stok'     => $totalStok,
                'stok_tersedia'  => $stokTersedia,
            ]);

            $book->authors()->sync($validated['author_ids']);
            $book->categories()->sync($validated['category_ids']);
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

    private function validationRules(?int $ignoreBookId = null): array
    {
        $isbnUnique = Rule::unique('books', 'isbn')->whereNull('deleted_at');
        if ($ignoreBookId !== null) {
            $isbnUnique = $isbnUnique->ignore($ignoreBookId);
        }

        return [
            'publisher_id'   => ['nullable', 'exists:publishers,id'],
            'author_ids'     => ['required', 'array', 'min:1'],
            'author_ids.*'   => ['integer', 'exists:authors,id'],
            'category_ids'   => ['required', 'array', 'min:1'],
            'category_ids.*' => ['integer', 'exists:categories,id'],
            'judul'          => ['required', 'string', 'max:255'],
            'isbn'           => ['nullable', 'string', 'max:13', $isbnUnique],
            'tahun_terbit'   => ['required', 'digits:4', 'integer', 'min:1901', 'max:' . date('Y')],
            'edisi'          => ['nullable', 'string', 'max:100'],
            'bahasa'         => ['nullable', 'string', 'max:50'],
            'jumlah_halaman' => ['required', 'integer', 'min:1'],
            'sinopsis'       => ['nullable', 'string'],
            'cover_image'    => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'total_stok'     => ['nullable', 'integer', 'min:0'],
            'stok_tersedia'  => ['nullable', 'integer', 'min:0'],
        ];
    }

    private function validationMessages(): array
    {
        $tahunSekarang = date('Y');

        return [
            'publisher_id.exists'     => 'Penerbit yang dipilih tidak valid.',

            'author_ids.required'     => 'Penulis wajib dipilih.',
            'author_ids.array'        => 'Format data penulis tidak valid.',
            'author_ids.min'          => 'Pilih minimal 1 penulis.',
            'author_ids.*.integer'    => 'ID penulis harus berupa angka.',
            'author_ids.*.exists'     => 'Salah satu penulis yang dipilih tidak valid.',

            'category_ids.required'   => 'Kategori wajib dipilih.',
            'category_ids.array'      => 'Format data kategori tidak valid.',
            'category_ids.min'        => 'Pilih minimal 1 kategori.',
            'category_ids.*.integer'  => 'ID kategori harus berupa angka.',
            'category_ids.*.exists'   => 'Salah satu kategori yang dipilih tidak valid.',

            'judul.required'          => 'Judul buku wajib diisi.',
            'judul.string'            => 'Judul buku harus berupa teks.',
            'judul.max'               => 'Judul buku maksimal 255 karakter.',

            'isbn.string'             => 'ISBN harus berupa teks.',
            'isbn.max'                => 'ISBN maksimal 13 karakter.',
            'isbn.unique'             => 'ISBN sudah digunakan pada buku lain.',

            'tahun_terbit.required'   => 'Tahun terbit wajib diisi.',
            'tahun_terbit.digits'     => 'Tahun terbit harus 4 digit angka.',
            'tahun_terbit.integer'    => 'Tahun terbit harus berupa angka.',
            'tahun_terbit.min'        => 'Tahun terbit minimal 1901.',
            'tahun_terbit.max'        => "Tahun terbit maksimal {$tahunSekarang}.",

            'edisi.string'            => 'Edisi harus berupa teks.',
            'edisi.max'               => 'Edisi maksimal 100 karakter.',

            'bahasa.string'           => 'Bahasa harus berupa teks.',
            'bahasa.max'              => 'Bahasa maksimal 50 karakter.',

            'jumlah_halaman.required' => 'Jumlah halaman wajib diisi.',
            'jumlah_halaman.integer'  => 'Jumlah halaman harus berupa angka.',
            'jumlah_halaman.min'      => 'Jumlah halaman minimal 1.',

            'sinopsis.string'         => 'Sinopsis harus berupa teks.',

            'cover_image.image'       => 'Cover buku harus berupa file gambar.',
            'cover_image.mimes'       => 'Format cover buku harus JPG, JPEG, PNG, atau WEBP.',
            'cover_image.max'         => 'Ukuran cover buku maksimal 2 MB.',

            'total_stok.integer'      => 'Total stok harus berupa angka.',
            'total_stok.min'          => 'Total stok tidak boleh kurang dari 0.',

            'stok_tersedia.integer'   => 'Stok tersedia harus berupa angka.',
            'stok_tersedia.min'       => 'Stok tersedia tidak boleh kurang dari 0.',
        ];
    }
}