<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(['email' => 'admin@rdv.com'], [
            'name'        => 'Super Admin',
            'phone'       => '0600000000',
            'password'    => Hash::make('admin123'),
            'role'        => 'admin',
            'is_verified' => true,
        ]);
    }
}