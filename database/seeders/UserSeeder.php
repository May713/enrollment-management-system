<?php

namespace Database\Seeders;

use App\Models\User\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::truncate();
        DB::table('users')->insert([[
            'name' => 'Super Admin',
            'user_type' => 'admin',  
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
        ],
        [
            'name' => 'Teacher',
            'user_type' => 'teacher',      
            'email' => 'teacher@gmail.com',
            'password' => Hash::make('password'),
        ],
        [
            'name' => 'Student',    
            'user_type' => 'student',   
            'email' => 'student@gmail.com',
            'password' => Hash::make('password'),
        ],
        [
            'name' => 'Staff', 
            'user_type' => 'staff',      
            'email' => 'staff@gmail.com',
            'password' => Hash::make('password'),
        ]
    
    ]);


    }
}
