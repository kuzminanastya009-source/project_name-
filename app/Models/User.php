<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id', // лаба 7
    ];

    // лаба 7: пользователь принадлежит одной роли
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    // дз 4: у пользователя может быть много комментариев
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    // лаба 8: выборка всех модераторов — User::moderators()->get()
    public function scopeModerators($query)
    {
        return $query->whereHas('role', function ($role) {
            $role->where('code', 'moderator');
        });
    }

    // лаба 12: выборка всех читателей (у кого роль не «модератор», в том числе без роли)
    public function scopeReaders($query)
    {
        return $query->whereDoesntHave('role', function ($role) {
            $role->where('code', 'moderator');
        });
    }

    // лаба 7: проверка, что пользователь — модератор
    public function isModerator(): bool
    {
        return $this->role?->code === 'moderator';
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
}
