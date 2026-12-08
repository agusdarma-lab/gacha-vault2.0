// Admin page enhancements.
// 1. Tabs: switch panels in place and keep ?tab= in the URL. The tab links are
//    real URLs, so without JavaScript the server renders the chosen tab.
// 2. Quick inspect: the eye button on an item row fills one shared <dialog>
//    from the row's data-item-inspect JSON.

function initAdminTabs() {
    const tabs = document.querySelectorAll('[data-admin-tab]');
    const panels = document.querySelectorAll('[data-admin-panel]');

    if (tabs.length === 0 || panels.length === 0) {
        return;
    }

    const select = (key) => {
        tabs.forEach((tab) => tab.setAttribute('aria-selected', String(tab.dataset.adminTab === key)));
        panels.forEach((panel) => {
            panel.hidden = panel.dataset.adminPanel !== key;
        });

        const url = new URL(window.location.href);
        url.searchParams.set('tab', key);
        window.history.replaceState(window.history.state, '', url);
    };

    tabs.forEach((tab) => {
        tab.addEventListener('click', (event) => {
            if (event.metaKey || event.ctrlKey || event.shiftKey || event.button !== 0) {
                return;
            }

            event.preventDefault();
            select(tab.dataset.adminTab);
        });
    });

    // Links inside a panel (pagination, filters) were rendered with the tab the
    // page loaded on; point them at the panel they actually live in.
    panels.forEach((panel) => {
        panel.addEventListener('click', (event) => {
            const link = event.target.closest('a[href]');

            if (!link) {
                return;
            }

            const url = new URL(link.href, window.location.href);

            if (url.origin === window.location.origin && url.pathname === window.location.pathname) {
                url.searchParams.set('tab', panel.dataset.adminPanel);
                link.href = url.toString();
            }
        });
    });
}

function initItemInspect() {
    const dialog = document.querySelector('[data-item-dialog]');

    if (!dialog || typeof dialog.showModal !== 'function') {
        return;
    }

    const image = dialog.querySelector('[data-item-image]');
    const placeholder = dialog.querySelector('[data-item-placeholder]');
    const link = dialog.querySelector('[data-item-link]');

    document.querySelectorAll('[data-item-inspect]').forEach((button) => {
        button.addEventListener('click', () => {
            const item = JSON.parse(button.dataset.itemInspect);

            dialog.querySelectorAll('[data-item-field]').forEach((field) => {
                field.textContent = item[field.dataset.itemField] ?? '-';
            });

            if (item.image) {
                image.src = item.image;
                image.alt = item.title;
                image.hidden = false;
                if (placeholder) placeholder.hidden = true;
            } else {
                image.removeAttribute('src');
                image.hidden = true;
                if (placeholder) placeholder.hidden = false;
            }

            link.href = item.url;
            dialog.showModal();
        });
    });

    dialog.querySelectorAll('[data-item-dialog-close]').forEach((button) => {
        button.addEventListener('click', () => dialog.close());
    });

    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            dialog.close();
        }
    });
}

initAdminTabs();
initItemInspect();
