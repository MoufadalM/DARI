<?php

namespace App\Notifications;

use App\Models\Message;
use Illuminate\Notifications\Notification;

class MessageReceived extends Notification
{
    public function __construct(public Message $message)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $this->message->loadMissing(['sender', 'conversation.property']);

        return [
            'type' => 'message_received',
            'conversation_id' => $this->message->conversation_id,
            'message_id' => $this->message->id,
            'sender_id' => $this->message->sender_id,
            'sender_name' => $this->message->sender->name,
            'property_title' => $this->message->conversation->property->title,
            'preview' => mb_substr($this->message->body, 0, 120),
        ];
    }
}
