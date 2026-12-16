<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Создать статью</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="padding: 20px;">
    <div class="container">
        <h1>Создать статью</h1>
        <form action="{{ route('articles.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Название:</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                @error('name') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label>Дата:</label>
                <input type="text" name="date" class="form-control" placeholder="01.01.2024" value="{{ old('date') }}" required>
                @error('date') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label>Превью (имя файла):</label>
                <input type="text" name="preview_image" class="form-control" value="{{ old('preview_image', 'preview.jpg') }}" required>
                @error('preview_image') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label>Полное фото (имя файла):</label>
                <input type="text" name="full_image" class="form-control" value="{{ old('full_image', 'full.jpeg') }}" required>
                @error('full_image') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label>Краткое описание:</label>
                <textarea name="shortDesc" class="form-control">{{ old('shortDesc') }}</textarea>
                @error('shortDesc') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label>Полное описание:</label>
                <textarea name="desc" rows="5" class="form-control" required>{{ old('desc') }}</textarea>
                @error('desc') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
            <button type="submit" class="btn btn-primary">Сохранить</button>
            <a href="{{ route('articles.index') }}" class="btn btn-secondary">Отмена</a>
        </form>
    </div>
</body>
</html>
