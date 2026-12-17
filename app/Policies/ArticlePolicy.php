<?php

namespace App\Policies;

use App\Models\Article;
use App\Models\User;
use Illuminate\Auth\Access\Response;

// лаба 7: политика для статей.
// Модератор сюда не доходит — ему всё разрешает Gate::before в AuthServiceProvider.
class ArticlePolicy
{
    // просмотр списка новостей — всем
    public function viewAny(?User $user): bool
    {
        return true;
    }

    // просмотр одной новости — всем
    public function view(?User $user, Article $article): bool
    {
        return true;
    }

    // создание новости — только модератор
    public function create(User $user): Response
    {
        return Response::deny('Создавать новости может только модератор.');
    }

    // редактирование новости — только модератор
    public function update(User $user, Article $article): Response
    {
        return Response::deny('Редактировать новости может только модератор.');
    }

    // удаление новости — только модератор
    public function delete(User $user, Article $article): Response
    {
        return Response::deny('Удалять новости может только модератор.');
    }
}
