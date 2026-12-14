<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Member::with(['user.role']);

        if ($request->filled('jenis_kelamin') && in_array($request->jenis_kelamin, ['L', 'P'], true)) {
            $query->where('jenis_kelamin', $request->jenis_kelamin);
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('no_kartu_member', 'like', "%{$search}%")
                    ->orWhere('no_telp', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($u) use ($search) {
                        $u->where('nama', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        // Tambahkan di dalam index(Request $request) sebelum $members = $query->orderByDesc('id')->get();
        if ($request->filled('status') && in_array($request->status, ['active', 'inactive'], true)) {
            $statusFilter = $request->status;
            $query->whereHas('user', function ($u) use ($statusFilter) {
                $u->where('status', $statusFilter);
            });
        }

        $members = $query->orderByDesc('id')->get();

        $availableUsers = User::whereDoesntHave('member')
            ->orderBy('nama')
            ->get();

        $nextNoKartu = $this->generateNextNoKartuMember();

        return view('admin.members.index', compact('members', 'availableUsers', 'nextNoKartu'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $availableUsers = User::whereDoesntHave('member')
            ->orderBy('nama')
            ->get();

        $nextNoKartu = $this->generateNextNoKartuMember();

        return view('admin.members.create', compact('availableUsers', 'nextNoKartu'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'mode_akun'         => ['nullable', Rule::in(['existing', 'new'])],
            'user_id'           => [
                'nullable',
                'integer',
                'exists:users,id',
                Rule::unique('members', 'user_id')->whereNull('deleted_at'),
            ],
            'nama'              => ['nullable', 'string', 'max:100'],
            'email'             => ['nullable', 'string', 'lowercase', 'email', 'max:155', 'unique:users,email'],
            'password'          => ['nullable', 'string', 'min:6'],
            'no_kartu_member'   => [
                'nullable',
                'string',
                'max:10',
                Rule::unique('members', 'no_kartu_member')->whereNull('deleted_at'),
            ],
            'limit_pinjam_buku' => ['required', 'integer', 'min:1'],
            'jenis_kelamin'     => ['required', Rule::in(['L', 'P'])],
            'alamat'            => ['nullable', 'string'],
            'no_telp'           => ['nullable', 'string', 'max:13'],
        ]);

        $modeAkun = $validated['mode_akun'] ?? (! empty($validated['user_id']) ? 'existing' : 'new');

        if ($modeAkun === 'existing' && empty($validated['user_id'])) {
            return back()
                ->withInput()
                ->withErrors(['user_id' => 'Pilih akun pengguna yang ingin dijadikan member.']);
        }

        if ($modeAkun === 'new') {
            $request->validate([
                'nama'     => ['required', 'string', 'max:100'],
                'email'    => ['required', 'string', 'lowercase', 'email', 'max:155', 'unique:users,email'],
                'password' => ['required', 'string', 'min:6'],
            ]);
        }

        try {
            DB::transaction(function () use ($validated, $modeAkun) {
                if ($modeAkun === 'existing') {
                    $user = User::findOrFail((int) $validated['user_id']);
                } else {
                    $roleAnggotaId = Role::where('role', 'anggota')->value('id');

                    $user = User::create([
                        'nama'       => trim((string) $validated['nama']),
                        'email'      => trim((string) $validated['email']),
                        'password'   => Hash::make((string) $validated['password']),
                        'role_id'    => (int) $roleAnggotaId,
                        'status'     => 'active',
                        'last_login' => now(),
                    ]);
                }

                $noKartu = ! empty($validated['no_kartu_member'])
                    ? trim((string) $validated['no_kartu_member'])
                    : $this->generateNextNoKartuMember();

                Member::create([
                    'user_id'           => (int) $user->id,
                    'no_kartu_member'   => $noKartu,
                    'limit_pinjam_buku' => (int) $validated['limit_pinjam_buku'],
                    'jenis_kelamin'     => $validated['jenis_kelamin'],
                    'alamat'            => $validated['alamat'] ?? null,
                    'no_telp'           => $validated['no_telp'] ?? null,
                ]);
            });
        } catch (QueryException) {
            return redirect()
                ->route('admin.members.index')
                ->with('error', 'Data member gagal disimpan.');
        }

        return redirect()
            ->route('admin.members.index')
            ->with('success', 'Data member berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Member $member)
    {
        $member->load(['user.role', 'user.peminjamanSebagaiAnggota']);

        return view('admin.members.show', compact('member'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Member $member)
    {
        $member->load('user');

        return view('admin.members.edit', compact('member'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'nama'              => ['required', 'string', 'max:100'],
            'email'             => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:155',
                Rule::unique('users', 'email')->ignore($member->user_id),
            ],
            'status'            => ['nullable', Rule::in(['active', 'inactive'])],
            'no_kartu_member'   => [
                'required',
                'string',
                'max:10',
                Rule::unique('members', 'no_kartu_member')
                    ->ignore($member->id)
                    ->whereNull('deleted_at'),
            ],
            'limit_pinjam_buku' => ['required', 'integer', 'min:1'],
            'jenis_kelamin'     => ['required', Rule::in(['L', 'P'])],
            'alamat'            => ['nullable', 'string'],
            'no_telp'           => ['nullable', 'string', 'max:13'],
        ]);

        try {
            DB::transaction(function () use ($member, $validated) {
                $user = $member->user;
                if ($user) {
                    $userData = [
                        'nama'  => trim((string) $validated['nama']),
                        'email' => trim((string) $validated['email']),
                    ];

                    if (! empty($validated['status'])) {
                        $userData['status'] = $validated['status'];
                    }

                    $user->update($userData);
                }

                $member->update([
                    'no_kartu_member'   => trim((string) $validated['no_kartu_member']),
                    'limit_pinjam_buku' => (int) $validated['limit_pinjam_buku'],
                    'jenis_kelamin'     => $validated['jenis_kelamin'],
                    'alamat'            => $validated['alamat'] ?? null,
                    'no_telp'           => $validated['no_telp'] ?? null,
                ]);
            });
        } catch (QueryException) {
            return redirect()
                ->route('admin.members.index')
                ->with('error', 'Data member gagal diperbarui.');
        }

        return redirect()
            ->route('admin.members.index')
            ->with('success', 'Data member berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Member $member)
    {
        $hasActiveLoan = $member->user?->peminjamanSebagaiAnggota()
            ->where('status', 'aktif')
            ->exists() ?? false;

        if ($hasActiveLoan) {
            return redirect()
                ->route('admin.members.index')
                ->with('error', 'Member tidak dapat dihapus karena masih memiliki peminjaman aktif.');
        }

        try {
            DB::transaction(function () use ($member) {
                $member->delete();
            });
        } catch (QueryException) {
            return redirect()
                ->route('admin.members.index')
                ->with('error', 'Data member gagal dihapus karena masih terkait dengan data lain.');
        }

        return redirect()
            ->route('admin.members.index')
            ->with('success', 'Data member berhasil dihapus.');
    }

    private function generateNextNoKartuMember(): string
    {
        $lastId = (int) Member::withTrashed()->max('id');
        $nextNumber = $lastId + 1;

        do {
            $kode = 'MBR' . str_pad((string) $nextNumber, 7, '0', STR_PAD_LEFT);
            $exists = Member::withTrashed()->where('no_kartu_member', $kode)->exists();
            $nextNumber++;
        } while ($exists);

        return substr($kode, 0, 10);
    }

    // Tambahkan method approve di MemberController.php
    public function approve(Request $request, Member $member)
    {
        $validated = $request->validate([
            'limit_pinjam_buku' => ['nullable', 'integer', 'min:1'],
        ]);

        try {
            DB::transaction(function () use ($request, $member, $validated) {
                $member->load('user');

                if ($member->user) {
                    $member->user->update([
                        'status' => 'active',
                    ]);
                }

                if ($request->filled('limit_pinjam_buku')) {
                    $member->update([
                        'limit_pinjam_buku' => (int) $validated['limit_pinjam_buku'],
                    ]);
                }
            });
        } catch (QueryException) {
            return redirect()
                ->route('admin.members.index')
                ->with('error', 'Gagal menyetujui pendaftaran member.');
        }

        return redirect()
            ->route('admin.members.index')
            ->with('success', 'Pendaftaran member berhasil disetujui. Akun anggota kini aktif.');
    }
}
