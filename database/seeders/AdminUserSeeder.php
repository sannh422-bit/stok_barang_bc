<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan hanya ada satu akun Admin.
        $admin = User::where('role', 'admin')->first();

        if ($admin) {
            $this->command->warn('Akun Admin sudah tersedia. Tidak membuat Admin baru.');
            return;
        }

        // Buat akun Admin utama.
        User::create([
            'name' => 'Administrator Business Center',
            'email' => 'adminbusinesscenter@gmail.com',
            'password' => Hash::make('smkn5kabtangerang'),
            'role' => 'admin',
        ]);

        $this->command->info('Akun Admin Business Center berhasil dibuat.');
    }
}
