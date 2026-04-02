<?php

namespace App\Http\Controllers;

use App\Events\UserJoined;
use App\Events\UserLeft;
use App\Http\Requests\JoinRoomRequest;
use App\Http\Requests\StoreRoomRequest;
use App\Jobs\DeleteExpiredRoomJob;
use App\Jobs\NotifyRoomExpiringJob;
use App\Models\Participant;
use App\Models\Room;
use App\Repositories\ChatRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class RoomController extends Controller
{
    public function __construct(
        private ChatRepository $chatRepo
    ) {}

    /**
     * Страница создания «комнаты»
     *
     * @return Response
     */
    public function create(): Response
    {
        return Inertia::render('Room/Create');
    }

    /**
     * Сохранение «комнаты»
     *
     * @param StoreRoomRequest $request
     * @return RedirectResponse
     */
    public function store(StoreRoomRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $room = Room::create([
            'name' => $validated['name'] ?? null,
            'password' => $validated['password'] ?? null,
            'code' => Str::random(8),
            'expires_at' => now()->addHours((int)$validated['expires_at']),
        ]);

        // job на оповещение о «выгорании» комнаты
        dispatch(new NotifyRoomExpiringJob($room->code))
            ->delay($room->expires_at->subMinutes(10));

        // запускаем job для автоудаления
        dispatch(new DeleteExpiredRoomJob($room->code))
            ->delay($room->expires_at);

        return redirect()->route('room.show', ['code' => $room->code]);
    }

    /**
     * Показать «комнату» (основной экран чата)
     *
     * @param string $code
     * @return Response|RedirectResponse
     */
    public function show(string $code): Response|RedirectResponse
    {
        $room = Room::where('code', $code)
            ->where('expires_at', '>', now())
            ->first();

        if (!$room) {
            return Inertia::render('Room/Expired');
        }

        if (!session()->has("room_access.{$code}")) {
            return redirect()->route('room.entry', ['code' => $code]);
        }

        return Inertia::render('Room/Show', [
            'roomCode' => $code,
            'roomName' => $room->name,
            'roomParticipants' => $this->chatRepo->getRoomUsers($code),
            'username' => session("room_access.{$code}.username"),
            'messages' => $this->chatRepo->getMessages($code)
        ]);
    }

    /**
     * Страница входа в «комнату»
     *
     * @param string $code
     * @return Response
     */
    public function entry(string $code): Response
    {
        $room = Room::where('code', $code)
            ->where('expires_at', '>', now())
            ->first();

        if (!$room) {
            return Inertia::render('Room/Expired');
        }

        return Inertia::render('Room/Join', [
            'roomCode' => $code,
            'roomName' => $room->name,
            'roomPassword' => filled($room->password)
        ]);
    }

    /**
     * Присоединиться к «комнате»
     *
     * @param JoinRoomRequest $request
     * @param string $code
     * @return RedirectResponse
     */
    public function join(JoinRoomRequest $request, string $code): RedirectResponse
    {
        $validated = $request->validated();

        $room = $request->getRoom();
        $ttl = now()->diffInSeconds($room->expires_at);;

        // сначала сохраняем данные, потом отправляем событие
        $this->chatRepo->addUser($code, $validated['username'], $ttl);
        $this->chatRepo->addMessage($code, $validated['username'], 'joined', 'system', $ttl);

        Participant::create([
            'room_code' => $code,
            'session_id' => session()->getId(),
            'username' => $validated['username'],
            'joined_at' => now(),
            'last_seen_at' => now()
        ]);

        // сохраняем доступ юзера в сессии
        session()->put("room_access.{$code}", [
            'username' => $validated['username'],
            'joined_at' => now(),
            'expires_at' => $room->expires_at->toISOString(),
        ]);

        // слушаем подключение юзера
        broadcast(new UserJoined(
            $code,
            $validated['username'],
        ));

        return redirect()->route('room.show', ['code' => $code]);
    }

    /**
     * Выход из «комнаты»
     *
     * @return RedirectResponse
     */
    public function leave(): RedirectResponse
    {
        $participant = Participant::where('session_id', session()->getId())->first();

        if (!$participant) {
            return redirect('/');
        }

        $roomCode = $participant->room_code;
        $username = $participant->username;

        // сначала сохраняем данные, потом отправляем событие
        $this->chatRepo->addMessage($roomCode, $username, 'left', 'system');
        $this->chatRepo->removeUser($roomCode, $username);
        $participant->delete();

        broadcast(new UserLeft($roomCode, $username));

        session()->invalidate();
        session()->regenerateToken();

        return redirect('/');
    }
}
