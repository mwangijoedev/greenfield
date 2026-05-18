<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // One predictable admin for easy login during development
        User::factory()->admin()->create([
            'name'  => 'Admin User',
            'email' => 'admin@greenfield.test',
        ]);

        // One predictable student for easy login during development
        User::factory()->student()->create([
            'name'  => 'Jane Student',
            'email' => 'student@greenfield.test',
        ]);

        // 20 random students
        User::factory()->student()->count(20)->create();
    }
}