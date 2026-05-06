<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Создание администратора
        User::factory()->create([
            'name' => 'Admin User',
            'username' => 'Admin User',
            'email' => 'admin@example.com',
            'role' => 'admin',
            'password' => \bcrypt('password'),
        ]);

        // Создание обычного пользователя
        User::factory()->create([
            'name' => 'Regular User',
            'username' => 'Regular User',
            'email' => 'user@example.com',
            'role' => 'employee',
            'password' => \bcrypt('password'),
        ]);
    }
}
