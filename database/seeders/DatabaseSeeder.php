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

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // User baru (untuk login ulang jika lupa kredensial)
        User::updateOrCreate(
            ['email' => 'rza@gmail.com'],
            [
                'name' => 'Rza',
                // Default password (akan di-hash oleh Laravel)
                'password' => \Illuminate\Support\Facades\Hash::make('Password123!'),
            ]
        );
    }
}
