<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $reader = Role::firstOrCreate(['name' => 'reader']);
        $moderator = Role::firstOrCreate(['name' => 'moderator']);

        User::whereNull('role_id')->update(['role_id' => $reader->id]);

        // Учебный аккаунт только для локального запуска.
        if (app()->environment('local', 'testing')) {
            User::firstOrCreate(['email' => 'moderator@example.com'], [
                'name' => 'Модератор',
                'password' => 'moderator123',
                'role_id' => $moderator->id,
            ]);
        }
    }
}
