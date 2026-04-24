<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            'name' => 'Administrateur ISIMG',
            'email' => 'admin@isimg.tn',
            'student_number' => null,
            'program' => null,
            'role' => 'admin',
            'email_verified_at' => now(),
            'is_active' => true,
            'password' => Hash::make('admin123'), // À changer après première connexion
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}