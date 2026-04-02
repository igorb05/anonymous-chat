<?php

namespace App\Jobs;

use App\Models\Room;
use App\Repositories\ChatRepository;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;

class DeleteExpiredRoomJob implements ShouldQueue
{
    use Queueable;
    public int $tries = 3;
    public int $backoff = 60;
    public function __construct(
        private readonly string $code
    ) {}

    public function handle(ChatRepository $chatRepo): void
    {
        DB::transaction(function () use ($chatRepo) {
            $room = Room::query()
                ->lockForUpdate()
                ->where('code', $this->code)
                ->where('expires_at', '<=', now())
                ->first();

            if (!$room) {
                return;
            }

            // чистим Redis перед удалением комнаты
            $chatRepo->deleteRoom($this->code);
            $room->delete();
        });
    }
}
