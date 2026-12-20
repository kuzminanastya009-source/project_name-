<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // лаба 12: переход по уведомлению — открыть статью и отметить уведомление прочитанным
    public function read(Request $request, string $id)
    {
        // ищем уведомление только среди непрочитанных уведомлений текущего пользователя
        $notification = $request->user()->unreadNotifications()->findOrFail($id);

        $notification->markAsRead();

        return redirect()->route('articles.show', $notification->data['article_id']);
    }
}
