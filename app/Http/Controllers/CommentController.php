<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    // список комментариев
    public function index()
    {
        // дз 4: проверка шлюза (только модератор)
        Gate::authorize('manage-comments');

        $comments = Comment::with('article')->paginate(10);
        return view('comments.index', compact('comments'));
    }

    // лаба 9: страница модерации — комментарии, которые ещё не прошли проверку
    public function moderation()
    {
        // только модератор (шлюз manage-comments)
        Gate::authorize('manage-comments');

        $comments = Comment::with('article')
            ->where('is_approved', false)
            ->orderBy('created_at')
            ->paginate(10);

        return view('comments.moderation', compact('comments'));
    }

    // лаба 9: принять комментарий — он появится на странице статьи
    public function approve(Comment $comment)
    {
        Gate::authorize('manage-comments');

        $comment->update(['is_approved' => true]);

        // лаба 13: одобренный комментарий должен появиться на сайте — очищаем кэш новостей
        Cache::flush();
        return redirect()->route('comments.moderation')->with('success', 'Комментарий одобрен.');
    }

    // лаба 9: отклонить комментарий — удаляем его
    public function reject(Comment $comment)
    {
        Gate::authorize('manage-comments');

        $comment->delete();
        return redirect()->route('comments.moderation')->with('success', 'Комментарий отклонён.');
    }

    // форма создания комментария (привязываем к статье)
    public function create(Request $request)
    {
        // дз 4: проверка шлюза (любой авторизованный)
        Gate::authorize('create-comment');

        $articleId = $request->query('article_id');
        return view('comments.create', compact('articleId'));
    }

    // сохранение
    public function store(Request $request)
    {
        // дз 4: проверка шлюза (любой авторизованный)
        Gate::authorize('create-comment');

        $validated = $request->validate([
            'article_id' => 'required|exists:articles,id',
            'content' => 'required|string',
        ]);

        // дз 4: автор комментария — текущий пользователь
        $validated['user_id'] = $request->user()->id;
        $validated['author'] = $request->user()->name;

        // лаба 9: новый комментарий не одобрен — сначала его проверит модератор
        $validated['is_approved'] = false;

        Comment::create($validated);
        return redirect()->route('articles.show', $validated['article_id'])->with('success', 'Комментарий отправлен и ожидает модерации.');
    }

    // форма редактирования
    public function edit(Comment $comment)
    {
        // дз 4: проверка шлюза (автор комментария или модератор)
        Gate::authorize('update-comment', $comment);

        return view('comments.edit', compact('comment'));
    }

    // обновление
    public function update(Request $request, Comment $comment)
    {
        // дз 4: проверка шлюза (автор комментария или модератор)
        Gate::authorize('update-comment', $comment);

        $validated = $request->validate([
            'content' => 'required|string',
        ]);

        $comment->update($validated);

        // лаба 13: комментарий изменился — очищаем кэш новостей
        Cache::flush();
        return redirect()->route('articles.show', $comment->article_id)->with('success', 'Комментарий обновлен!');
    }

    // удаление
    public function destroy(Comment $comment)
    {
        // дз 4: проверка шлюза (автор комментария или модератор)
        Gate::authorize('delete-comment', $comment);

        $comment->delete();

        // лаба 13: комментарий удалён — очищаем кэш новостей
        Cache::flush();

        return redirect()->back()->with('success', 'Комментарий удален!');
    }
}
