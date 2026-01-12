<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        User::updateOrCreate(
            ['email' => 'admin123@gmail.com'],
            [
                'username' => 'admin',
                'address' => 'Colombo',
                'mobile' => '07712345678',
                'dob' => '1998-04-14',
                'gender' => 'male',
                'role' => 'admin',
                'password' => Hash::make('admin123'), 
            ]
        );
    }
}
