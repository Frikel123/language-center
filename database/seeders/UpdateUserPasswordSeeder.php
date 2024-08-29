<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UpdateUserPasswordSeeder extends Seeder
{
    public function run()
    {
        $email = 'mohamed@gmail.com';
        $password = Hash::make('12345678');
        $name = 'mohammed';
        User::create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'is_admin' => 1
        ]);
    }
}
