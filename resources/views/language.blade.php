@extends('layouts.app')

@section('title', $language->language . ' | Языковая школа LINGVO')

@section('content')

<section>
  <div class="section_main">
    <div class="row">

      <section class="eight columns">
        <h3>{{ $language->language }}</h3>
        @forelse ($language->courses as $course)
        <article class="blog_post" id="course-{{ $course->id }}">
          <div class="three columns">
            <a href="{{ route('course.show', ['id' => $course->id]) }}" class="th">
              <img src="{{ asset('images/' . $course->image) }}" alt="{{ $course->name }}">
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
        <p>Пока курсов на этом языке нет, но скоро появятся</p>
        @endforelse
        <p class="no-course-message"></p>
      </section>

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
