@extends('layouts.app')

@section('title', 'Доступ запрещён')

@section('content')
    <!-- лаба 7: своя страница для ответа 403 (отказ шлюза или политики) -->
    <h1>Доступ запрещён</h1>

    <!-- текст причины из Response::deny() в политике -->
    <p>{{ $exception->getMessage() ?: 'У вас нет прав для этого действия.' }}</p>

    <a href="{{ url()->previous() }}">Вернуться назад</a> |
    <a href="{{ route('home') }}">На главную</a>
@endsection
