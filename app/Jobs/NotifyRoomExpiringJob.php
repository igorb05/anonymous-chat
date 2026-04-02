<?php

namespace App\Jobs;

use App\Models\Room;
use App\Events\RoomExpiring;
use App\Repositories\ChatRepository;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class NotifyRoomExpiringJob implements ShouldQueue
{
    use Queueable;
    public int $tries = 3;
    public int $backoff = 30;
    public function __construct(
        private readonly string $code
    ) {}

    public function handle(ChatRepository $chatRepo): void
    {
        $room = Room::where('code', $this->code)
            ->where('expires_at', '>', now())
            ->first();

        // комната удалена или истекла
        if (!$room) {
            return;
        }

        $minutesLeft = (int) round(now()->diffInMinutes($room->expires_at));
        $ttl = $minutesLeft * 60; // минуты в секунды для Redis

        $chatRepo->addSystemMessage(
            $this->code,
            'expiring',
            'Комната закроется менее чем через 10 мин',
            $ttl,
        );

        // отправляем оповещение
        broadcast(new RoomExpiring($this->code, $room->expires_at));
    }
}
