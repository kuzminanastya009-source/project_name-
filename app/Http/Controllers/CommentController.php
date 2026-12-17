<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    // список комментариев
    public function index()
    {
        // лаба 7: проверка политики (только модератор)
        $this->authorize('viewAny', Comment::class);

        $comments = Comment::with('article')->paginate(10);
        return view('comments.index', compact('comments'));
    }

    // форма создания комментария (привязываем к статье)
    public function create(Request $request)
    {
        // лаба 7: проверка политики (любой авторизованный)
        $this->authorize('create', Comment::class);

        $articleId = $request->query('article_id');
        return view('comments.create', compact('articleId'));
    }

    // сохранение
    public function store(Request $request)
    {
        // лаба 7: проверка политики (любой авторизованный)
        $this->authorize('create', Comment::class);

        $validated = $request->validate([
            'article_id' => 'required|exists:articles,id',
            'author' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        Comment::create($validated);
        return redirect()->route('articles.index')->with('success', 'Комментарий добавлен!');
    }

    // форма редактирования
    public function edit(Comment $comment)
    {
        // лаба 7: проверка политики (только модератор)
        $this->authorize('update', $comment);

        return view('comments.edit', compact('comment'));
    }

    // обновление
    public function update(Request $request, Comment $comment)
    {
        // лаба 7: проверка политики (только модератор)
        $this->authorize('update', $comment);

        $validated = $request->validate([
            'author' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $comment->update($validated);
        return redirect()->route('articles.index')->with('success', 'Комментарий обновлен!');
    }

    // удаление
    public function destroy(Comment $comment)
    {
        // лаба 7: проверка политики (только модератор)
        $this->authorize('delete', $comment);

        $comment->delete();
        return redirect()->back()->with('success', 'Комментарий удален!');
    }
}
