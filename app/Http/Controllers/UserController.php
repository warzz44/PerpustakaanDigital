<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $authRole = strtolower((string) ($request->user()?->role?->role ?? ''));

        $query = User::with(['role', 'member']);

        if ($authRole !== 'admin') {
            $query->whereHas('role', function ($q) {
                $q->where('role', '!=', 'petugas');
            });
        }

        if ($request->filled('role')) {
            $roleFilter = $request->role;
            $query->whereHas('role', function ($q) use ($roleFilter) {
                $q->where('role', $roleFilter);
            });
        }

        if ($request->filled('status') && in_array($request->status, ['active', 'inactive'], true)) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhereHas('member', function ($m) use ($search) {
                        $m->where('no_kartu_member', 'like', "%{$search}%");
                    });
            });
        }

        $users = $query->orderByDesc('id')->get();

        $roles = Role::when($authRole !== 'admin', fn ($q) => $q->where('role', '!=', 'petugas'))
            ->orderBy('id')
            ->get();

        return view('admin.users.index', compact('users', 'roles'));
    }
}