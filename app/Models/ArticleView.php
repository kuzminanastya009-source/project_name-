<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// лаба 14: просмотр статьи (url запроса)
class ArticleView extends Model
{
    use HasFactory;

    protected $fillable = [
        'url',
    ];
}
