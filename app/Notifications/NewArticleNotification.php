<?php

namespace App\Notifications;

use App\Models\Article;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

// лаба 12: уведомление читателю о новой статье (хранится в таблице notifications)
class NewArticleNotification extends Notification
{
    use Queueable;

    // лаба 12: новая статья
    public $article;

    /**
     * Create a new notification instance.
     */
    public function __construct(Article $article)
    {
        $this->article = $article;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        // лаба 12: канал database — уведомление сохраняется в БД
        return ['database'];
    }

    /**
     * Данные уведомления, которые попадут в колонку data таблицы notifications.
     *
     * @return array<string, mixed>
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'article_id' => $this->article->id,
            'article_name' => $this->article->name,
        ];
    }
}
