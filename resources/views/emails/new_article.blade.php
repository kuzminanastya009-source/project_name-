<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Новая статья</title>
</head>
<body style="font-family: Arial, sans-serif;">
    <!-- лаба 8: письмо модератору о новой статье -->
    <h2>На сайте добавлена новая статья</h2>

    <p><strong>Название:</strong> {{ $article->name }}</p>
    <p><strong>Дата:</strong> {{ $article->date }}</p>
    <p><strong>Краткое описание:</strong> {{ $article->shortDesc }}</p>

    <p><a href="{{ route('articles.show', $article) }}">Открыть статью на сайте</a></p>
</body>
</html>
