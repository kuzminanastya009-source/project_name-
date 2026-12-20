<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

// лаба 14: письмо модератору со статистикой сайта за день
class DailyStatsMail extends Mailable
{
    use Queueable, SerializesModels;

    public $viewsCount;     // всего просмотров статей за день
    public $viewsByUrl;     // просмотры по каждой статье
    public $commentsCount;  // новых комментариев за день

    public function __construct($viewsCount, $viewsByUrl, $commentsCount)
    {
        $this->viewsCount = $viewsCount;
        $this->viewsByUrl = $viewsByUrl;
        $this->commentsCount = $commentsCount;
    }

    public function build()
    {
        return $this->subject('Статистика сайта за ' . now()->format('d.m.Y'))
            ->view('emails.daily_stats');
    }
}
