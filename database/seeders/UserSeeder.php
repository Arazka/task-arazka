<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'admin',
                'email' => 'admin@example.com',
                'role' => 'admin',
                'password' => bcrypt(12345678)
            ],
            [
                'name' => 'john',
                'email' => 'john@example.com',
                'role' => 'user',
                'password' => bcrypt(12345678)
            ]
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}
