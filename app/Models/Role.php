<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    // лаба 7: роль пользователя
    protected $fillable = [
        'name',
        'code',
    ];

    // у одной роли может быть много пользователей
    public function users()
    {
        return $this->hasMany(User::class);
    }
}
