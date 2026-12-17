<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>{{ $article->name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="padding: 20px;">
    <div class="container">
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
    </div>
</body>
</html>
