<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Models\Room;

// Главная страница — каталог помещений
Route::get('/', function () {
    $rooms = Room::all();
    return view('welcome', compact('rooms'));
})->name('home');

// Гостевые маршруты
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Заглушки для следующих этапов
Route::get('/dashboard', function () {
    return 'Личный кабинет (реализуем на этапе 3)';
})->name('dashboard')->middleware('auth');

Route::get('/admin', function () {
    return 'Панель администратора (реализуем на этапе 3)';
})->name('admin.dashboard')->middleware('auth');

// Заглушка для кнопки "Забронировать"
Route::get('/bookings/create/{room}', function ($roomId) {
    return "Форма бронирования помещения #{$roomId} (реализуем на этапе 3)";
})->name('bookings.create')->middleware('auth');