@extends('layouts.app')

@section('title', 'Ошибка сервера')

@section('content')
<div class="row">
    <div class="twelve columns">
        <div class="panel alert" style="text-align: center; padding: 40px;">
            <h1 style="font-size: 60px; color: #d9534f;">500</h1>
            <h3>Опаньки. Что-то пошло не так</h3>
            <p>Мы уже работаем над устранением проблемы.</p>
            <p>Попробуйте <a href="{{ route('home') }}">вернуться на главную</a> или обновите страницу позже.</p>
        </div>
    </div>
</div>
@endsection
