<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $petugasRole = Role::where('name', 'petugas')->first();
        $anggotaRole = Role::where('name', 'anggota')->first();

        User::firstOrCreate(
            ['email' => 'petugas@librabook.test'],
            [
                'name' => 'Petugas Perpustakaan',
                'password' => Hash::make('password123'),
                'role_id' => $petugasRole->id,
            ]
        );

        User::firstOrCreate(
            ['email' => 'anggota@librabook.test'],
            [
                'name' => 'Anggota Perpustakaan',
                'password' => Hash::make('password123'),
                'role_id' => $anggotaRole->id,
            ]
        );
    }
}
