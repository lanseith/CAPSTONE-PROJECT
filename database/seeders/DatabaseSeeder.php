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

        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Test Admin', 'password' => 'password123', 'role' => 'admin']
        );

        $freelancer = User::updateOrCreate(
            ['email' => 'freelancer@example.com'],
            ['name' => 'Test Freelancer', 'password' => 'password123', 'role' => 'freelance']
        );

        User::updateOrCreate(
            ['email' => 'docs@example.com'],
            ['name' => 'Test Documentation', 'password' => 'password123', 'role' => 'documentation']
        );

        \App\Models\Employee::where('employee_no', 'EMP-002')
        ->update(['user_id' => $freelancer->id]);
    }
}
