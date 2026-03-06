<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::create([
            'name' => 'Admin Nexa',
            'email' => 'admin@nexadash.io',
            'role' => 'admin',
            'bio' => 'Administrator of NexaDash System.',
            'password' => \Illuminate\Support\Facades\Hash::make('admin123'),
        ]);

        \App\Models\User::create([
            'name' => 'John Doe',
            'email' => 'john@nexadash.io',
            'role' => 'user',
            'bio' => 'Regular user of the platform.',
            'password' => \Illuminate\Support\Facades\Hash::make('password123'),
        ]);
    }
}
