@extends('layouts.app')

@section('title', 'Добавить курс | Языковая школа LINGVO')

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

        .form-input,
        .form-select,
        .form-textarea {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background-color: #f8f9fa;
            transition: all 0.3s;
            font-family: inherit;
            font-size: 15px;
        }

        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            border-color: #3498db;
            outline: none;
            box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.2);
        }

        .form-textarea {
            min-height: 100px;
            resize: vertical;
        }

        .file-upload-wrapper {
            margin-top: 10px;
        }

        .file-upload-label {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .file-upload-button {
            padding: 8px 15px;
            background: #f8f9fa;
            color: #3498db;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.3s;
            border: 1px solid #ddd;
        }

        .file-upload-button:hover {
            background: #e1f0fa;
        }

        .file-name {
            font-size: 14px;
            color: #666;
        }

        .file-upload-label input[type="file"] {
            display: none;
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
                    <h2 class="section-title">Добавить курс</h2>

                    @if ($errors->any())
                        <div class="admin-alert error">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="admin-table-panel">
                        <form action="{{ route('course.store') }}" method="POST" enctype="multipart/form-data" id="courseForm">
                            @csrf

                            <div class="form-group">
                                <label class="form-label">Название курса</label>
                                <input type="text" name="name" value="{{ old('name') }}" class="form-input" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Описание</label>
                                <textarea name="description" rows="4" class="form-textarea" required>{{ old('description') }}</textarea>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Количество мест</label>
                                <input type="number" name="capacity" value="{{ old('capacity') }}" min="1" class="form-input" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Язык</label>
                                <select name="language_id" class="form-select" required>
                                    @foreach($languages as $language)
                                        <option value="{{ $language->id }}">{{ $language->language }}</option>
                                    @endforeach
                                </select>
                            </div>

                            @php
                                $minDateTime = now()->addHour()->format('Y-m-d\TH:i');
                            @endphp

                            <div class="form-group">
                                <label class="form-label">Начало курса</label>
                                <input type="datetime-local" name="start_datetime" value="{{ old('start_datetime') }}"
                                       min="{{ $minDateTime }}" class="form-input" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Изображение (до 2МБ)</label>
                                <div class="file-upload-wrapper">
                                    <label class="file-upload-label">
                                        <input type="file" name="image" accept="image/*" id="imageInput" required>
                                        <span class="file-upload-button">Выбрать файл</span>
                                        <span id="fileName" class="file-name">Файл не выбран</span>
                                    </label>
                                </div>
                                <div id="fileError" class="error-message" style="display: none; color: #e74c3c; margin-top: 5px; font-size: 14px;">
                                    Пожалуйста, выберите изображение
                                </div>
                            </div>

                            <div class="form-actions">
                                <button type="submit" class="admin-button">Добавить курс</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const fileInput = document.getElementById('imageInput');
            const fileNameElement = document.getElementById('fileName');
            const fileErrorElement = document.getElementById('fileError');
            const form = document.getElementById('courseForm');

            fileInput.addEventListener('change', function() {
                if (this.files.length > 0) {
                    fileNameElement.textContent = this.files[0].name;
                    fileNameElement.style.color = '#2e7d32';
                    fileNameElement.style.fontWeight = '500';
                    fileErrorElement.style.display = 'none';
                } else {
                    fileNameElement.textContent = 'Файл не выбран';
                    fileNameElement.style.color = '#666';
                    fileNameElement.style.fontWeight = 'normal';
                }
            });

            form.addEventListener('submit', function(e) {
                if (!fileInput.files || fileInput.files.length === 0) {
                    e.preventDefault();
                    fileErrorElement.style.display = 'block';
                    fileInput.focus();
                }
            });
        });
    </script>
@endsection
