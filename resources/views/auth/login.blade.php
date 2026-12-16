<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 50px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input { width: 300px; padding: 8px; }
        button { padding: 10px 20px; background: #007bff; color: white; border: none; cursor: pointer; }
        .error { color: red; font-size: 14px; margin-top: 5px; }
        .success { color: green; margin-bottom: 15px; }
    </style>
</head>
<body>
    <h1>Вход</h1>

    <!-- сообщение после успешной регистрации -->
    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <!-- форма отправляется на маршрут /login методом POST -->
    <form action="{{ route('login.post') }}" method="POST">
        @csrf <!-- обяз CSRF-токен для защиты от подделки запросов -->

        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required>
            @error('email') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="password">Пароль:</label>
            <input type="password" name="password" id="password" required>
            @error('password') <div class="error">{{ $message }}</div> @enderror
        </div>

        <button type="submit">Войти</button>
    </form>

    <p>Нет аккаунта? <a href="{{ route('signin') }}">Зарегистрироваться</a></p>
</body>
</html>
