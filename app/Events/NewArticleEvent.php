<?php

namespace App\Events;

use App\Models\Article;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

// лаба 11: событие «добавлена новая статья».
// ShouldBroadcast — событие отправляется (транслируется) через Pusher всем,
// кто сейчас на сайте. Отправку выполняет очередь (php artisan queue:work).
class NewArticleEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    // лаба 11: новая статья
    public $article;

    /**
     * Create a new event instance.
     */
    public function __construct(Article $article)
    {
        $this->article = $article;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        // лаба 11: публичный канал 'test' (Channel вместо PrivateChannel — слушать может любой посетитель)
        return [
            new Channel('test'),
        ];
    }

    // лаба 11: данные, которые получит браузер (только то, что нужно показать в уведомлении)
    public function broadcastWith(): array
    {
        return [
            'article' => [
                'id' => $this->article->id,
                'name' => $this->article->name,
            ],
        ];
    }
}
