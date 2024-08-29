<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UpdateUserPasswordSeeder extends Seeder
{
    public function run()
    {
        // Define the email and password
        $email = 'mohamed@gmail.com';
        $password = '12345678';

        // Find the user by email
        $user = User::where('email', $email)->first();
        
        if ($user) {
            // Hash the password and update the user record
            $user->password = Hash::make($password);
            $user->save();

            $this->command->info("Password for user with email {$email} has been updated successfully.");
        } else {
            $this->command->error("User with email {$email} not found.");
        }
    }
}
