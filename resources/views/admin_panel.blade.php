@extends('layouts.app')

@section('title', 'Панель администратора | Языковая школа LINGVO')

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

        .admin-info-panel,
        .admin-table-panel,
        .admin-actions {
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

        .admin-avatar {
            margin-top: 15px;
        }
        .admin-avatar img {
            max-width: 150px;
            border-radius: 4px;
            border: 1px solid #ddd;
        }

        .admin-content {
            display: flex;
            gap: 20px;
        }

        .admin-sidebar {
            width: 250px;
        }

        .admin-main {
            flex: 1;
        }

        .admin-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .admin-menu li {
            margin-bottom: 10px;
        }

        .admin-menu-link {
            display: block;
            padding: 10px 15px;
            background: #f8f9fa;
            color: #3498db;
            text-decoration: none;
            border-radius: 4px;
            transition: all 0.3s;
        }

        .admin-menu-link:hover {
            background: #3498db;
            color: white;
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

        .btn-delete {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 3px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .btn-delete:hover {
            background: #c0392b;
        }

        .icon-plus:before {
            content: "+";
            margin-right: 5px;
        }
    </style>

    <section class="admin-panel">
        <div class="section_main">
            <div class="row">
                <div class="twelve columns">
                    <h2 class="section-title">Панель администратора</h2>

                    <div class="admin-info-panel">
                        <h4 class="panel-title">Информация об администраторе</h4>
                        <div class="admin-details">
                            <p><strong>ФИО:</strong> {{ $user->full_name }}</p>
                            <p><strong>Логин:</strong> {{ $user->name }}</p>
                            <p><strong>Email:</strong> {{ $user->email }}</p>
                            @if($user->image)
                                <div class="admin-avatar">
                                    <img src="{{ asset('personalImages/' . $user->image) }}" alt="Аватар">
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="admin-content">
                        <div class="admin-sidebar">
                            <div class="admin-actions">
                                <h3 class="sidebar-title">Админ-панель</h3>
                                <ul class="admin-menu">
                                    <li>
                                        <a href="{{ route('course.create') }}" class="admin-menu-link">
                                            <i class="icon-plus"></i> Добавить курс
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('language.create') }}" class="admin-menu-link">
                                            <i class="icon-plus"></i> Добавить язык
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="admin-main">
                            <div class="admin-table-panel">
                                <h4 class="panel-title">Все курсы</h4>
                                <div class="table-responsive">
                                    <table class="admin-table">
                                        <thead>
                                        <tr>
                                            <th>Название</th>
                                            <th>Язык</th>
                                            <th>Всего мест</th>
                                            <th>Свободно</th>
                                            <th>Дата начала</th>
                                            <th>Действие</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach ($courses as $course)
                                            <tr id="course-{{ $course->id }}">
                                                <td>{{ $course->name }}</td>
                                                <td>{{ $course->language->language }}</td>
                                                <td>{{ $course->capacity }}</td>
                                                <td>{{ $course->capacity - $course->registrations->count() }}</td>
                                                <td>{{ \Carbon\Carbon::parse($course->start_datetime)->format('d.m.Y H:i') }}</td>
                                                <td>
                                                    @if($course->registrations->count() === 0)
                                                        <button class="btn-delete" data-id="{{ $course->id }}">Удалить</button>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="admin-table-panel">
                                <h4 class="panel-title">Все записи на курсы</h4>
                                <div class="table-responsive">
                                    <table class="admin-table">
                                        <thead>
                                        <tr>
                                            <th>Email</th>
                                            <th>Курс</th>
                                            <th>Дата записи</th>
                                            <th>Действие</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach ($registrations as $reg)
                                            <tr id="registration-{{ $reg->id }}">
                                                <td>{{ $reg->user->email }}</td>
                                                <td>{{ $reg->course->name }}</td>
                                                <td>{{ $reg->created_at->format('d.m.Y H:i') }}</td>
                                                <td>
                                                    <button class="btn-delete" data-id="{{ $reg->id }}">Удалить</button>
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.btn-delete').forEach(button => {
                button.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    const isCourse = this.closest('table').querySelector('th:nth-child(2)').textContent === 'Язык';
                    const message = isCourse
                        ? 'Вы уверены, что хотите удалить этот курс?'
                        : 'Удалить запись?';

                    if (!confirm(message)) return;

                    const endpoint = isCourse ? `/course/${id}` : `/admin/registration/${id}`;

                    fetch(endpoint, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                        },
                    })
                        .then(response => {
                            if (!response.ok) {
                                throw new Error('Ошибка сети');
                            }
                            return response.json();
                        })
                        .then(data => {
                            if (data.success) {
                                document.getElementById(
                                    isCourse ? `course-${id}` : `registration-${id}`
                                ).remove();
                            } else {
                                alert(data.message || 'Ошибка при удалении');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('Произошла ошибка: ' + error.message);
                        });
                });
            });
        });
    </script>
@endsection
