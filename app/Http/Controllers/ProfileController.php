<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user()->load(['role', 'member']);

        return view('admin.profile.index', compact('user'));
    }

    public function update(Request $request)
    {
        $user = $request->user()->load('member');

        $validated = $request->validate([
            'nama'          => ['required', 'string', 'max:100'],
            'email'         => ['required', 'email', 'max:155', Rule::unique('users', 'email')->ignore($user->id)],
            'password'      => ['nullable', 'string', 'min:6', 'max:255', 'confirmed'],
            'jenis_kelamin' => ['nullable', 'in:L,P'],
            'no_telp'       => ['nullable', 'string', 'max:13'],
            'alamat'        => ['nullable', 'string'],
        ]);

        $userData = [
            'nama'  => $validated['nama'],
            'email' => $validated['email'],
        ];

        if (! empty($validated['password'])) {
            $userData['password'] = Hash::make($validated['password']);
        }

        $user->update($userData);

        if ($user->member) {
            $user->member->update([
                'jenis_kelamin' => $validated['jenis_kelamin'] ?? $user->member->jenis_kelamin,
                'no_telp'       => $validated['no_telp'] ?? null,
                'alamat'        => $validated['alamat'] ?? null,
            ]);
        }

        return redirect()->route('admin.profile.index')->with('success', 'Profil berhasil diperbarui.');
    }
}