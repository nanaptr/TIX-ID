<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;


class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    // Buat admin
        User::create([
            'name' => 'Admin',
            'email' => 'jasmine@gmail.com',
            'password' => Hash::make('123456'),
            'role' => 'admin',
        ]);
}
}