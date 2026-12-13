<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use App\Notifications\MessageReceived;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MessageController extends Controller
{
    public function store(Request $request, Conversation $conversation): JsonResponse|RedirectResponse
    {
        $this->authorize('sendMessage', $conversation);
        $data = $request->validate([
            'body' => ['required', 'string', 'max:5000'],
        ]);

        /** @var User $sender */
        $sender = $request->user();
        $message = DB::transaction(function () use ($conversation, $sender, $data): Message {
            $message = $conversation->messages()->create([
                'sender_id' => $sender->id,
                'body' => trim($data['body']),
            ]);

            $conversation->touch();

            return $message->load('sender');
        });

        $recipient = $sender->is($conversation->buyer) ? $conversation->seller : $conversation->buyer;
        $recipient->notify(new MessageReceived($message));

        if ($request->expectsJson()) {
            return response()->json([
                'message' => [
                    'id' => $message->id,
                    'body' => $message->body,
                    'sender_id' => $message->sender_id,
                    'sender_name' => $sender->name,
                    'sender_initial' => mb_strtoupper(mb_substr($sender->name, 0, 1)),
                    'avatar_url' => $sender->avatar_path
                        ? \Illuminate\Support\Facades\Storage::disk('public')->url($sender->avatar_path)
                        : null,
                    'sent_at' => $message->created_at->format('d/m/Y H:i'),
                    'is_mine' => true,
                ],
                'unread_count' => $sender->unreadMessagesCount(),
            ], 201);
        }

        return redirect()->route('messages.show', $conversation);
    }
}
