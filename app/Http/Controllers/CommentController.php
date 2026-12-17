<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\Request;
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

        Comment::create($validated);
        return redirect()->route('articles.show', $validated['article_id'])->with('success', 'Комментарий добавлен!');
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
        return redirect()->route('articles.show', $comment->article_id)->with('success', 'Комментарий обновлен!');
    }

    // удаление
    public function destroy(Comment $comment)
    {
        // дз 4: проверка шлюза (автор комментария или модератор)
        Gate::authorize('delete-comment', $comment);

        $comment->delete();
        return redirect()->back()->with('success', 'Комментарий удален!');
    }
}
