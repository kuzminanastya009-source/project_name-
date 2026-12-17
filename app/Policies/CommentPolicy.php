<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;
use Illuminate\Auth\Access\Response;

// лаба 7: политика для комментариев.
// Модератор сюда не доходит — ему всё разрешает Gate::before в AuthServiceProvider.
class CommentPolicy
{
    // страница со всеми комментариями (управление) — только модератор
    public function viewAny(User $user): Response
    {
        return Response::deny('Страница управления комментариями доступна только модератору.');
    }

    // добавление комментария — любой авторизованный пользователь (читатель тоже)
    public function create(User $user): Response
    {
        return Response::allow();
    }

    // редактирование комментария — только модератор
    public function update(User $user, Comment $comment): Response
    {
        return Response::deny('Редактировать комментарии может только модератор.');
    }

    // удаление комментария — только модератор
    public function delete(User $user, Comment $comment): Response
    {
        return Response::deny('Удалять комментарии может только модератор.');
    }
}
