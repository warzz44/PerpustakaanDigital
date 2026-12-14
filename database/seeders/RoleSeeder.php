<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();
        $roles = ['admin', 'petugas', 'anggota'];

        foreach ($roles as $role) {
            DB::table('roles')->updateOrInsert(
                ['role' => $role],
                [
                    'role'       => $role,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }
}