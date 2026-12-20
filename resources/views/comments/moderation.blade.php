<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Модерация комментариев</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="padding: 20px;">
    <div class="container">
        <!-- лаба 9: страница модератора — новые комментарии, которые ждут проверки -->
        <h1>Модерация комментариев</h1>
        <a href="{{ route('home') }}" class="btn btn-secondary mb-3">На главную</a>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @forelse($comments as $comment)
            <div class="card mb-3">
                <div class="card-body">
                    <h5 class="card-title">{{ $comment->author }}</h5>
                    <p class="card-text">{{ $comment->content }}</p>
                    <p class="text-muted">
                        Статья: {{ $comment->article->name ?? '—' }},
                        добавлен {{ $comment->created_at->format('d.m.Y H:i') }}
                    </p>

                    <!-- принять: комментарий появится на странице статьи -->
                    <form action="{{ route('comments.approve', $comment) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-sm btn-success">Принять</button>
                    </form>

                    <!-- отклонить: комментарий удаляется -->
                    <form action="{{ route('comments.reject', $comment) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Отклонить комментарий?')">Отклонить</button>
                    </form>
                </div>
            </div>
        @empty
            <p>Новых комментариев на модерации нет.</p>
        @endforelse

        <div class="mt-4 d-flex justify-content-center">
            {{ $comments->links('pagination::bootstrap-4') }}
        </div>
    </div>
</body>
</html>
