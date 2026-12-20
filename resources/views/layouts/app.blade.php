<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <!-- лаба 11: подключаем собранные js и css (Vue, Echo, Pusher) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #f4f4f4; }
        header { background: #333; color: #fff; padding: 15px; }
        nav a { color: #fff; margin-right: 15px; text-decoration: none; }
        nav a:hover { text-decoration: underline; }
        main { padding: 20px; background: #fff; min-height: 400px; }
        footer { background: #333; color: #fff; text-align: center; padding: 10px; margin-top: 20px; }
        /* лаба 12: выпадающий список уведомлений */
        .notifications { display: inline-block; position: relative; margin-right: 15px; }
        .notifications summary { cursor: pointer; }
        .notifications-list { position: absolute; top: 25px; left: 0; z-index: 100; min-width: 280px; background: #fff; border: 1px solid #ccc; box-shadow: 0 4px 10px rgba(0,0,0,0.2); }
        .notifications-list a, .notifications-list span { display: block; color: #333; padding: 8px 10px; margin: 0; border-bottom: 1px solid #eee; }
    </style>
</head>
<body>
    <header>
        <nav>
            <a href="{{ route('home') }}">Главная</a>
            <a href="{{ route('about') }}">О нас</a>
            <a href="{{ route('contacts') }}">Контакты</a>
            <a href="{{ route('articles.index') }}">Новости</a>

            <!-- лаба 7: вкладка видна только модератору (проверка политики ArticlePolicy@create) -->
            @can('create', App\Models\Article::class)
                <a href="{{ route('articles.create') }}">Создать новость</a>
            @endcan

            <!-- лаба 9: модерация комментариев — только модератору (шлюз manage-comments) -->
            @can('manage-comments')
                <a href="{{ route('comments.moderation') }}">Модерация комментариев</a>
            @endcan

            <!-- лаба 6: вход / выход -->
            @guest
                <a href="{{ route('login') }}">Вход</a>
                <a href="{{ route('signin') }}">Регистрация</a>
            @endguest
            @auth
                <!-- лаба 12: выпадающий список непрочитанных уведомлений и их количество -->
                @php($unread = Auth::user()->unreadNotifications)
                <details class="notifications">
                    <summary>Уведомления ({{ $unread->count() }})</summary>
                    <div class="notifications-list">
                        @forelse($unread as $notification)
                            <a href="{{ route('notifications.read', $notification->id) }}">Новая статья: {{ $notification->data['article_name'] }}</a>
                        @empty
                            <span>Новых уведомлений нет</span>
                        @endforelse
                    </div>
                </details>

                <!-- лаба 7: имя и роль пользователя -->
                <span>{{ Auth::user()->name }} ({{ Auth::user()->role->name ?? 'Читатель' }})</span>
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" style="background:none; border:none; color:#fff; cursor:pointer; font-size:inherit; margin-left:15px;">Выход</button>
                </form>
            @endauth
        </nav>
    </header>

    <main>
        <!-- лаба 11: сюда монтируется Vue-компонент App со всплывающим уведомлением -->
        <div id="app"></div>

        @yield('content')  <!-- Здесь будет меняться контент страниц -->
    </main>

    <footer>
        <!-- Укажите здесь свои ФИО и группу -->
        <p>Кузьмина Анастасия, группа 251-321</p>
    </footer>
</body>
</html>
