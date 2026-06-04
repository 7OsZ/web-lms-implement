<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $staffRole = Role::where('name', 'staff')->first();
        $studentRole = Role::where('name', 'student')->first();

        User::create([
            'name' => 'Staff Admin',
            'email' => 'staff@uai.ac.id',
            'password' => Hash::make('password123'),
            'role_id' => $staffRole->id,
        ]);

        User::create([
            'name' => 'Student User',
            'email' => 'student@uai.ac.id',
            'password' => Hash::make('password123'),
            'role_id' => $studentRole->id,
        ]);
    }
}
