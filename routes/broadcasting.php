<?php

use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/**
 * WebSocket роуты для Laravel Reverb
 * Подключается в bootstrap/app.php через Route::middleware('web')->group(...)
 */

// авторизация presence-канала вместо стандартного auth используем HMAC-SHA256,
// т.к. чат анонимный Reverb проверяет подпись и разрешает подключение
Route::post('/broadcasting/auth', function (Request $request) {
    $channelName = $request->input('channel_name');
    $socketId = $request->input('socket_id');
    $secret = config('broadcasting.connections.reverb.secret');
    $key = config('broadcasting.connections.reverb.key');

    // presence-room.{code} – онлайн и отслеживание участников
    // user_id и user_info нужны для идентификации в presence списке
    if (preg_match('/^presence-room\.(.+)$/', $channelName, $matches)) {
        $roomCode = $matches[1];

        if (!session()->has("room_access.{$roomCode}")) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        $participant = Participant::where('room_code', $roomCode)
            ->where('session_id', session()->getId())
            ->first();

        if (!$participant) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        $channelData = [
            'user_id' => (string) $participant->id,
            'user_info' => [
                'username' => $participant->username,
            ],
        ];

        $signature = hash_hmac(
            'sha256',
            $socketId . ':' . $channelName . ':' . json_encode($channelData),
            $secret
        );

        return response()->json([
            'auth' => $key . ':' . $signature,
            'channel_data' => json_encode($channelData),
        ]);
    }

    // private-chat.{code} – все остальные события чата
    // проверяем только сессию
    if (preg_match('/^private-chat\.(.+)$/', $channelName, $matches)) {
        $roomCode = $matches[1];

        if (!session()->has("room_access.{$roomCode}")) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        $signature = hash_hmac('sha256', $socketId . ':' . $channelName, $secret);

        return response()->json([
            'auth' => $key . ':' . $signature,
        ]);
    }

    return response()->json(['error' => 'Invalid channel'], 403);
});

// вызывается из .leaving() когда пользователь закрыл вкладку или потерял соединение
// чистит участника из Redis, но из БД не удаляем это делает leave в RoomController или джоба
Route::post('/room/{code}/participant/remove', function (Request $request, string $code) {

    if (!session()->has("room_access.{$code}")) {
        return response()->json(['error' => 'Forbidden'], 403);
    }

    $username = $request->input('username');

    if (!$username) {
        return response()->json(['error' => 'Username required'], 422);
    }

    app(\App\Repositories\ChatRepository::class)->removeUser($code, $username);

    return response()->noContent();
});
