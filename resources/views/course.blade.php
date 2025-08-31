@extends('layouts.app')

@section('title', $course->name . ' | Языковая школа LINGVO')

@section('content')
<section>
  <div class="section_main">
    <div class="row">

      <section class="eight columns">
        <h3>{{ $course->language->name }}</h3>
        <article class="blog_post" id="course-{{ $course->id }}">
          <div class="three columns">
            <a href="#" class="th">
              <img src="{{ asset('images/' . $course->image) }}" alt="{{ $course->name }}">
            </a>
          </div>
          <div class="nine columns">
            <h4>{{ $course->name }}</h4>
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
                <p><strong>{{ $course->start_datetime->format('d.m.Y') }}</strong></p>
                <p>{{ $course->description }}</p>
                <div class="full-article__content">
                  {!! nl2br(e($course->content)) !!}
                </div>
                @auth
                @auth
                @if (Auth::user()->role === 'admin' && $course->registrations->count() === 0)
                <button class="button alert small delete-button" data-id="{{ $course->id }}">Удалить</button>
                @endif
                @endauth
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
        <p class="course-delete-message"></p>
      </section>


      @auth
      @if (Auth::user()->role === 'admin')
      <section class="four columns">
        <h3>&nbsp;</h3>
        <div class="panel">
          <h3>Админ-панель</h3>
          <ul class="accordion">
            <li class="active">
              <div class="title">
                <a href="{{ route('course.create') }}">
                  <h5>Добавить курс</h5>
                </a>
              </div>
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
@endif
@endauth

@endsection
