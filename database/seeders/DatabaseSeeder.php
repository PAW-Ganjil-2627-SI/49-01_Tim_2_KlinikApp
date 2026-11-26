<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

<<<<<<< HEAD
<<<<<<< HEAD
    public function run(): void
    {
        User::factory(10)->create();
=======
=======
>>>>>>> origin/irsyad
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
<<<<<<< HEAD
>>>>>>> origin/andhika
=======
>>>>>>> origin/irsyad

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
<<<<<<< HEAD
<<<<<<< HEAD
            'password' => 'bojong123'
=======
>>>>>>> origin/andhika
=======
>>>>>>> origin/irsyad
        ]);
    }
}
