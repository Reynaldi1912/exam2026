<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@school.com',
            'role' => 'admin',
            'password' => md5('admin'),
        ]);

        // Participant
        User::create([
            'name' => 'Siswa Teladan',
            'username' => 'siswa',
            'email' => 'siswa@school.com',
            'role' => 'participant',
            'password' => md5('siswa'),
        ]);
    }
}
