@extends('layouts.app')

@section('title', 'Messages — Khadamati')

@section('content')
@php
    $activeContact = $activeConversation
        ? (auth()->id() === $activeConversation->buyer_id ? $activeConversation->seller : $activeConversation->buyer)
        : null;
    $property = $activeConversation?->property;
    $propertyPhoto = $property?->images->first()?->path ?? $property?->image;
@endphp

<section class="inbox-page">
    <div class="inbox-heading">
        <div><span class="eyebrow">ÉCHANGES Khadamati</span><h1>Messagerie</h1></div>
        <span class="inbox-unread">{{ $unreadCount }} message{{ $unreadCount === 1 ? '' : 's' }} non lu{{ $unreadCount === 1 ? '' : 's' }}</span>
    </div>

    <div class="inbox-shell">
        <aside class="conversation-sidebar" aria-label="Liste des conversations">
            <div class="conversation-sidebar-heading">
                <strong>Conversations</strong>
                <span>{{ $conversations->count() }}</span>
            </div>
            <div class="conversation-list">
                @forelse($conversations as $item)
                    @php
                        $contact = auth()->id() === $item->buyer_id ? $item->seller : $item->buyer;
                        $lastMessage = $item->latestMessage;
                        $isActive = $activeConversation?->id === $item->id;
                    @endphp
                    <a class="conversation-entry {{ $isActive ? 'active' : '' }}" href="{{ route('messages.show', $item) }}">
                        @if($contact->avatar_path)
                            <img class="conversation-avatar" src="{{ Storage::url($contact->avatar_path) }}" alt="">
                        @else
                            <span class="conversation-avatar avatar-fallback" aria-hidden="true">{{ mb_strtoupper(mb_substr($contact->name, 0, 1)) }}</span>
                        @endif
                        <span class="conversation-entry-copy">
                            <span class="conversation-entry-top"><strong>{{ $contact->name }}</strong><time>{{ $lastMessage?->created_at?->format('d/m H:i') ?? $item->created_at->format('d/m H:i') }}</time></span>
                            <span class="conversation-property-title">{{ $item->property->title }}</span>
                            <span class="conversation-preview">{{ $lastMessage ? \Illuminate\Support\Str::limit($lastMessage->body, 58) : 'Conversation démarrée' }}</span>
                        </span>
                        @if($item->unread_count > 0)<span class="conversation-unread">{{ $item->unread_count }}</span>@endif
                    </a>
                @empty
                    <div class="conversation-list-empty">
                        <span>✉</span>
                        <strong>Aucune conversation</strong>
                        <p>Contactez un vendeur depuis une annonce pour commencer.</p>
                        <a href="{{ route('search.purchase') }}">Découvrir les annonces</a>
                    </div>
                @endforelse
            </div>
        </aside>

        <section class="chat-panel" aria-label="Conversation">
            @if($activeConversation)
                <header class="chat-header">
                    @if($activeContact->avatar_path)
                        <img class="conversation-avatar" src="{{ Storage::url($activeContact->avatar_path) }}" alt="">
                    @else
                        <span class="conversation-avatar avatar-fallback" aria-hidden="true">{{ mb_strtoupper(mb_substr($activeContact->name, 0, 1)) }}</span>
                    @endif
                    <div class="chat-header-copy">
                        <strong>{{ $activeContact->name }}</strong>
                        <span>{{ auth()->id() === $activeConversation->buyer_id ? 'Vendeur' : 'Acheteur' }}</span>
                    </div>
                    @if($activeContact->phone)<a class="chat-contact-phone" href="tel:{{ $activeContact->phone }}">{{ $activeContact->phone }}</a>@endif
                </header>

                <a class="chat-property-card" href="{{ route('properties.show', $property) }}">
                    @if($propertyPhoto)
                        <img src="{{ Storage::url($propertyPhoto) }}" alt="">
                    @else
                        <span class="chat-property-placeholder">⌂</span>
                    @endif
                    <span class="chat-property-copy">
                        <small>ANNONCE CONCERNÉE</small>
                        <strong>{{ $property->title }}</strong>
                        <span>{{ $property->cityRecord?->name ?? $property->city }} · {{ number_format($property->price, 0, ',', ' ') }} DH</span>
                    </span>
                    <span class="chat-property-link">Voir l’annonce ↗</span>
                </a>

                <div class="chat-messages" data-message-list data-poll-url="{{ route('messages.updates', $activeConversation) }}" data-last-message="{{ $messages->last()?->id ?? 0 }}">
                    @if($messages->isEmpty())
                        <p class="chat-empty-state" data-empty-thread>La conversation commence ici. Posez votre question au sujet de cette annonce.</p>
                    @endif
                    @foreach($messages as $message)
                        @php($isMine = $message->sender_id === auth()->id())
                        <article class="chat-message {{ $isMine ? 'mine' : 'theirs' }}" data-message-id="{{ $message->id }}">
                            @if(!$isMine)
                                @if($message->sender->avatar_path)
                                    <img class="chat-message-avatar" src="{{ Storage::url($message->sender->avatar_path) }}" alt="">
                                @else
                                    <span class="chat-message-avatar avatar-fallback" aria-hidden="true">{{ mb_strtoupper(mb_substr($message->sender->name, 0, 1)) }}</span>
                                @endif
                            @endif
                            <div class="chat-message-content">
                                <div class="chat-message-meta"><strong>{{ $isMine ? 'Vous' : $message->sender->name }}</strong><time>{{ $message->created_at->format('d/m/Y H:i') }}</time></div>
                                <p>{{ $message->body }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>

                <form class="chat-composer" method="post" action="{{ route('messages.store', $activeConversation) }}" data-message-form>
                    @csrf
                    <label class="sr-only" for="message-body">Votre message</label>
                    <textarea id="message-body" name="body" rows="2" maxlength="5000" required placeholder="Écrivez votre message…" data-message-input></textarea>
                    <div class="chat-composer-footer">
                        <span data-chat-status aria-live="polite">Entrée pour envoyer · Maj + Entrée pour une nouvelle ligne</span>
                        <button class="btn btn-primary" type="submit">Envoyer <span>→</span></button>
                    </div>
                    <small class="chat-message-error" data-message-error role="alert"></small>
                </form>
            @else
                <div class="chat-welcome">
                    <span class="chat-welcome-icon">✉</span>
                    <h2>Vos échanges, au même endroit.</h2>
                    <p>Sélectionnez une conversation ou contactez un vendeur depuis une annonce.</p>
                    <a class="btn btn-outline" href="{{ route('search.purchase') }}">Parcourir les annonces</a>
                </div>
            @endif
        </section>
    </div>
</section>
@endsection
