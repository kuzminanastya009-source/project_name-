<?php

namespace App\Http\Controllers;

use App\Mail\ArticleCreatedMail;
use App\Models\Article;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ArticleController extends Controller
{
    // список новостей (с пагинацией)
    public function index()
    {
        $articles = Article::paginate(5);
        return view('articles', compact('articles'));
    }

    // просмотр одной статьи
    public function show(Article $article)
    {
        return view('articles_show', compact('article'));
    }

    // форма создания
    public function create()
    {
        $this->authorize('create', Article::class);

        return view('articles_create');
    }

    // сохранение новой статьи + отправка письма модераторам
    public function store(Request $request)
    {
        $this->authorize('create', Article::class);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'date' => 'required|string|max:20',
            'preview_image' => 'required|string|max:255',
            'full_image' => 'required|string|max:255',
            'shortDesc' => 'nullable|string|max:500',
            'desc' => 'required|string',
        ]);

        $article = Article::create($validated);

        // Лаба 8: рассылка модераторам при добавлении новой статьи
        $moderators = User::whereHas('role', fn ($q) => $q->where('code', 'moderator'))->pluck('email');
        if ($moderators->isNotEmpty()) {
            try {
                Mail::to($moderators)->send(new ArticleCreatedMail($article));
            } catch (\Throwable $e) {
                Log::error('Mail send failed: ' . $e->getMessage());

                return redirect()->route('articles.index')
                    ->with('success', 'Статья добавлена, но отправить e-mail не удалось (проверьте SMTP/SSL в .env).');
            }
        }

        return redirect()->route('articles.index')->with('success', 'Статья добавлена!');
    }

    // форма редактирования
    public function edit(Article $article)
    {
        $this->authorize('update', $article);

        return view('articles_edit', compact('article'));
    }

    // обновление статьи
    public function update(Request $request, Article $article)
    {
        $this->authorize('update', $article);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'date' => 'required|string|max:20',
            'preview_image' => 'required|string|max:255',
            'full_image' => 'required|string|max:255',
            'shortDesc' => 'nullable|string|max:500',
            'desc' => 'required|string',
        ]);

        $article->update($validated);
        return redirect()->route('articles.index')->with('success', 'Статья обновлена!');
    }

    // удаление статьи
    public function destroy(Article $article)
    {
        $this->authorize('delete', $article);

        $article->delete();
        return redirect()->route('articles.index')->with('success', 'Статья удалена!');
    }
}