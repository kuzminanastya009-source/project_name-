<?php

namespace App\Console\Commands;

use App\Mail\DailyStatsMail;
use App\Models\ArticleView;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

// лаба 14: команда — статистика сайта за сегодня на почту модераторам
class SendDailyStats extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'stats:send';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Отправить модераторам статистику сайта за день';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // 1 запрос к таблице с сохранёнными url: сколько всего просмотров статей сегодня
        $viewsCount = ArticleView::whereDate('created_at', today())->count();

        // и сколько просмотров у каждой статьи (url => количество)
        $viewsByUrl = ArticleView::whereDate('created_at', today())
            ->selectRaw('url, count(*) as total')
            ->groupBy('url')
            ->orderByDesc('total')
            ->get();

        // 2 запрос к таблице комментариев: сколько комментариев добавлено сегодня
        $commentsCount = Comment::whereDate('created_at', today())->count();

        // 3 отправляем данные на почту модераторам
        Mail::to(User::moderators()->get())
            ->send(new DailyStatsMail($viewsCount, $viewsByUrl, $commentsCount));

        $this->info("Статистика отправлена: просмотров {$viewsCount}, новых комментариев {$commentsCount}.");
    }
}
