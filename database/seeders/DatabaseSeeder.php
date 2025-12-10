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
        // User::factory(10)->create();

        User::create([
            'name' => 'Habib',
            'email' => 'habib@itats.com',
            'password' => bcrypt('12345678'),
            'role' => 'user',
        ]);

        User::create([
            'name' => 'admin',
            'email' => 'admin@itats.com',
            'password' => bcrypt('12345678'),
            'role' => 'admin',
        ]);
    }
}
