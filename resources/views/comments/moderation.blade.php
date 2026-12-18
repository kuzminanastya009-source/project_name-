<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Модерация комментариев</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="padding: 20px;">
    <div class="container">
        <h1>Комментарии на модерации</h1>
        <a href="{{ route('articles.index') }}" class="btn btn-secondary mb-3">К новостям</a>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @forelse($comments as $comment)
            <div class="card mb-3">
                <div class="card-body">
                    <h5>{{ $comment->author }}</h5>
                    <p>{{ $comment->content }}</p>
                    <p class="text-muted">Статья: {{ $comment->article->name ?? '—' }}</p>

                    <!-- лаба 9: принять комментарий -->
                    <form action="{{ route('comments.approve', $comment) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-sm btn-success">Принять</button>
                    </form>

                    <!-- лаба 9: отклонить и удалить комментарий -->
                    <form action="{{ route('comments.reject', $comment) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Отклонить и удалить?')">Отклонить</button>
                    </form>
                </div>
            </div>
        @empty
            <p>Комментариев, ожидающих модерации, нет.</p>
        @endforelse

        {{ $comments->links('pagination::bootstrap-4') }}
    </div>
</body>
</html>