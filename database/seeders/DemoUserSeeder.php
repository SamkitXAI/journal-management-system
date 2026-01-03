<?php

namespace Database\Seeders;

use App\Models\JournalUser;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create demo author user
        JournalUser::updateOrCreate(
            ['email' => 'demo.author@example.com'],
            [
                'name' => 'Demo Author',
                'password' => Hash::make('password123'),
                'role' => 'author',
                'journal_id' => null,
                'email_verified_at' => now(),
            ]
        );

        // Create another demo author
        JournalUser::updateOrCreate(
            ['email' => 'author@demo.com'],
            [
                'name' => 'Test Author',
                'password' => Hash::make('demo123'),
                'role' => 'author',
                'journal_id' => null,
                'email_verified_at' => now(),
            ]
        );

        // Create third demo author
        JournalUser::updateOrCreate(
            ['email' => 'demo@example.com'],
            [
                'name' => 'Demo User',
                'password' => Hash::make('password'),
                'role' => 'author',
                'journal_id' => null,
                'email_verified_at' => now(),
            ]
        );
    }
}

