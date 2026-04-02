<?php

use App\Http\Controllers\MessageController;
use App\Http\Controllers\RoomController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;


// главная страница
Route::get('/', function (): \Inertia\Response {
    return Inertia::render('Home/Index', [
        'title' => 'Анонимный чат',
    ]);
});

// маршруты комнаты
Route::prefix('room')->group(function () {
    Route::get('/create', [RoomController::class, 'create'])->name('room.create');
    Route::get('/{code}/entry', [RoomController::class, 'entry'])->name('room.entry');
    Route::get('/{code}', [RoomController::class, 'show'])->name('room.show');
    Route::post('/{code}/join', [RoomController::class, 'join'])->name('room.join');
    Route::post('/leave', [RoomController::class, 'leave'])->name('room.leave');
    Route::post('/store', [RoomController::class, 'store'])->name('room.store');
});

// работа с сообщениями
Route::prefix('message')->group(function () {
    Route::post('/{code}/store', [MessageController::class, 'store'])
        ->name('message.store')
        ->middleware('throttle:messages');
    Route::post('/{code}/typing', [MessageController::class, 'typing'])
        ->name('message.typing')
        ->middleware('throttle:typing');
});

