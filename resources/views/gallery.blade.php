@extends('layouts.app')

@section('title', 'Просмотр изображения')

@section('content')
    <div style="text-align: center; padding: 30px;">
        <h1>Просмотр изображения</h1>
        
        <!-- вывод картинки по имени, которое пришло из маршрута -->
        <img src="{{ asset('images/' . $image) }}" alt="Полное изображение" style="max-width: 100%; height: auto;">
        
        <br><br>
        <a href="{{ route('home') }}">Вернуться на главную</a>
    </div>
@endsection
