<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Using the factory configuration we fixed earlier
        User::factory()->create([
            'username' => 'admin',
            'password' => Hash::make('hema88'),
        ]);
    }
}
