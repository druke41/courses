@extends('layouts.app')

@section('title', 'Страница не найдена')

@section('content')
    <div class="container text-center py-5">
        <div class="card shadow-lg border-warning">
            <div class="card-body" style="margin-bottom: 10px">
                <h1 class="display-1 text-warning fw-bold">404</h1>
                <h3 class="mb-3">Страница не найдена</h3>
                <p class="text-muted">Возможно, страница была удалена или адрес введён неправильно.</p>
                <a href="{{ route('home') }}"class="btn btn-outline-primary mt-3">
                    ⬅ Вернуться на главную
                </a>
            </div>
        </div>
    </div>
@endsection

