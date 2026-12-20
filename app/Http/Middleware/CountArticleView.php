<?php

namespace App\Http\Middleware;

use App\Models\ArticleView;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// лаба 14: посредник — сохраняет url каждого открытия статьи в таблицу article_views
class CountArticleView
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // сначала получаем ответ (страницу статьи)
        $response = $next($request);

        // считаем только успешно открытые статьи (если статьи нет — 404 — не считаем)
        if ($response->getStatusCode() === 200) {
            ArticleView::create(['url' => $request->path()]);
        }

        return $response;
    }
}
