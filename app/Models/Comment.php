<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    // разрешение на заполнение полей
    protected $fillable = [
        'article_id',
        'user_id',     // дз 4: автор комментария
        'author',
        'content',
        'is_approved', // лаба 9: одобрен ли комментарий
    ];

    // лаба 9: приведение флага к булеву типу
    protected $casts = [
        'is_approved' => 'boolean',
    ];

    // комментарий принадлежит одной статье
    public function article()
    {
        return $this->belongsTo(Article::class);
    }

    // дз 4: комментарий принадлежит одному пользователю (автору)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}