<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::updateOrCreate(
            ['email'=>'admin@example.com'],
            ['name'=>'Admin','password'=>Hash::make('password'),'is_admin'=>true]
        );

        User::updateOrCreate(
            ['email'=>'customer@example.com'],
            ['name'=>'Customer','password'=>Hash::make('password'),'is_admin'=>false]
        );
    }
}
