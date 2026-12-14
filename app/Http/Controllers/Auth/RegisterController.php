<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated =$request->validate([
            'nama'          => ['required', 'string', 'max:100'],
            'email'         => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:155',
                Rule::unique('users', 'email')->whereNull('deleted_at'),
            ],
            'password'      => ['required', 'string', 'min:6', 'max:255', 'confirmed'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'no_telp'       => ['nullable', 'string', 'max:13'],
            'alamat'        => ['nullable', 'string'],
        ]);

        $roleAnggotaId = Role::where('role', 'anggota')->value('id');

        if (! $roleAnggotaId) {
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(['email' => 'Role anggota belum tersedia di sistem. Hubungi administrator.']);
        }

        try {
            DB::transaction(function () use ($validated, $roleAnggotaId) {$user = User::create([
                    'nama'       => trim((string) $validated['nama']),
                    'email'      => trim((string) $validated['email']),
                    'password'   => Hash::make((string) $validated['password']),
                    'role_id'    => (int) $roleAnggotaId,
                    'status'     => 'inactive', // Menunggu persetujuan admin / petugas
                    'last_login' => now(),
                ]);

                Member::create([
                    'user_id'           => (int) $user->id,
                    'no_kartu_member'   => $this->generateNextNoKartuMember(),
                    'limit_pinjam_buku' => 3,
                    'jenis_kelamin'     => $validated['jenis_kelamin'],
                    'no_telp'           => $validated['no_telp'] ?? null,
                    'alamat'            => $validated['alamat'] ?? null,
                ]);
            });
        } catch (QueryException) {
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(['email' => 'Pendaftaran gagal diproses. Silakan coba lagi.']);
        }

        return redirect()
            ->route('login')
            ->with('status', 'Pendaftaran berhasil! Akun Anda berstatus menunggu persetujuan admin atau petugas sebelum dapat digunakan untuk login.');
    }

    private function generateNextNoKartuMember(): string
    {
        $lastId = (int) Member::withTrashed()->max('id');
        $nextNumber =$lastId + 1;

        do {
            $kode = 'MBR' . str_pad((string) $nextNumber, 7, '0', STR_PAD_LEFT);$exists = Member::withTrashed()->where('no_kartu_member', $kode)->exists();$nextNumber++;
        } while ($exists);

        return substr($kode, 0, 10);
    }
}