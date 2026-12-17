<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    // лаба 7: заполнение таблицы ролей
    public function run(): void
    {
        // updateOrCreate — чтобы при повторном запуске роли не дублировались
        Role::updateOrCreate(['code' => 'moderator'], ['name' => 'Модератор']);
        Role::updateOrCreate(['code' => 'reader'], ['name' => 'Читатель']);
    }
}
