document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-copy-phone]').forEach((button) => {
        button.addEventListener('click', async () => {
            const phone = button.dataset.copyPhone || '';
            const feedback = button.parentElement?.querySelector('[data-copy-feedback]');
            let copied = false;

            try {
                await navigator.clipboard.writeText(phone);
                copied = true;
            } catch {
                const fallback = document.createElement('textarea');
                fallback.value = phone;
                fallback.style.position = 'fixed';
                fallback.style.opacity = '0';
                document.body.append(fallback);
                fallback.select();
                copied = document.execCommand('copy');
                fallback.remove();
            }

            if (copied) {
                button.textContent = '✓';
                button.classList.add('is-copied');
                button.setAttribute('aria-label', 'Numéro copié');
                button.title = 'Numéro copié';
                if (feedback) {
                    feedback.textContent = 'Numéro de téléphone copié.';
                }

                window.setTimeout(() => {
                    button.textContent = '📋';
                    button.classList.remove('is-copied');
                    button.setAttribute('aria-label', 'Copier le numéro');
                    button.title = 'Copier le numéro';
                }, 1800);
            }
        });
    });
});
