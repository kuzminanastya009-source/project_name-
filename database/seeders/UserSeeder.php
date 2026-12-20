<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    // лаба 7: сохранение модератора в таблице пользователей
    public function run(): void
    {
        $moderatorRole = Role::where('code', 'moderator')->first();

        // updateOrCreate — чтобы при повторном запуске модератор не дублировался
        User::updateOrCreate(
            // лаба 8: настоящая почта модератора — на неё будут приходить письма с сайта
            ['email' => 'kuzminanastya009@gmail.com'],
            [
                'name' => 'Модератор',
                'password' => Hash::make('moderator123'),
                'role_id' => $moderatorRole->id,
            ]
        );
    }
}
