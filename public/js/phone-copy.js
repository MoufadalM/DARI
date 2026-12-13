document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-copy-phone]').forEach((button) => {
        button.addEventListener('click', async () => {
            const phone = button.dataset.copyPhone || '';
            const feedback = button.parentElement?.querySelector('[data-copy-feedback]');
            try {
                await navigator.clipboard.writeText(phone);
            } catch {
                const fallback = document.createElement('textarea');
                fallback.value = phone;
                fallback.style.position = 'fixed';
                fallback.style.opacity = '0';
                document.body.append(fallback);
                fallback.select();
                document.execCommand('copy');
                fallback.remove();
            }
            button.textContent = 'Numéro copié ✓';
            if (feedback) feedback.textContent = 'Numéro de téléphone copié.';
            window.setTimeout(() => { button.textContent = 'Copier le numéro'; }, 2200);
        });
    });
});
