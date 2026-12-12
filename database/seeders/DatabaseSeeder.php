<?php

// namespace Database\Seeders;

// use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
// use Illuminate\Database\Seeder;

// class DatabaseSeeder extends Seeder
// {
//     use WithoutModelEvents;

//     /**
//      * Seed the application's database.
//      */
//     public function run(): void
//     {
//         // User::factory(10)->create();

//         User::factory()->create([
//             'name' => 'Test User',
//             'email' => 'test@example.com',
//         ]);
//     }
// }

// ini yang diubah
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Kepala Komisi (Admin)
        User::updateOrCreate(
            ['email' => 'admin@komisi.go.id'],
            [
                'name'     => 'Kepala Komisi: Altari Restiani',
                'password' => Hash::make('password'),
                'role'     => 'admin',
                'jabatan'  => 'Ketua Komisi Pengawasan',
                'no_hp'    => '087773227978',
            ]
        );

        // 2. Akun Staff Komisi (User)
        User::updateOrCreate(
            ['email' => 'staff@komisi.go.id'],
            [
                'name'     => 'Staff Komisi',
                'password' => Hash::make('staff komisi'),
                'role'     => 'user',
                'jabatan'  => 'Staff Pengawas Lapangan',
                'no_hp'    => '089876543210',
            ]
        );
    }
}