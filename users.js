// AJAX for the user management pages (no full page refreshes).
// Events are attached to document, so they keep working after content is swapped.

// Load a page and swap only its main content into the current page.
async function loadPage(url, addToHistory) {
    try {
        const response = await fetch(url, { cache: 'no-store' });
        const page = new DOMParser().parseFromString(await response.text(), 'text/html');
        const content = page.querySelector('#content');

        // Logged out or not allowed: let the browser go there normally.
        if (!response.ok || response.redirected || !content) {
            window.location.href = url;
            return;
        }

        document.querySelector('#content').innerHTML = content.innerHTML;
        document.title = page.title;
        if (addToHistory) {
            history.pushState(null, '', url);
        }
    } catch (error) {
        window.location.href = url;
    }
}

// Show success or error feedback above the form.
function showMessage(box, type, lines) {
    box.className = type;
    box.replaceChildren(...lines.map(function (line) {
        const paragraph = document.createElement('p');
        paragraph.textContent = line;   // textContent is safe against injected HTML
        return paragraph;
    }));
}

document.addEventListener('click', function (event) {
    const link = event.target.closest('a[data-ajax]');
    if (!link || event.ctrlKey || event.metaKey || event.shiftKey) {
        return;
    }
    event.preventDefault();
    loadPage(link.href, true);
});

window.addEventListener('popstate', function () {
    loadPage(window.location.href, false);
});

document.addEventListener('submit', async function (event) {
    const form = event.target;
    if (!form.matches('#new-user-form, #new-contact-form')) {
        return;
    }
    event.preventDefault();

    const box = document.querySelector('#message');
    const button = form.querySelector('button[type="submit"]');
    button.disabled = true;

    try {
        const response = await fetch(form.getAttribute('action'), {
            method: 'POST',
            headers: { 'Accept': 'application/json' },
            body: new FormData(form)
        });

        if (response.redirected) {          // session ended, sent to login
            window.location.href = response.url;
            return;
        }

        const result = await response.json();
        if (result.success) {
            form.reset();
            showMessage(box, 'success', [result.message]);
        } else {
            showMessage(box, 'error', result.errors);
        }
    } catch (error) {
        showMessage(box, 'error', ['Something went wrong. Please try again.']);
    } finally {
        button.disabled = false;
    }
});
