<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PetugasController extends Controller
{
    private function getPetugasRoleId(): ?int
    {
        $id = Role::where('role', 'petugas')->value('id');

        return $id ? (int) $id : null;
    }

    public function index(Request $request)
    {
        $rolePetugasId = $this->getPetugasRoleId();

        $query = User::with('role')
            ->when(
                $rolePetugasId,
                fn ($q) => $q->where('role_id', $rolePetugasId),
                fn ($q) => $q->whereRaw('1 = 0')
            );

        if ($request->filled('status') && in_array($request->status, ['active', 'inactive'], true)) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $petugas = $query->orderByDesc('id')->get();

        return view('admin.petugas.index', compact('petugas', 'rolePetugasId'));
    }

    public function store(Request $request)
    {
        $rolePetugasId = $this->getPetugasRoleId();

        if (! $rolePetugasId) {
            return redirect()->route('admin.petugas.index')
                ->with('error', 'Role petugas belum ditemukan di tabel roles.');
        }

        $validated = $request->validate([
            'nama'     => ['required', 'string', 'max:100'],
            'email'    => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:155',
                Rule::unique('users', 'email')->whereNull('deleted_at'),
            ],
            'password' => ['required', 'string', 'min:6', 'max:255'],
            'status'   => ['required', Rule::in(['active', 'inactive'])],
        ]);

        try {
            DB::transaction(function () use ($validated, $rolePetugasId) {
                User::create([
                    'nama'              => trim((string) $validated['nama']),
                    'email'             => trim((string) $validated['email']),
                    'email_verified_at' => now(),
                    'password'          => Hash::make((string) $validated['password']),
                    'role_id'           => $rolePetugasId,
                    'status'            => $validated['status'],
                    'last_login'        => now(),
                ]);
            });
        } catch (QueryException) {
            return redirect()->route('admin.petugas.index')
                ->with('error', 'Data petugas gagal disimpan.');
        }

        return redirect()->route('admin.petugas.index')
            ->with('success', 'Akun petugas berhasil ditambahkan.');
    }

    public function update(Request $request, User $petugas)
    {
        $rolePetugasId = $this->getPetugasRoleId();

        if (! $rolePetugasId || (int) $petugas->role_id !== $rolePetugasId) {
            abort(404);
        }

        $validated = $request->validate([
            'nama'     => ['required', 'string', 'max:100'],
            'email'    => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:155',
                Rule::unique('users', 'email')->ignore($petugas->id)->whereNull('deleted_at'),
            ],
            'password' => ['nullable', 'string', 'min:6', 'max:255'],
            'status'   => ['required', Rule::in(['active', 'inactive'])],
        ]);

        try {
            DB::transaction(function () use ($request, $petugas, $validated) {
                $payload = [
                    'nama'   => trim((string) $validated['nama']),
                    'email'  => trim((string) $validated['email']),
                    'status' => $validated['status'],
                ];

                if ($request->filled('password')) {
                    $payload['password'] = Hash::make((string) $validated['password']);
                }

                $petugas->update($payload);
            });
        } catch (QueryException) {
            return redirect()->route('admin.petugas.index')
                ->with('error', 'Data petugas gagal diperbarui.');
        }

        return redirect()->route('admin.petugas.index')
            ->with('success', 'Data petugas berhasil diperbarui.');
    }

    public function destroy(User $petugas)
    {
        $rolePetugasId = $this->getPetugasRoleId();

        if (! $rolePetugasId || (int) $petugas->role_id !== $rolePetugasId) {
            abort(404);
        }

        $hasTransactions = $petugas->peminjamanSebagaiPetugas()->exists()
            || $petugas->pengembalianSebagaiPetugas()->exists();

        if ($hasTransactions) {
            return redirect()->route('admin.petugas.index')
                ->with('error', 'Data petugas tidak dapat dihapus karena masih terkait dengan transaksi peminjaman atau pengembalian.');
        }

        try {
            DB::transaction(function () use ($petugas) {
                $petugas->delete();
            });
        } catch (QueryException) {
            return redirect()->route('admin.petugas.index')
                ->with('error', 'Data petugas tidak dapat dihapus karena masih terkait dengan transaksi.');
        }

        return redirect()->route('admin.petugas.index')
            ->with('success', 'Data petugas berhasil dihapus.');
    }
}