<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Buat akun admin (set role di trusted code sesuai PPT)
        $admin = User::firstOrCreate(
            ['email' => 'admin@artuscatus.com'],
            [
                'name' => 'Admin Artus Catus',
                'password' => Hash::make('admin1234'),
            ]
        );
        $admin->role = 'admin';
        $admin->save();

        // Buat akun user biasa (default role: 'user')
        User::firstOrCreate(
            ['email' => 'user@artuscatus.com'],
            [
                'name' => 'Customer Artus',
                'password' => Hash::make('user1234'),
            ]
        );

        $this->call([
            CategorySeeder::class,
        ]);
    }
}
