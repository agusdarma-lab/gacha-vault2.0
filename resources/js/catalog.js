// Catalog filtering without full page reloads.
// Category pills, pagination and the reset link inside the results block are
// fetched with X-Requested-With, so the server returns only the results
// partial. The URL is updated with history.pushState and back/forward
// re-fetches. Every link is a normal URL, so without JavaScript (or if the
// fetch fails) the browser simply navigates.

function initCatalog() {
    const region = document.querySelector('[data-catalog-results]');

    if (!region || !window.fetch || !window.history?.pushState) {
        return;
    }

    const catalogPath = window.location.pathname;
    const categoryInput = document.querySelector('[data-catalog-category-input]');
    const searchInput = document.querySelector('[data-catalog-search] input[name="q"]');
    let controller = null;

    // Keep the search form in step with the URL so a new search keeps the category.
    const syncSearchForm = (url) => {
        const category = url.searchParams.get('category') || '';

        if (categoryInput) {
            categoryInput.value = category;
            categoryInput.disabled = category === '';
        }

        if (searchInput) {
            searchInput.value = url.searchParams.get('q') || '';
        }
    };

    const load = async (url, { push = true, scroll = false } = {}) => {
        controller?.abort();
        controller = new AbortController();
        region.setAttribute('aria-busy', 'true');

        try {
            const response = await fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'text/html' },
                signal: controller.signal,
            });

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            region.innerHTML = await response.text();
            syncSearchForm(url);

            if (push) {
                window.history.pushState({ catalog: true }, '', url);
            }

            if (scroll && region.getBoundingClientRect().top < 0) {
                region.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        } catch (error) {
            if (error.name !== 'AbortError') {
                window.location.assign(url);
            }
        } finally {
            region.removeAttribute('aria-busy');
        }
    };

    region.addEventListener('click', (event) => {
        const link = event.target.closest('a[href]');

        if (
            !link
            || event.defaultPrevented
            || event.button !== 0
            || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey
            || link.target === '_blank'
        ) {
            return;
        }

        const url = new URL(link.href, window.location.href);

        if (url.origin !== window.location.origin || url.pathname !== catalogPath) {
            return;
        }

        event.preventDefault();
        load(url, { scroll: link.closest('[data-catalog-pagination]') !== null });
    });

    window.addEventListener('popstate', () => {
        const url = new URL(window.location.href);

        if (url.pathname === catalogPath) {
            load(url, { push: false });
        }
    });

    // Mark the first entry so popstate back to it is handled the same way.
    window.history.replaceState({ catalog: true }, '', window.location.href);
}

initCatalog();
