<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Pengguna;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    Pengguna::firstOrCreate(
        ['email' => env('ADMIN_EMAIL', 'admin@lp3i.com')],
        [
            'nama_pengguna' => 'Admin SIMORMA',
            'password_hash' => Hash::make(env('ADMIN_PASSWORD', 'adminsimorma')),
            'peran' => 'admin',
            'status_aktif' => true,
        ]
    );
}
}
