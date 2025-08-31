<!DOCTYPE html>
<html class="no-js" lang="ru">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width" />
    <title>@yield('title', 'Языковая школа LINGVO')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('stylesheets/foundation.min.css') }}">
    <link rel="stylesheet" href="{{ asset('stylesheets/main.css') }}">
    <link rel="stylesheet" href="{{ asset('stylesheets/app.css') }}">
    <link rel="stylesheet" href="{{ asset('fonts/ligature.css') }}">
    <link href='http://fonts.googleapis.com/css?family=Open+Sans+Condensed:300|Playfair+Display:400italic' rel='stylesheet' type='text/css' />
    <script src="{{ asset('javascripts/modernizr.foundation.js') }}"></script>
</head>

<body>
    <nav>
        <div class="twelve columns header_nav">
            <div class="row">
                <ul id="menu-header" class="nav-bar horizontal">
                    <li><a href="{{ route('home') }}">Главная</a></li>
                    @php
                    $languages = \App\Models\Language::all();
                    @endphp
                    @foreach ($languages as $language)
                    <li class="nav__item">
                        <a href="{{ route('language.show', ['id' => $language->id]) }}">
                            {{ $language->language }}
                        </a>
                    </li>
                    @endforeach

                    @auth
                    @if (Auth::user()->role === 'user')
                    <li><a href="{{ route('registration.create') }}" style="color: #0078D7; font-weight: bold;">Записаться на курс</a></li>
                    <li><a href="{{ route('profile') }}">Личный кабинет</a></li>
                    @elseif (Auth::user()->role === 'admin')
                    <li><a href="{{ route('admin.panel') }}" style="color: #e67e22;">Панель управления</a></li>
                    @endif
                    @endauth
                </ul>

            </div>
            <div style="position: absolute; top: 10px; right: 20px;">
                @auth
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" style="background: none; border: none; color: #007acc; font-size: 14px; cursor: pointer;">
                        Выйти
                    </button>
                </form>
                @endauth

                @guest
                <a href="{{ route('login') }}" style="color: #007acc; font-size: 14px; text-decoration: none; margin-right: 10px;">
                    Вход
                </a>
                <a href="{{ route('register') }}" style="color: #007acc; font-size: 14px; text-decoration: none;">
                    Регистрация
                </a>
                @endguest
            </div>

        </div>
    </nav>

    <header>
        <div class="row">
            <h1><a href="{{ route('home') }}">Языковая школа LINGVO</a></h1>
        </div>
    </header>
    <main>
        @yield('content')
        <section>
            <div class="section_dark">
                <div class="row">
                    <h2>Фотогалерея</h2>

                    @php
                        $images = ['thumb1.jpg', 'thumb2.jpg', 'thumb3.jpg', 'thumb4.jpg', 'thumb5.jpg', 'thumb6.jpg'];
                    @endphp

                    @foreach ($images as $image)
                        <div class="two columns">
                            <img src="{{ asset('images/' . $image) }}" alt="Фотогалерея">
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="row">
            <div class="twelve columns footer">
                <a href="#" class="lsf-icon" style="font-size:16px; margin-right:15px" title="twitter">Twitter</a>
                <a href="#" class="lsf-icon" style="font-size:16px; margin-right:15px" title="facebook">Facebook</a>
                <a href="#" class="lsf-icon" style="font-size:16px; margin-right:15px" title="pinterest">Pinterest</a>
                <a href="#" class="lsf-icon" style="font-size:16px" title="instagram">Instagram</a>
            </div>
        </div>
    </footer>

    <script src="{{ asset('javascripts/foundation.min.js') }}"></script>
    <script src="{{ asset('javascripts/app.js') }}"></script>

</body>

</html>
