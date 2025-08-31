<?php

require __DIR__ . '/auth.php';

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\AuthController;

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', [IndexController::class, 'index'])->name('home');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/course/create', [IndexController::class, 'createCourse'])->name('course.create');
    Route::post('/course', [IndexController::class, 'storeCourse'])->name('course.store');
    Route::get('/language/create', [IndexController::class, 'createLanguage'])->name('language.create');
    Route::post('/language', [IndexController::class, 'storeLanguage'])->name('language.store');
    Route::delete('/course/{id}', [IndexController::class, 'destroy'])->name('course.delete');
    Route::get('/admin', [IndexController::class, 'adminPanel'])->name('admin.panel');
    Route::delete('/admin/registration/{id}', [IndexController::class, 'destroyRegistration'])->name('registration.destroy');
});

Route::middleware(['auth', 'user'])->group(function () {
    Route::get('/registration/create', [IndexController::class, 'createRegistration'])->name('registration.create');
    Route::post('/registration', [IndexController::class, 'storeRegistration'])->name('registration.store');
    Route::delete('/registration/{id}', [IndexController::class, 'cancelRegistration'])->name('registration.cancel');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [IndexController::class, 'profile'])->name('profile');
    Route::get('/api/courses-by-language/{id}', [IndexController::class, 'getAvailableCourses']);
});


Route::get('/course/{id}', [IndexController::class, 'course'])->name('course.show');
Route::get('/language/{id}', [IndexController::class, 'language'])->name('language.show');
