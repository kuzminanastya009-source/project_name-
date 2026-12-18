<?php

namespace App\Jobs;

use App\Mail\ArticleCreatedMail;
use App\Models\Article;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class VeryLongJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public Article $article;

    // лаба 10: передаём статью в задание очереди
    public function __construct(Article $article)
    {
        $this->article = $article;
    }

    // лаба 10: выполнение рассылки модераторам в фоне
    public function handle(): void
    {
        $moderators = User::whereHas('role', fn ($q) => $q->where('code', 'moderator'))->pluck('email');
        if ($moderators->isEmpty()) {
            return;
        }

        try {
            Mail::to($moderators)->send(new ArticleCreatedMail($this->article));
        } catch (\Throwable $e) {
            Log::error('VeryLongJob mail failed: ' . $e->getMessage());
        }
    }
}