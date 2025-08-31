@extends('layouts.app')

@section('title', 'Главная | Языковая школа LINGVO')

@section('content')

    <style>
        .panel-title {
            font-size: 18px;
            color: #2c3e50;
            margin-bottom: 15px;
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
            background: #1f86dc;
            color: white;
        }

        .active-filter {
            background: #3498db;
            color: white;
        }
    </style>

    <section>
        <div class="section_main">
            <div class="row">

                <section class="eight columns">
                    @forelse ($courses as $course)
                        <article class="blog_post" id="course-{{ $course->id }}">
                            <div class="three columns">
                                <a href="{{ route('course.show', ['id' => $course->id]) }}" class="th">
                                    <img src="{{ asset('images/' . $course->image) }}" alt="{{ $course->name }}" />
                                </a>
                            </div>
                            <div class="nine columns">
                                <a href="{{ route('course.show', ['id' => $course->id]) }}">
                                    <h4>{{ $course->name }}</h4>
                                </a>
                                <p><strong>Дата начала:</strong> {{ $course->start_datetime->format('d.m.Y H:i') }}</p>

                                @php
                                    $now = \Carbon\Carbon::now();
                                    $freePlaces = $course->capacity - $course->registrations_count;
                                @endphp

                                @if ($course->start_datetime < $now)
                                    <p style="color:red;">Курс прошёл</p>
                                @elseif ($freePlaces <= 0)
                                    <p style="color:red;">Мест нет</p>
                                @else
                                    <p>Мест {{ $freePlaces }} из {{ $course->capacity }}</p>
                                @endif
                                <p>{{ $course->description }}</p>
                                @auth
                                    @if (Auth::user()->role === 'admin' && $course->registrations->count() === 0)
                                        <button class="button alert small delete-button" data-id="{{ $course->id }}">Удалить</button>
                                    @endif
                                @endauth
                                @auth
                                    @if (Auth::user()->role === 'user')
                                        @php
                                            $registered = $course->registrations->contains('user_id', Auth::id());
                                        @endphp
                                        @if ($course->start_datetime > now())
                                            @if (!$registered)
                                                <form action="{{ route('registration.store') }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    <input type="hidden" name="course_id" value="{{ $course->id }}">
                                                    <button class="button small" style="background-color: #2196F3;">Записаться</button>
                                                </form>
                                            @else
                                                <p style="color: green;">Вы записаны на этот курс</p>
                                            @endif
                                        @endif
                                    @endif
                                @endauth
                            </div>
                        </article>
                    @empty
                        <p>Курсы не найдены</p>
                    @endforelse
                </section>

                <section class="four columns">
                    <h3>&nbsp;</h3>
                    <div class="admin-table-panel">
                        <h4 class="panel-title">Фильтр курсов</h4>
                        <ul class="admin-menu">
                            <li>
                                <a href="{{ route('home', ['filter' => 'active']) }}"
                                   class="admin-menu-link {{ $filter === 'active' ? 'active-filter' : '' }}">
                                    Активные курсы
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('home', ['filter' => 'full']) }}"
                                   class="admin-menu-link {{ $filter === 'full' ? 'active-filter' : '' }}">
                                    Нет мест
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('home', ['filter' => 'past']) }}"
                                   class="admin-menu-link {{ $filter === 'past' ? 'active-filter' : '' }}">
                                    Прошедшие курсы
                                </a>
                            </li>
                        </ul>
                    </div>
                </section>

                @auth
                    @if (Auth::user()->role === 'admin')
                        <section class="four columns">
                            <h3>&nbsp;</h3>
                            <div class="admin-actions">
                                <h3 class="panel-title">Админ-панель</h3>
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
                        </section>
                    @endif
                @endauth

            </div>
        </div>
    </section>

    @auth
        @if (Auth::user()->role === 'admin')
            <script src="{{ asset('js/destroyCourse.js') }}"></script>
            <script src="{{ asset('js/reloadOnBack.js') }}"></script>
        @endif
    @endauth

@endsection
