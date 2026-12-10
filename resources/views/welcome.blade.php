@extends('layouts.app')

@section('title', 'Главная страница')

@section('content')
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        img.preview { max-width: 100px; cursor: pointer; }
    </style>

    <h1>Список статей</h1>
    
    <table>
        <thead>
            <tr>
                <th>Дата</th>
                <th>Название</th>
                <th>Превью</th>
                <th>Краткое описание</th>
            </tr>
        </thead>
        <tbody>
            @foreach($articles as $article)
                <tr>
                    <td>{{ $article['date'] }}</td>
                    <td>{{ $article['name'] }}</td>
                    <td>
                        <!-- Ссылка на страницу с картинкой (превью) -->
                        <a href="{{ route('gallery', ['image' => $article['full_image']]) }}">
                            <img src="{{ asset('images/' . $article['preview_image']) }}" alt="Превью" class="preview">
                        </a>
                    </td>
                    <td>{{ $article['shortDesc'] ?? '' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
