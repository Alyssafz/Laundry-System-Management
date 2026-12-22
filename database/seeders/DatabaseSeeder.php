<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin hanya dibuat lewat seeder, tidak bisa lewat halaman daftar
        User::forceCreate([
            'name' => 'Admin', 'email' => 'admin@fmlaundry.com',
            'password' => bcrypt('admin12345'), 'role' => 'admin',
        ]);
    }
}
