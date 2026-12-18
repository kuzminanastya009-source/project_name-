<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Новая статья</title>
</head>
<body>
    <h2>Добавлена новая статья</h2>
    <p><strong>Название:</strong> {{ $article->name }}</p>
    <p><strong>Дата:</strong> {{ $article->date }}</p>
    <p>{{ $article->shortDesc ?? \Illuminate\Support\Str::limit($article->desc, 200) }}</p>
    <p><a href="{{ route('articles.show', $article) }}">Открыть статью</a></p>
</body>
</html>