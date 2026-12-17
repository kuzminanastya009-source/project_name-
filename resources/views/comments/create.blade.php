<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Добавить комментарий</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="padding: 20px;">
    <div class="container">
        <h1>Добавить комментарий</h1>
        <form action="{{ route('comments.store') }}" method="POST">
            @csrf
            <input type="hidden" name="article_id" value="{{ old('article_id', $articleId) }}">
            @error('article_id') <div class="text-danger mb-3">Статья не найдена. Добавляйте комментарий со страницы статьи.</div> @enderror
            <!-- дз 4: автор — текущий пользователь, вводить имя не нужно -->
            <div class="mb-3">
                <label>Автор:</label>
                <input type="text" class="form-control" value="{{ Auth::user()->name }}" disabled>
            </div>
            <div class="mb-3">
                <label>Комментарий:</label>
                <textarea name="content" rows="5" class="form-control" required>{{ old('content') }}</textarea>
                @error('content') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
            <button type="submit" class="btn btn-primary">Отправить</button>
            <a href="{{ route('articles.index') }}" class="btn btn-secondary">Отмена</a>
        </form>
    </div>
</body>
</html>
