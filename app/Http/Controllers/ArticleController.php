<?php

namespace App\Http\Controllers;

use App\Events\NewArticleEvent;
use App\Jobs\VeryLongJob;
use App\Models\Article;
use App\Models\User;
use App\Notifications\NewArticleNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Notification;

class ArticleController extends Controller
{
    // список новостей (с пагинацией)
    public function index(Request $request)
    {
        // лаба 13: кэшируем каждую страницу пагинации отдельно (ключ articles_page_1, articles_page_2 ...)
        $page = $request->query('page', 1);

        $articles = Cache::remember('articles_page_' . $page, 3600, function () {
            // вместе со статьями сразу загружаем одобренные комментарии — они тоже попадут в кэш
            return Article::with('approvedComments')->paginate(5);
        });

        return view('articles', compact('articles'));
    }

    // просмотр одной статьи
    public function show($id)
    {
        // лаба 13: кэшируем статью вместе с комментариями навсегда (до очистки кэша)
        $article = Cache::rememberForever('article_' . $id, function () use ($id) {
            return Article::with('approvedComments')->findOrFail($id);
        });

        return view('articles_show', compact('article'));
    }

    // форма создания
    public function create()
    {
        // лаба 7: проверка политики (только модератор)
        $this->authorize('create', Article::class);

        return view('articles_create');
    }

    // сохранение новой статьи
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

        // лаба 8: после сохранения статьи отправляем письмо всем модераторам
        // лаба 10: письмо отправляет задание VeryLongJob в очереди, а не контроллер
        VeryLongJob::dispatch($article);

        // лаба 11: онлайн-оповещение всех посетителей сайта о новой статье (Pusher)
        NewArticleEvent::dispatch($article);

        // лаба 12: уведомление всем читателям, кроме того, кто сейчас вошёл и создал статью
        $readers = User::readers()->where('id', '!=', $request->user()->id)->get();
        Notification::send($readers, new NewArticleNotification($article));

        return redirect()->route('articles.index')->with('success', 'Статья добавлена!');
    }

    // форма редактирования
    public function edit(Article $article)
    {
        // лаба 7: проверка политики (только модератор)
        $this->authorize('update', $article);

        return view('articles_edit', compact('article'));
    }

    // обновление статьи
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
        return redirect()->route('articles.index')->with('success', 'Статья обновлена!');
    }

    // удаление статьи
    public function destroy(Article $article)
    {
        // лаба 7: проверка политики (только модератор)
        $this->authorize('delete', $article);

        $article->delete();

        // лаба 13: статья удалена — очищаем весь кэш
        Cache::flush();
        return redirect()->route('articles.index')->with('success', 'Статья удалена!');
    }
}
