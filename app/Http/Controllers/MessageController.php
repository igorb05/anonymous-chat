<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Events\UserTyping;
use App\Http\Requests\StoreMessageRequest;
use App\Http\Requests\TypingRequest;
use App\Repositories\ChatRepository;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class MessageController extends Controller
{
    public function __construct(
        private readonly ChatRepository $chatRepo
    ) {}

    /**
     * Отправить сообещение
     *
     * @param StoreMessageRequest $request
     * @param string $code
     * @return JsonResponse
     */
    public function store(StoreMessageRequest $request, string $code): JsonResponse
    {
        abort_unless(session()->has("room_access.{$code}"), 403);

        $validated = $request->validated();

        $expiresAt = session("room_access.{$code}.expires_at");
        $ttl = now()->diffInSeconds(Carbon::parse($expiresAt));

        if ($ttl <= 0) {
            abort(403, 'Комната истекла');
        }

        $message = $this->chatRepo->addMessage(
            $code,
            $validated['username'],
            $validated['message'],
            'default',
            $ttl
        );

        broadcast(new MessageSent(
            $code,
            $message['username'],
            $message['message'],
            $message['created_at'],
            'default'
        ))->toOthers();

        return response()->json($message);
    }

    /**
     * Индикация ввода сообщения
     *
     * @param TypingRequest $request
     * @param string $code
     * @return Response
     */
    public function typing(TypingRequest $request, string $code): Response
    {
        abort_unless(session()->has("room_access.{$code}"), 403);

        $validated = $request->validated();

        broadcast(new UserTyping(
            $code,
            $validated['username'],
            $validated['is_typing']
        ))->toOthers();

        return response()->noContent();
    }
}
