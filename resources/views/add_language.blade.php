@extends('layouts.app')

@section('title', 'Добавить язык | Языковая школа LINGVO')

@section('content')

    <style>
        .admin-panel {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
        }

        .section-title {
            font-size: 24px;
            color: #2c3e50;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }

        .admin-table-panel {
            background: #fff;
            border-radius: 4px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            padding: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
        }

        .form-input {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background-color: #f8f9fa;
            transition: all 0.3s;
            font-family: inherit;
            font-size: 15px;
        }

        .form-input:focus {
            border-color: #3498db;
            outline: none;
            box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.2);
        }

        .admin-button {
            background: #3498db;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            transition: background 0.3s;
            font-size: 16px;
        }

        .admin-button:hover {
            background: #2980b9;
        }

        .admin-alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
        }

        .admin-alert.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .admin-alert ul {
            margin: 0;
            padding-left: 20px;
        }
    </style>

    <section class="admin-panel">
        <div class="section_main">
            <div class="row">
                <div class="twelve columns">
                    <h2 class="section-title">Добавить язык</h2>

                    @if (session('error'))
                        <div class="admin-alert error">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if ($errors->any()))
                    <div class="admin-alert error">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <div class="admin-table-panel">
                        <form action="{{ route('language.store') }}" method="POST">
                            @csrf

                            <div class="form-group">
                                <label class="form-label">Название языка</label>
                                <input type="text" name="language" id="language" value="{{ old('language') }}" class="form-input" required>
                            </div>

                            <div class="form-actions">
                                <button type="submit" class="admin-button">Добавить язык</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
