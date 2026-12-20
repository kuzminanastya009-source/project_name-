<?php

namespace App\Mail;

use App\Models\Article;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewArticleMail extends Mailable
{
    use Queueable, SerializesModels;

    // лаба 8: статья, о которой пишем в письме
    public $article;

    // лаба 8: в конструктор передаём новую статью
    public function __construct(Article $article)
    {
        $this->article = $article;
    }

    // лаба 8: собираем письмо — тема и blade-шаблон
    public function build()
    {
        return $this->subject('Новая статья на сайте: ' . $this->article->name)
            ->view('emails.new_article');
    }
}
