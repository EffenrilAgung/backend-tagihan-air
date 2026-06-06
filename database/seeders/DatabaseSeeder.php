<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'nama' => 'Administrator',
            'email' => 'admin@waterbill.com',
            'password' => Hash::make('password'),
            'peran' => 'admin',
        ]);

        User::factory()->create([
            'nama' => 'Petugas Lapangan',
            'email' => 'petugas@waterbill.com',
            'password' => Hash::make('password'),
            'peran' => 'petugas',
        ]);
    }
}
