<?php

namespace App\Providers;

use App\Models\Article;
use App\Models\Comment;
use App\Models\User;
use App\Policies\ArticlePolicy;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // лаба 7: политика для статей
        Article::class => ArticlePolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        // лаба 7: хук шлюзов — проверяется прежде всех остальных проверок.
        // Модератору разрешены любые действия со статьями и комментариями.
        // Для остальных возвращаем null — тогда решение принимает политика или шлюз.
        Gate::before(function (User $user, string $ability) {
            if ($user->isModerator()) {
                return true;
            }

            return null;
        });

        // дз 4: шлюзы для комментариев.
        // Гость сюда не попадает: для неавторизованного пользователя шлюз сразу запрещает действие.

        // добавить комментарий к статье — любой авторизованный (читатель тоже)
        Gate::define('create-comment', function (User $user) {
            return Response::allow();
        });

        // редактировать комментарий — только его автор (модератор проходит через Gate::before)
        Gate::define('update-comment', function (User $user, Comment $comment) {
            return $user->id === $comment->user_id
                ? Response::allow()
                : Response::deny('Редактировать комментарий может только его автор или модератор.');
        });

        // удалить комментарий — только его автор (модератор проходит через Gate::before)
        Gate::define('delete-comment', function (User $user, Comment $comment) {
            return $user->id === $comment->user_id
                ? Response::allow()
                : Response::deny('Удалять комментарий может только его автор или модератор.');
        });

        // страница со всеми комментариями (управление) — только модератор
        Gate::define('manage-comments', function (User $user) {
            return Response::deny('Страница управления комментариями доступна только модератору.');
        });
    }
}
