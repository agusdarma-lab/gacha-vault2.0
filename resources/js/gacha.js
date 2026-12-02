// Gacha altar animations.
// 1. Charging: when the draw form is submitted, show a short "altar is charging"
//    dialog, then submit the form for real. The result is decided on the server.
// 2. Reveal: after the redirect, the result dialog rattles a capsule, then
//    opens it to show the reward.
// Without JavaScript the form submits normally and the result card still shows.

const reducedMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function initCharge() {
    const form = document.querySelector('[data-gacha-form]');
    const dialog = document.querySelector('[data-gacha-charge]');

    if (!form || !dialog || typeof dialog.showModal !== 'function') {
        return;
    }

    const message = dialog.querySelector('[data-gacha-message]');
    const lines = JSON.parse(dialog.dataset.lines || '[]');
    let submitting = false;

    // The draw is already on its way: the dialog must not be dismissed.
    dialog.addEventListener('cancel', (event) => event.preventDefault());

    form.addEventListener('submit', (event) => {
        event.preventDefault();

        if (submitting) {
            return;
        }

        submitting = true;
        form.querySelectorAll('button').forEach((button) => {
            button.disabled = true;
        });
        dialog.showModal();

        let index = 0;
        const ticker = window.setInterval(() => {
            index = (index + 1) % lines.length;
            if (message && lines.length) {
                message.textContent = lines[index];
            }
        }, 650);

        window.setTimeout(() => {
            window.clearInterval(ticker);
            form.submit();
        }, reducedMotion() ? 300 : 1900);
    });

    // Restore the page if the browser brings it back from the back/forward cache.
    window.addEventListener('pageshow', (event) => {
        if (event.persisted) {
            submitting = false;
            form.querySelectorAll('button').forEach((button) => {
                button.disabled = false;
            });
            if (dialog.open) {
                dialog.close();
            }
        }
    });
}

function initReveal() {
    const dialog = document.querySelector('[data-gacha-reveal]');

    if (!dialog || typeof dialog.showModal !== 'function') {
        return;
    }

    const capsule = dialog.querySelector('[data-gacha-capsule]');
    const prize = dialog.querySelector('[data-gacha-prize]');

    dialog.showModal();

    window.setTimeout(() => {
        capsule?.classList.add('hidden');
        prize?.classList.replace('hidden', 'flex');
        prize?.querySelector('[data-gacha-close]')?.focus();
    }, reducedMotion() ? 0 : 950);

    // Clicking the dark backdrop closes the dialog.
    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            dialog.close();
        }
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initCharge();
    initReveal();
});
