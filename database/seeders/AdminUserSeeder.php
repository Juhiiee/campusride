<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = $this->command->ask(
            'Enter administrator email address'
        );

        $password = $this->command->secret(
            'Enter administrator password'
        );

        $validator = Validator::make([
            'email' => $email,
            'password' => $password,
        ], [
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:12'],
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $admin = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'CampusRide Administrator',
                'password' => Hash::make($password),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        $this->command->info(
            'Administrator account created or updated successfully.'
        );
    }
}
