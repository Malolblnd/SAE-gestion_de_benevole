<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Events;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'role' => 1
        ]);

        User::factory()->count(10)->create();

        Events::factory()->count(10)->create();
    }
}
