<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ConversationController extends Controller
{
    public function unreadCount(Request $request): JsonResponse
    {
        return response()->json(['unread_count' => $request->user()->unreadMessagesCount()]);
    }

    public function index(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();
        $conversations = $user->conversations()
            ->with(['property.images', 'buyer', 'seller', 'latestMessage.sender'])
            ->withCount([
                'messages as unread_count' => fn (Builder $query) => $query
                    ->whereNull('read_at')
                    ->where('sender_id', '<>', $user->id),
            ])
            ->orderByDesc('updated_at')
            ->get();

        return view('messages.index', [
            'conversations' => $conversations,
            'activeConversation' => null,
            'messages' => collect(),
            'unreadCount' => $user->unreadMessagesCount(),
        ]);
    }

    public function start(Request $request, Property $property): RedirectResponse
    {
        if ($property->user_id === $request->user()->id) {
            $conversation = $property->conversations()
                ->where('seller_id', $request->user()->id)
                ->latest('updated_at')
                ->first();

            if ($conversation) {
                return redirect()->route('messages.show', $conversation);
            }

            return redirect()->route('messages.index')->with('success', 'Aucun acheteur n’a encore démarré de conversation pour cette annonce.');
        }

        abort_unless($property->status === 'available', 404);

        $conversation = Conversation::firstOrCreate([
            'property_id' => $property->id,
            'buyer_id' => $request->user()->id,
            'seller_id' => $property->user_id,
        ]);

        return redirect()->route('messages.show', $conversation);
    }

    public function show(Request $request, Conversation $conversation): View
    {
        $this->authorize('view', $conversation);
        $this->markAsRead($request->user(), $conversation);

        $conversation->load(['property.images', 'buyer', 'seller']);
        $messages = $conversation->messages()
            ->with('sender')
            ->latest('id')
            ->limit(100)
            ->get()
            ->reverse()
            ->values();

        $conversations = $request->user()->conversations()
            ->with(['property.images', 'buyer', 'seller', 'latestMessage.sender'])
            ->withCount([
                'messages as unread_count' => fn (Builder $query) => $query
                    ->whereNull('read_at')
                    ->where('sender_id', '<>', $request->user()->id),
            ])
            ->orderByDesc('updated_at')
            ->get();

        return view('messages.index', [
            'conversations' => $conversations,
            'activeConversation' => $conversation,
            'messages' => $messages,
            'unreadCount' => $request->user()->unreadMessagesCount(),
        ]);
    }

    public function updates(Request $request, Conversation $conversation): JsonResponse
    {
        $this->authorize('view', $conversation);
        $data = $request->validate([
            'after' => ['nullable', 'integer', 'min:0'],
        ]);

        $messages = $conversation->messages()
            ->with('sender')
            ->where('id', '>', $data['after'] ?? 0)
            ->oldest('id')
            ->limit(100)
            ->get();

        $this->markAsRead($request->user(), $conversation);

        return response()->json([
            'messages' => $messages->map(fn (Message $message): array => $this->messagePayload($message, $request->user()))->values(),
            'unread_count' => $request->user()->unreadMessagesCount(),
        ]);
    }

    private function markAsRead(User $user, Conversation $conversation): void
    {
        $conversation->messages()
            ->whereNull('read_at')
            ->where('sender_id', '<>', $user->id)
            ->update(['read_at' => now()]);

        $user->unreadNotifications()
            ->where('data->conversation_id', $conversation->id)
            ->update(['read_at' => now()]);
    }

    private function messagePayload(Message $message, User $viewer): array
    {
        return [
            'id' => $message->id,
            'body' => $message->body,
            'sender_id' => $message->sender_id,
            'sender_name' => $message->sender->name,
            'sender_initial' => mb_strtoupper(mb_substr($message->sender->name, 0, 1)),
            'avatar_url' => $message->sender->avatar_path
                ? Storage::disk('public')->url($message->sender->avatar_path)
                : null,
            'sent_at' => $message->created_at->format('d/m/Y H:i'),
            'is_mine' => $message->sender_id === $viewer->id,
        ];
    }
}
