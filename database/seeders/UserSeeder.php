<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin',
                'username' => 'admin',
                'role' => 'admin',
                'password' => Hash::make('1234'),
            ],
            [
                'name' => 'Waiter',
                'username' => 'waiter',
                'role' => 'waiter',
                'password' => Hash::make('1234'),
            ],
            [
                'name' => 'Cashier',
                'username' => 'kasir',
                'role' => 'cashier',
                'password' => Hash::make('1234'),
            ],
            [
                'name' => 'Owner',
                'username' => 'owner',
                'role' => 'owner',
                'password' => Hash::make('1234'),
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}
