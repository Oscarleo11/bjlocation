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
        // Seed locations first (countries, cities, districts)
        $this->call(LocationSeeder::class);

        // Create test users
        User::factory()->create([
            'name' => 'Propriétaire Test',
            'email' => 'owner@test.com',
            'role' => 'owner',
        ]);

        User::factory()->create([
            'name' => 'Locataire Test',
            'email' => 'tenant@test.com',
            'role' => 'tenant',
        ]);
    }
}
