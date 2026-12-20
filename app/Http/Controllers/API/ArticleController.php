<?php

// лаба 15: namespace исправлен — контроллер лежит в папке API
namespace App\Http\Controllers\API;

use App\Events\NewArticleEvent;
use App\Http\Controllers\Controller;
use App\Jobs\VeryLongJob;
use App\Models\Article;
use App\Models\User;
use App\Notifications\NewArticleNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Notification;

// лаба 15: копия ArticleController для API — вместо view и redirect возвращаем response (JSON).
// Методы create и edit (формы) в API не нужны: форму рисует клиент (Postman, приложение).
class ArticleController extends Controller
{
    // список новостей (с пагинацией) — GET /api/articles
    public function index(Request $request)
    {
        // лаба 13: кэшируем каждую страницу пагинации отдельно
        $page = $request->query('page', 1);

        $articles = Cache::remember('articles_page_' . $page, 3600, function () {
            return Article::with('approvedComments')->paginate(5);
        });

        // было: return view('articles', compact('articles'));
        return response()->json($articles);
    }

    // просмотр одной статьи — GET /api/articles/{id}
    public function show($id)
    {
        // лаба 13: кэшируем статью вместе с комментариями
        $article = Cache::rememberForever('article_' . $id, function () use ($id) {
            return Article::with('approvedComments')->findOrFail($id);
        });

        // было: return view('articles_show', compact('article'));
        return response()->json($article);
    }

    // сохранение новой статьи — POST /api/articles
    public function store(Request $request)
    {
        // лаба 7: проверка политики (только модератор)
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

        // лаба 13: удаляем кэш списка новостей — все страницы пагинации
        $pages = ceil(Article::count() / 5);
        for ($page = 1; $page <= $pages; $page++) {
            Cache::forget('articles_page_' . $page);
        }

        // лаба 10: письмо модераторам через очередь
        VeryLongJob::dispatch($article);

        // лаба 11: онлайн-оповещение посетителей сайта (Pusher)
        NewArticleEvent::dispatch($article);

        // лаба 12: уведомление всем читателям, кроме того, кто создал статью
        $readers = User::readers()->where('id', '!=', $request->user()->id)->get();
        Notification::send($readers, new NewArticleNotification($article));

        // было: return redirect()->route('articles.index')->with('success', 'Статья добавлена!');
        return response()->json([
            'message' => 'Статья добавлена!',
            'article' => $article,
        ], 201);
    }

    // обновление статьи — PUT /api/articles/{id}
    public function update(Request $request, Article $article)
    {
        // лаба 7: проверка политики (только модератор)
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

        // лаба 13: статья изменилась — очищаем весь кэш
        Cache::flush();

        // было: return redirect()->route('articles.index')->with('success', 'Статья обновлена!');
        return response()->json([
            'message' => 'Статья обновлена!',
            'article' => $article,
        ]);
    }

    // удаление статьи — DELETE /api/articles/{id}
    public function destroy(Article $article)
    {
        // лаба 7: проверка политики (только модератор)
        $this->authorize('delete', $article);

        $article->delete();

        // лаба 13: статья удалена — очищаем весь кэш
        Cache::flush();

        // было: return redirect()->route('articles.index')->with('success', 'Статья удалена!');
        return response()->json([
            'message' => 'Статья удалена!',
        ]);
    }
}
