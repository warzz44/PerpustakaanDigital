<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
    private const ALLOWED_ROLES = ['admin', 'petugas', 'anggota'];

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Role::query()->withCount('users');

        if ($request->filled('role') && in_array($request->role, self::ALLOWED_ROLES, true)) {
            $query->where('role', $request->role);
        }

        $roles = $query->orderBy('id')->get();

        return view('admin.roles.index', compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $allowedRoles = self::ALLOWED_ROLES;

        return view('admin.roles.create', compact('allowedRoles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'role' => [
                'required',
                'string',
                Rule::in(self::ALLOWED_ROLES),
                Rule::unique('roles', 'role'),
            ],
        ], [
            'role.required' => 'Nama role wajib dipilih.',
            'role.in'       => 'Role harus berupa admin, petugas, atau anggota.',
            'role.unique'   => 'Role tersebut sudah terdaftar.',
        ]);

        try {
            DB::transaction(function () use ($validated) {
                Role::create([
                    'role' => strtolower(trim((string) $validated['role'])),
                ]);
            });
        } catch (QueryException) {
            return redirect()->route('admin.roles.index')
                ->with('error', 'Data role gagal ditambahkan.');
        }

        return redirect()->route('admin.roles.index')
            ->with('success', 'Data role berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Role $role)
    {
        $role->load(['users' => fn ($q) => $q->orderBy('nama')]);

        return view('admin.roles.show', compact('role'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Role $role)
    {
        $allowedRoles = self::ALLOWED_ROLES;

        return view('admin.roles.edit', compact('role', 'allowedRoles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Role $role)
    {
        $validated = $request->validate([
            'role' => [
                'required',
                'string',
                Rule::in(self::ALLOWED_ROLES),
                Rule::unique('roles', 'role')->ignore($role->id),
            ],
        ], [
            'role.required' => 'Nama role wajib dipilih.',
            'role.in'       => 'Role harus berupa admin, petugas, atau anggota.',
            'role.unique'   => 'Role tersebut sudah terdaftar.',
        ]);

        try {
            DB::transaction(function () use ($role, $validated) {
                $role->update([
                    'role' => strtolower(trim((string) $validated['role'])),
                ]);
            });
        } catch (QueryException) {
            return redirect()->route('admin.roles.index')
                ->with('error', 'Data role gagal diperbarui.');
        }

        return redirect()->route('admin.roles.index')
            ->with('success', 'Data role berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Role $role)
    {
        if ($role->users()->exists()) {
            return redirect()->route('admin.roles.index')
                ->with('error', 'Role tidak dapat dihapus karena masih digunakan oleh akun pengguna.');
        }

        try {
            DB::transaction(function () use ($role) {
                $role->delete();
            });
        } catch (QueryException) {
            return redirect()->route('admin.roles.index')
                ->with('error', 'Role tidak dapat dihapus karena masih terkait dengan data pengguna.');
        }

        return redirect()->route('admin.roles.index')
            ->with('success', 'Data role berhasil dihapus.');
    }
}