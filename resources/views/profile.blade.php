@extends('layouts.app')

@section('title', 'Личный кабинет | Языковая школа LINGVO')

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
            margin-bottom: 20px;
            padding: 20px;
        }

        .panel-title {
            font-size: 18px;
            color: #2c3e50;
            margin-bottom: 15px;
        }

        .user-profile {
            margin-bottom: 30px;
        }

        .profile-info {
            display: flex;
            align-items: flex-start;
            gap: 30px;
        }

        .profile-details {
            flex: 1;
        }

        .profile-details p {
            margin: 10px 0;
            font-size: 15px;
        }

        .profile-avatar {
            width: 150px;
            height: 150px;
            border-radius: 4px;
            overflow: hidden;
            border: 1px solid #ddd;
        }

        .profile-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .admin-table {
            width: 100%;
            border-collapse: collapse;
        }

        .admin-table th,
        .admin-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .admin-table th {
            background-color: #f8f9fa;
            font-weight: 600;
        }

        .admin-table tr:hover {
            background-color: #f5f5f5;
        }

        .course-link {
            color: #3498db;
            text-decoration: none;
            transition: color 0.3s;
        }

        .course-link:hover {
            color: #1a73e8;
            text-decoration: underline;
        }

        .btn-cancel {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 3px;
            cursor: pointer;
            transition: background 0.3s;
            font-size: 14px;
        }

        .btn-cancel:hover {
            background: #c0392b;
        }

        .cancel-disabled {
            color: #95a5a6;
            font-size: 14px;
        }

        .admin-alert {
            padding: 12px 15px;
            margin-bottom: 20px;
            border-radius: 4px;
            font-size: 15px;
        }

        .admin-alert.success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .admin-alert.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .no-courses {
            color: #7f8c8d;
            font-size: 15px;
            padding: 10px 0;
        }
    </style>

    <section class="admin-panel">
        <div class="section_main">
            <div class="row">
                <div class="twelve columns">
                    <h2 class="section-title">Личный кабинет</h2>

                    @if(session('success'))
                        <div class="admin-alert success">{{ session('success') }}</div>
                    @endif

                    @if(session('error'))
                        <div class="admin-alert error">{{ session('error') }}</div>
                    @endif

                    <div class="admin-table-panel user-profile">
                        <h4 class="panel-title">Информация о пользователе</h4>
                        <div class="profile-info">
                            <div class="profile-details">
                                <p><strong>ФИО:</strong> {{ $user->full_name }}</p>
                                <p><strong>Логин:</strong> {{ $user->name }}</p>
                                <p><strong>Email:</strong> {{ $user->email }}</p>
                            </div>
                            @if($user->image)
                                <div class="profile-avatar">
                                    <img src="{{ asset('personalImages/' . $user->image) }}" alt="Аватар">
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="admin-table-panel">
                        <h4 class="panel-title">Ваши записи на курсы</h4>
                        @if($registrations->isEmpty())
                            <p class="no-courses">Вы пока не записаны ни на один курс.</p>
                        @else
                            <div class="table-responsive">
                                <table class="admin-table">
                                    <thead>
                                    <tr>
                                        <th>Курс</th>
                                        <th>Язык</th>
                                        <th>Дата начала</th>
                                        <th>Действие</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($registrations as $reg)
                                        <tr>
                                            <td>
                                                <a href="{{ route('course.show', $reg->course->id) }}" class="course-link">
                                                    {{ $reg->course->name }}
                                                </a>
                                            </td>
                                            <td>{{ $reg->course->language->language }}</td>
                                            <td>{{ \Carbon\Carbon::parse($reg->course->start_datetime)->format('d.m.Y H:i') }}</td>
                                            <td>
                                                @if ($reg->course->start_datetime->gt(\Carbon\Carbon::now()->addDay()))
                                                    <form action="{{ route('registration.cancel', ['id' => $reg->id]) }}" method="POST" onsubmit="return confirm('Вы уверены, что хотите отменить запись?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn-cancel">Отменить</button>
                                                    </form>
                                                @else
                                                    <span class="cancel-disabled">Отмена невозможна</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
