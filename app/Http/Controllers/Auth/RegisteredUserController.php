<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Validator;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        $validated = Validator::make($request->all(), [
            'full_name' => ['required', 'regex:/^[А-ЯЁ][а-яё]*\s+[А-ЯЁ][а-яё]*\s*(?:[А-ЯЁ][а-яё]*)?$/u', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'name' => ['required', 'string', 'max:255', 'unique:users'],
            'password' => [
                'required',
                'string',
                'min:6',
                'regex:/[a-z]/',
                'regex:/[A-Z]/',
                'confirmed'
            ],
            'image' => ['required', 'image', 'max:2048']
        ], [
            'full_name.regex' => 'ФИО должно содержать только кириллические буквы и пробелы, и состоять из 2 или 3 слов.',
            'password.regex' => 'Пароль должен содержать как минимум одну строчную и одну заглавную букву.',
            'image.required' => 'Изображение обязательно.',
            'image.image' => 'Файл должен быть изображением.',
            'image.max' => 'Максимальный размер изображения — 2 МБ.',
        ], [
            'full_name' => 'ФИО',
            'email' => 'электронная почта',
            'name' => 'логин',
            'password' => 'пароль',
            'image' => 'изображение',
        ])->validate();

        $image = $request->file('image');
        $imageName = uniqid() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('personalImages'), $imageName);

        $user = User::create([
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'name' => $validated['name'],
            'password' => Hash::make($validated['password']),
            'image' => $imageName,
            'role' => 'user'
        ]);

        Auth::login($user);

        return $user->role === 'admin' ? redirect('/admin') : redirect('/profile');
    }
}
