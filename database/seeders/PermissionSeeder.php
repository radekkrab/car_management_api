<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            'view cars',
            'create cars',
            'edit cars',
            'delete cars',
            'view any cars',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Создаем роли
        $adminRole = Role::create(['name' => 'admin']);
        $userRole = Role::create(['name' => 'user']);

        // Даем разрешения админу
        $adminRole->givePermissionTo([
            'view any cars',
            'create cars',
            'edit cars',
            'delete cars',
        ]);

        // Даем разрешения обычному пользователю
        $userRole->givePermissionTo([
            'view cars',
            'create cars',
            'edit cars',
            'delete cars',
        ]);
    }
}
