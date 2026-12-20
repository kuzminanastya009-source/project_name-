<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>{{ $article->name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="padding: 20px;">
    <div class="container">
        <!-- дз 4: сообщение после добавления / изменения / удаления комментария -->
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <h1>{{ $article->name }}</h1>
        <p class="text-muted">{{ $article->date }}</p>

        <img src="{{ asset('images/' . $article->full_image) }}" alt="{{ $article->name }}" class="img-fluid mb-3">

        <p>{{ $article->desc }}</p>

        <a href="{{ route('articles.index') }}" class="btn btn-secondary">Назад к списку</a>
        <!-- лаба 7: кнопки только для модератора -->
        @can('update', $article)
        <a href="{{ route('articles.edit', $article) }}" class="btn btn-warning">Редактировать</a>
        @endcan
        @can('delete', $article)
        <form action="{{ route('articles.destroy', $article) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger" onclick="return confirm('Удалить?')">Удалить</button>
        </form>
        @endcan

        <!-- дз 4: комментарии к статье -->
        <div style="margin-top: 25px; border-top: 1px dashed #ccc; padding-top: 10px;">
            <h4>Комментарии:</h4>
            <!-- лаба 9: выводим только комментарии, прошедшие модерацию -->
            @forelse($article->approvedComments as $comment)
                <div style="margin-bottom: 10px; padding: 10px; background: #f9f9f9;">
                    <strong>{{ $comment->author }}</strong> ({{ $comment->created_at->format('d.m.Y H:i') }})
                    <p>{{ $comment->content }}</p>

                    <!-- дз 4: кнопки только для автора комментария и модератора (шлюзы) -->
                    @can('update-comment', $comment)
                    <a href="{{ route('comments.edit', $comment) }}" class="btn btn-sm btn-warning">Редактировать</a>
                    @endcan
                    @can('delete-comment', $comment)
                    <form action="{{ route('comments.destroy', $comment) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Удалить?')">Удалить</button>
                    </form>
                    @endcan
                </div>
            @empty
                <p>Комментариев пока нет.</p>
            @endforelse

            <!-- дз 4: добавить комментарий к этой статье может любой авторизованный -->
            @can('create-comment')
            <a href="{{ route('comments.create', ['article_id' => $article->id]) }}" class="btn btn-sm btn-success">Добавить комментарий</a>
            @endcan
            @guest
            <p><a href="{{ route('login') }}">Войдите</a>, чтобы оставить комментарий.</p>
            @endguest
        </div>
    </div>
</body>
</html>
