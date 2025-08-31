@extends('layouts.app')

@section('title', 'Доступ запрещён')

@section('content')
    <div class="container text-center py-5">
        <div class="card shadow-lg border-danger">
            <div class="card-body" style="margin-bottom: 10px">
                <h1 class="display-1 text-danger fw-bold">403</h1>
                <h3 class="mb-3">Доступ запрещён</h3>
                <p class="text-muted">У вас нет прав для доступа к этой странице.</p>
                <a href="{{ route('home') }}" class="btn btn-outline-primary mt-3">
                    ⬅ Вернуться на главную
                </a>
            </div>
        </div>
    </div>
@endsection
