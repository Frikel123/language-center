<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Admin::create([
            'name' => 'test',
            'email' => 'test@gmail.com',
            'password' => '12345678'
        ]);
        // $adminLists = [
        //     [
        //         "name" => "Ayoub Mouhssine",
        //         "email" => "ayoub.mouhssine00@gmail.com",
        //         "password" => Hash::make("12345678")
        //     ],
        //     [
        //         "name" => "Mohammed Razzoug",
        //         "email" => "mohammed@gmail.com",
        //         "password" => Hash::make("12345678")
        //     ],
        //     [
        //         "name" => "Light academy",
        //         "email" => env('APP_MAIL'),
        //         "password" => Hash::make('12345678')
        //     ]
        // ];

        // foreach ($adminLists as $admin) {
        //     Admin::create($admin);
        // }
    }
}
