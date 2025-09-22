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
        //akun admin
     User::create([
        'name'=>'Administrator',
        'email'=>'admin@gmail.com',
        'role'=>'admin',
        'password'=>Hash::make('admin123')
     ]);   
      //akun 
    //  User::create([
    //     'name'=>'kasir1',
    //     'email'=>'kasir1@example.com',
    //     'role'=>'kasir',
    //     'password'=>Hash::make('kasir123')
    //  ]);   
    }
}
