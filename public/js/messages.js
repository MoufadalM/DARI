document.addEventListener('DOMContentLoaded', () => {
    const unreadBadge = document.querySelector('[data-unread-count]');
    const unreadCountUrl = unreadBadge?.dataset.countUrl;

    function updateUnreadCount(count) {
        document.querySelectorAll('[data-unread-count]').forEach((badge) => {
            badge.textContent = String(count);
            badge.hidden = count < 1;
        });
        const summary = document.querySelector('.inbox-unread');
        if (summary) summary.textContent = count + ' message' + (count === 1 ? '' : 's') + ' non lu' + (count === 1 ? '' : 's');
        const dashboardAlert = document.querySelector('[data-dashboard-alert]');
        if (dashboardAlert) {
            dashboardAlert.hidden = count < 1;
            const number = dashboardAlert.querySelector('[data-dashboard-unread-number]');
            if (number) number.textContent = String(count);
        }
    }

    async function refreshUnreadCount() {
        if (!unreadCountUrl || document.hidden) return;
        try {
            const response = await fetch(unreadCountUrl, {
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
            });
            if (response.ok) updateUnreadCount(Number((await response.json()).unread_count || 0));
        } catch {
            // La prochaine vérification récupérera le compteur.
        }
    }

    if (unreadCountUrl) {
        refreshUnreadCount();
        window.setInterval(refreshUnreadCount, 10000);
    }

    const messageList = document.querySelector('[data-message-list]');
    const form = document.querySelector('[data-message-form]');
    if (!messageList || !form) return;

    const input = form.querySelector('[data-message-input]');
    const error = form.querySelector('[data-message-error]');
    const status = form.querySelector('[data-chat-status]');
    const sendButton = form.querySelector('button[type="submit"]');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
    let lastMessageId = Number(messageList.dataset.lastMessage || 0);

    function scrollToLatest() {
        messageList.scrollTop = messageList.scrollHeight;
    }

    function appendMessage(message) {
        if (!message || Number(message.id) <= lastMessageId) return;
        document.querySelector('[data-empty-thread]')?.remove();

        const article = document.createElement('article');
        article.className = 'chat-message ' + (message.is_mine ? 'mine' : 'theirs');
        article.dataset.messageId = String(message.id);

        if (!message.is_mine) {
            const avatar = message.avatar_url ? document.createElement('img') : document.createElement('span');
            avatar.className = 'chat-message-avatar' + (message.avatar_url ? '' : ' avatar-fallback');
            if (message.avatar_url) {
                avatar.src = message.avatar_url;
                avatar.alt = '';
            } else {
                avatar.textContent = message.sender_initial || '?';
                avatar.setAttribute('aria-hidden', 'true');
            }
            article.append(avatar);
        }

        const content = document.createElement('div');
        content.className = 'chat-message-content';
        const meta = document.createElement('div');
        meta.className = 'chat-message-meta';
        const sender = document.createElement('strong');
        sender.textContent = message.is_mine ? 'Vous' : message.sender_name;
        const time = document.createElement('time');
        time.textContent = message.sent_at;
        meta.append(sender, time);

        const body = document.createElement('p');
        body.textContent = message.body;
        content.append(meta, body);
        article.append(content);
        messageList.append(article);
        lastMessageId = Number(message.id);
        messageList.dataset.lastMessage = String(lastMessageId);
        scrollToLatest();
    }

    async function refreshMessages() {
        if (document.hidden) return;
        try {
            const url = new URL(messageList.dataset.pollUrl, window.location.origin);
            url.searchParams.set('after', String(lastMessageId));
            const response = await fetch(url, {
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
            });
            if (!response.ok) return;
            const data = await response.json();
            (data.messages || []).forEach(appendMessage);
            updateUnreadCount(Number(data.unread_count || 0));
        } catch {
            // Une erreur réseau temporaire n’interrompt pas la conversation.
        }
    }

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (!input.value.trim()) {
            input.focus();
            return;
        }

        error.textContent = '';
        status.textContent = 'Envoi du message…';
        sendButton.disabled = true;
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: new FormData(form),
                credentials: 'same-origin',
            });
            const data = await response.json();
            if (!response.ok) {
                const validationMessage = Object.values(data.errors || {}).flat()[0];
                throw new Error(validationMessage || data.message || 'Le message n’a pas pu être envoyé.');
            }
            appendMessage(data.message);
            input.value = '';
            status.textContent = 'Message envoyé';
            updateUnreadCount(Number(data.unread_count || 0));
            input.focus();
        } catch (sendError) {
            status.textContent = '';
            error.textContent = sendError.message || 'Le message n’a pas pu être envoyé. Réessayez.';
        } finally {
            sendButton.disabled = false;
        }
    });

    input.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' && !event.shiftKey && !event.isComposing) {
            event.preventDefault();
            form.requestSubmit();
        }
    });

    scrollToLatest();
    window.setInterval(refreshMessages, 5000);
});
