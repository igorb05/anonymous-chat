<?php

namespace App\Repositories;

use Illuminate\Support\Facades\Redis;
use Carbon\Carbon;

class ChatRepository
{
    private const MESSAGE_LIMIT = 100;

    /**
     * Получить сообщения
     */
    public function getMessages(string $code): array
    {
        $key = "chat:room:{$code}:messages";

        return array_map(function ($msg) {
            $decoded = json_decode($msg, true);

            // проверяем тип события и отдаем event_type на фронт
            if ($decoded['type'] === 'system') {
                $decoded['event_type'] = $decoded['message'];
            }

            return $decoded;
        }, Redis::lrange($key, 0, -1));
    }

    /**
     * Добавить новое сообщение от юзера
     */
    public function addMessage(string $code, string $username, string $message, string $type, int $ttl = 86400): array
    {
        $key = "chat:room:{$code}:messages";

        $messageData = [
            'id' => uniqid(),
            'username' => $username,
            'message' => $message,
            'created_at' => Carbon::now()->toISOString(),
            'type' => $type,
        ];

        Redis::pipeline(function ($pipe) use ($key, $messageData, $ttl) {
            $pipe->rpush($key, json_encode($messageData));
            $pipe->ltrim($key, -self::MESSAGE_LIMIT, -1);
            $pipe->expire($key, $ttl);
        });

        return $messageData;
    }

    /**
     * Добавить «системное сообщение»
     */
    public function addSystemMessage(string $code, string $eventType, string $text, int $ttl): array
    {
        $key = "chat:room:{$code}:messages";

        $messageData = [
            'id' => uniqid(),
            'username' => 'system',
            'message' => $eventType, // expiring, joined, left
            'text' => $text, // текст оповещения
            'created_at' => Carbon::now()->toISOString(),
            'type' => 'system',
        ];

        Redis::pipeline(function ($pipe) use ($key, $messageData, $ttl) {
            $pipe->rpush($key, json_encode($messageData));
            $pipe->ltrim($key, -self::MESSAGE_LIMIT, -1);
            $pipe->expire($key, $ttl);
        });

        return $messageData;
    }

    /**
     * Получить всех участников комнаты
     */
    public function getRoomUsers(string $code): array
    {
        $key = "chat:room:{$code}:users";
        return Redis::smembers($key);
    }

    /**
     * Добавить участника
     */
    public function addUser(string $code, string $username, int $ttl = 86400): void
    {
        $key = "chat:room:{$code}:users";

        Redis::pipeline(function ($pipe) use ($key, $username, $ttl) {
            $pipe->sadd($key, $username);
            $pipe->expire($key, $ttl);
        });
    }

    /**
     * Удалить участника
     */
    public function removeUser(string $code, string $username): void
    {
        Redis::srem("chat:room:{$code}:users", $username);
    }

    /**
     * Проверить существование комнаты
     */
    public function roomExists(string $code): bool
    {
        return (bool) Redis::exists("chat:room:{$code}:messages");
    }

    /**
     * Очистить все данные комнаты (сообщения и участников)
     */
    public function deleteRoom(string $code): void
    {
        Redis::del([
            "chat:room:{$code}:messages",
            "chat:room:{$code}:users",
        ]);
    }
}
