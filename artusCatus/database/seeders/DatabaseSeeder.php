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
        $admin = User::firstOrCreate(
            ['email' => 'admin@artuscatus.com'],
            [
                'name' => 'Admin Artus Catus',
                'phone' => '08113525488',
                'password' => Hash::make('admin1234'),
            ]
        );
        $admin->role = 'admin';
        $admin->save();

        User::firstOrCreate(
            ['email' => 'user@artuscatus.com'],
            [
                'name' => 'Customer Artus',
                'phone' => '081234567890',
                'password' => Hash::make('user1234'),
            ]
        );

        $this->call([
            CategorySeeder::class,
            ProductSeeder::class,
            VariantSeeder::class,
        ]);
    }
}