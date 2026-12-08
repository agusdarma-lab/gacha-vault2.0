// Navbar behaviour.
// 1. Mobile menu: one toggle button drives aria-expanded on itself and
//    data-open on the panel; CSS handles the icon swap and slide/fade.
// 2. Logout confirmation: forms marked data-logout-form open a styled
//    <dialog> instead of submitting straight away. Without <dialog> support
//    or without JavaScript the form submits normally.

function initMobileNav() {
    const root = document.querySelector('[data-mobile-nav]');
    const toggle = root?.querySelector('[data-mobile-nav-toggle]');
    const panel = root?.querySelector('[data-mobile-nav-panel]');

    if (!root || !toggle || !panel) {
        return;
    }

    const setOpen = (open) => {
        toggle.setAttribute('aria-expanded', String(open));
        toggle.setAttribute('aria-label', open ? toggle.dataset.labelClose : toggle.dataset.labelOpen);
        panel.toggleAttribute('data-open', open);
    };

    const isOpen = () => toggle.getAttribute('aria-expanded') === 'true';

    toggle.addEventListener('click', () => setOpen(!isOpen()));

    document.addEventListener('click', (event) => {
        if (isOpen() && !root.contains(event.target)) {
            setOpen(false);
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && isOpen()) {
            setOpen(false);
            toggle.focus();
        }
    });

    window.matchMedia('(min-width: 48rem)').addEventListener('change', (event) => {
        if (event.matches) {
            setOpen(false);
        }
    });
}

function initLogoutConfirm() {
    const dialog = document.querySelector('[data-logout-dialog]');
    const forms = document.querySelectorAll('form[data-logout-form]');

    if (!dialog || forms.length === 0 || typeof dialog.showModal !== 'function') {
        return;
    }

    const confirmButton = dialog.querySelector('[data-logout-confirm]');
    let pendingForm = null;

    forms.forEach((form) => {
        form.addEventListener('submit', (event) => {
            event.preventDefault();
            pendingForm = form;
            dialog.showModal();
        });
    });

    confirmButton?.addEventListener('click', () => {
        if (!pendingForm) {
            return;
        }

        confirmButton.disabled = true;
        // form.submit() does not fire the submit event, so the dialog is not reopened.
        pendingForm.submit();
    });

    dialog.querySelectorAll('[data-logout-cancel]').forEach((button) => {
        button.addEventListener('click', () => dialog.close());
    });

    // Clicking the backdrop (the dialog element itself, outside its content) cancels.
    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            dialog.close();
        }
    });

    dialog.addEventListener('close', () => {
        pendingForm = null;
    });
}

initMobileNav();
initLogoutConfirm();
