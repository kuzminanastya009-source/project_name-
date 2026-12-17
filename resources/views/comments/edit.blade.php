<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Редактировать комментарий</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="padding: 20px;">
    <div class="container">
        <h1>Редактировать комментарий</h1>
        <form action="{{ route('comments.update', $comment) }}" method="POST">
            @csrf
            @method('PUT')
            <!-- дз 4: автор не меняется, его берём из таблицы комментариев -->
            <div class="mb-3">
                <label>Автор:</label>
                <input type="text" class="form-control" value="{{ $comment->author }}" disabled>
            </div>
            <div class="mb-3">
                <label>Комментарий:</label>
                <textarea name="content" rows="5" class="form-control" required>{{ old('content', $comment->content) }}</textarea>
                @error('content') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
            <button type="submit" class="btn btn-primary">Обновить</button>
            <a href="{{ route('articles.show', $comment->article_id) }}" class="btn btn-secondary">Отмена</a>
        </form>
    </div>
</body>
</html>
