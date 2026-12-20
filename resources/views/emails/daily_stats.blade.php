<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Статистика сайта</title>
</head>
<body style="font-family: Arial, sans-serif;">
    <!-- лаба 14: письмо со статистикой за день -->
    <h2>Статистика сайта за {{ now()->format('d.m.Y') }}</h2>

    <p><strong>Просмотров новостей:</strong> {{ $viewsCount }}</p>
    <p><strong>Новых комментариев:</strong> {{ $commentsCount }}</p>

    @if($viewsByUrl->count())
        <h3>Просмотры по статьям</h3>
        <table border="1" cellpadding="5" cellspacing="0">
            <tr>
                <th>Адрес статьи</th>
                <th>Просмотров</th>
            </tr>
            @foreach($viewsByUrl as $row)
                <tr>
                    <td><a href="{{ url($row->url) }}">{{ url($row->url) }}</a></td>
                    <td>{{ $row->total }}</td>
                </tr>
            @endforeach
        </table>
    @endif
</body>
</html>
