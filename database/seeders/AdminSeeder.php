<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Opsi 1: Mengambil ID role 'admin' secara dinamis dari tabel roles (Direkomendasikan)
        // Sesuaikan nama tabel ('roles') dan nama kolom ('nama' atau 'name') dengan struktur tabel role Anda
        $adminRole = DB::table('roles')->where('role', 'admin')->first(); 
        $roleId = $adminRole ? $adminRole->id : 1; // Default ke 1 jika tidak ditemukan

        User::updateOrCreate(
            ['email' => 'admin@example.com'], // Cek agar tidak duplikat jika seeder dijalankan ulang
            [
                'nama'              => 'Administrator',
                'email_verified_at' => now(),
                'password'          => Hash::make('password123'), // Ganti dengan password yang kuat
                'role_id'           => $roleId,
                'status'            => 'active',
                'last_login'        => now(),
            ]
        );
    }
}