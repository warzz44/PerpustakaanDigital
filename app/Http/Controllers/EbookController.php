<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Ebook;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class EbookController extends Controller
{
    public function index(Request $request)
    {
        $query = Ebook::with(['buku', 'book']);

        if ($request->filled('format_file') && in_array($request->format_file, ['pdf', 'epub', 'mobi'], true)) {
            $query->where('format_file', $request->format_file);
        }

        if ($request->filled('buku_id')) {
            $query->where('buku_id', (int) $request->buku_id);
        }

        $ebooks = $query->orderByDesc('id')->get();
        $books = Book::orderBy('judul')->get();

        return view('admin.ebooks.index', compact('ebooks', 'books'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'buku_id'     => ['nullable', 'integer', 'exists:books,id'],
            'file_ebooks' => ['required', 'file', 'mimes:pdf,epub,mobi', 'max:51200'],
        ], [
            'buku_id.exists'       => 'Buku yang dipilih tidak ditemukan.',
            'file_ebooks.required' => 'File e-book wajib diunggah.',
            'file_ebooks.file'     => 'Input file e-book tidak valid.',
            'file_ebooks.mimes'    => 'Format file e-book harus berupa PDF, EPUB, atau MOBI.',
            'file_ebooks.max'      => 'Ukuran file e-book maksimal 50 MB.',
        ]);

        /** @var UploadedFile $file */
        $file = $request->file('file_ebooks');
        $meta = $this->extractFileMeta($file);
        $path = $file->store('ebooks', 'public');

        try {
            DB::transaction(function () use ($validated, $path, $meta) {
                $ebook = new Ebook();
                $ebook->buku_id = ! empty($validated['buku_id']) ? (int) $validated['buku_id'] : null;
                $ebook->file_ebooks = $path;
                $ebook->format_file = $meta['format_file'];
                $ebook->ukuran_file = $meta['ukuran_file'];
                $ebook->save();
            });
        } catch (QueryException) {
            if ($path && Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }

            return redirect()->route('admin.ebooks.index')
                ->with('error', 'Data e-book gagal disimpan.');
        }

        return redirect()->route('admin.ebooks.index')
            ->with('success', 'Data e-book berhasil ditambahkan.');
    }

    public function update(Request $request, Ebook $ebook)
    {
        $validated = $request->validate([
            'buku_id'     => ['nullable', 'integer', 'exists:books,id'],
            'file_ebooks' => ['nullable', 'file', 'mimes:pdf,epub,mobi', 'max:51200'],
        ], [
            'buku_id.exists'    => 'Buku yang dipilih tidak ditemukan.',
            'file_ebooks.file'  => 'Input file e-book tidak valid.',
            'file_ebooks.mimes' => 'Format file e-book harus berupa PDF, EPUB, atau MOBI.',
            'file_ebooks.max'   => 'Ukuran file e-book maksimal 50 MB.',
        ]);

        $newPath = null;
        $oldPath = $ebook->file_ebooks;
        $meta = null;

        if ($request->hasFile('file_ebooks')) {
            /** @var UploadedFile $file */
            $file = $request->file('file_ebooks');
            $meta = $this->extractFileMeta($file);
            $newPath = $file->store('ebooks', 'public');
        }

        try {
            DB::transaction(function () use ($ebook, $validated, $newPath, $meta) {
                $ebook->buku_id = ! empty($validated['buku_id']) ? (int) $validated['buku_id'] : null;

                if ($newPath && $meta) {
                    $ebook->file_ebooks = $newPath;
                    $ebook->format_file = $meta['format_file'];
                    $ebook->ukuran_file = $meta['ukuran_file'];
                }

                $ebook->save();
            });
        } catch (QueryException) {
            if ($newPath && Storage::disk('public')->exists($newPath)) {
                Storage::disk('public')->delete($newPath);
            }

            return redirect()->route('admin.ebooks.index')
                ->with('error', 'Data e-book gagal diperbarui.');
        }

        if ($newPath && $oldPath && $oldPath !== $newPath && Storage::disk('public')->exists($oldPath)) {
            Storage::disk('public')->delete($oldPath);
        }

        return redirect()->route('admin.ebooks.index')
            ->with('success', 'Data e-book berhasil diperbarui.');
    }

    public function destroy(Ebook $ebook)
    {
        $oldPath = $ebook->file_ebooks;

        try {
            DB::transaction(function () use ($ebook) {
                $ebook->delete();
            });
        } catch (QueryException) {
            return redirect()->route('admin.ebooks.index')
                ->with('error', 'Data e-book gagal dihapus.');
        }

        if ($oldPath && Storage::disk('public')->exists($oldPath)) {
            Storage::disk('public')->delete($oldPath);
        }

        return redirect()->route('admin.ebooks.index')
            ->with('success', 'Data e-book berhasil dihapus.');
    }

    private function extractFileMeta(UploadedFile $file): array
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $sizeMb = round($file->getSize() / (1024 * 1024), 2);

        return [
            'format_file' => in_array($extension, ['pdf', 'epub', 'mobi'], true) ? $extension : 'pdf',
            'ukuran_file' => max(0.01, $sizeMb),
        ];
    }
}