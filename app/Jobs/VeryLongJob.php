<?php

namespace App\Jobs;

use App\Mail\NewArticleMail;
use App\Models\Article;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

// лаба 10: задание для очереди — отправка письма модераторам о новой статье.
// ShouldQueue означает, что задание не выполняется сразу, а ложится в таблицу jobs,
// и его выполнит отдельный процесс php artisan queue:work.
class VeryLongJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    // лаба 10: статья, о которой нужно написать
    public $article;

    /**
     * Create a new job instance.
     */
    public function __construct(Article $article)
    {
        $this->article = $article;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // лаба 10: отправка письма перенесена сюда из ArticleController
        Mail::to(User::moderators()->get())->send(new NewArticleMail($this->article));
    }
}
