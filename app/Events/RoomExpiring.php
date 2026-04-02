<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class RoomExpiring implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        private readonly string $code,
        private readonly \Carbon\Carbon $expiresAt,
    ) {}

    public function broadcastOn(): PrivateChannel
    {
        return new PrivateChannel('chat.' . $this->code);
    }

    public function broadcastWith(): array
    {
        // $minutesLeft = (int) now()->diffInMinutes($this->expiresAt);
        // вывести остаток минут в оповещение

        return [
            'event_type' => 'expiring',
            'text' => "Комната закроется менее чем через 10 мин",
        ];
    }

    public function broadcastAs(): string
    {
        return 'room.expiring';
    }
}
