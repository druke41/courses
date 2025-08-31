@extends('layouts.app')

@section('title', 'Запись на курс | Языковая школа LINGVO')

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
            margin-bottom: 20px;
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

        .form-select {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background-color: #f8f9fa;
            transition: all 0.3s;
        }

        .form-select:focus {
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

        .admin-alert ul {
            margin: 0;
            padding-left: 20px;
        }
    </style>

    <section class="admin-panel">
        <div class="section_main">
            <div class="row">
                <div class="twelve columns">
                    <h2 class="section-title">Записаться на курс</h2>

                    @if (session('success'))
                        <div class="admin-alert success">
                            {{ session('success') }}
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

                    @if ($languages->isEmpty()))
                    <div class="admin-table-panel">
                        <p>Свободных курсов нет, но они скоро появятся!</p>
                    </div>
                    @else
                        <div class="admin-table-panel">
                            <form action="{{ route('registration.store') }}" method="POST">
                                @csrf

                                <div class="form-group">
                                    <label for="language" class="form-label">Выберите язык:</label>
                                    <select name="language_id" id="language" class="form-select" required>
                                        @foreach ($languages as $language)
                                            <option value="{{ $language->id }}" {{ old('language_id') == $language->id ? 'selected' : '' }}>
                                                {{ $language->language }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="course" class="form-label">Выберите курс:</label>
                                    <select name="course_id" id="course" class="form-select" required disabled>
                                        <option value="">Сначала выберите язык</option>
                                    </select>
                                </div>

                                <div class="form-actions">
                                    <button type="submit" class="admin-button">Записаться</button>
                                </div>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const languageSelect = document.getElementById('language');
            const courseSelect = document.getElementById('course');

            function loadCourses(languageId) {
                courseSelect.innerHTML = '<option value="">Загрузка...</option>';
                courseSelect.disabled = true;

                fetch(`/api/courses-by-language/${languageId}`)
                    .then(response => response.json())
                    .then(courses => {
                        courseSelect.innerHTML = '';
                        if (courses.length === 0) {
                            const option = document.createElement('option');
                            option.disabled = true;
                            option.textContent = 'Нет доступных курсов';
                            courseSelect.appendChild(option);
                            return;
                        }

                        courses.forEach(course => {
                            const option = document.createElement('option');
                            option.value = course.id;
                            option.textContent = `${course.name} (${course.start_datetime})`;
                            courseSelect.appendChild(option);
                        });

                        courseSelect.disabled = false;

                        const selectedCourse = "{{ old('course_id') }}";
                        if (selectedCourse) {
                            courseSelect.value = selectedCourse;
                        }
                    })
                    .catch(() => {
                        courseSelect.innerHTML = '<option disabled>Ошибка загрузки</option>';
                        courseSelect.disabled = true;
                    });
            }

            if (languageSelect.value) {
                loadCourses(languageSelect.value);
            }

            languageSelect.addEventListener('change', function () {
                loadCourses(this.value);
            });
        });
    </script>
@endsection
