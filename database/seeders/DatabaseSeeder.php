<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Call other seeders
        $this->call([
            SettingSeeder::class,
            DataSeeder::class,
        ]);

        // Create default Admin User
        User::create([
            'username' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('123456'),
            'money' => 0,
            'level' => 9, // Admin level
            'active' => 'true',
            'ip' => '127.0.0.1',
        ]);
    }
}
