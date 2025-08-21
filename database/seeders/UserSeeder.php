<?php

namespace Database\Seeders;

use App\Models\User;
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
                'name' => 'Kostya',
                'email' => 'kostya@mail.ru',
                'role' => 'admin'
            ],
            [
                'name' => 'Kolya',
                'email' => 'kolya@mail.ru',
                'role' => 'user'
            ],
            [
                'name' => 'Arina',
                'email' => 'arina@mail.ru',
                'role' => 'user'
            ],
        ];

        foreach ($users as $userData) {
            $user = User::factory()->create([
                'name' => $userData['name'],
                'email' => $userData['email']
            ]);

            $user->assignRole($userData['role']);
        }
    }
}
