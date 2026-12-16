// AJAX navigation and forms for Dolphin CRM.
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

        if (document.querySelector('.loginForm')) {
            // Login has no sidebar or main content area yet.
            document.querySelector('link[rel="stylesheet"]').href = 'users.css';
            document.body.replaceChildren(...page.body.children);
            history.replaceState(null, '', url);
        } else {
            document.querySelector('#content').innerHTML = content.innerHTML;
            if (addToHistory) {
                history.pushState(null, '', url);
            }
        }
        document.title = page.title;
        // Notes use the contact ID from the new URL.
        loadNotes();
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
    if (form.matches('.loginForm')) {
        event.preventDefault();
        const button = form.querySelector('button');
        const error = form.querySelector('.error');
        button.disabled = true;
        try {
            const response = await fetch('login.php', {
                method: 'POST',
                headers: { 'Accept': 'application/json' },
                body: new FormData(form)
            });
            const result = await response.json();
            if (result.success) {
                await loadPage('dashboard.php', false);
            } else {
                error.textContent = result.message;
            }
        } catch (err) {
            error.textContent = 'Unable to log in. Please try again.';
        } finally {
            button.disabled = false;
        }
        return;
    }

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

function showContactUpdate(message, result) {
    if (!message.isConnected) return;
    showMessage(message, 'success', [result.message]);
    const timestamp = message.closest('#content').querySelector('#last-updated');
    timestamp.textContent = result.updated_at;
}

/* Assign Me */

document.addEventListener('click', async function (event) {
    const button = event.target.closest('#assign-contact');

    if(!button){
        return;
    }

    const message = document.querySelector('#assign-message');
    const contactId = new URLSearchParams(window.location.search).get('id');

    button.disabled = true;

    try {
        const formData = new FormData();
        formData.append('contact_id', contactId);

        const response = await fetch('assign_contact.php', {
            method: 'POST',
            headers: { 'Accept': 'application/json' },
            body: formData
        });

        const result = await response.json();

        if (result.success) {
            const assignedDetails = button.parentElement;
            assignedDetails.querySelectorAll('p')[1].textContent = result.name;

            showContactUpdate(message, result);
        } else {
            showMessage(message, 'error', [result.message]);
        }

    } catch (error) {
        showMessage(message, 'error', [
            'Something went wrong. Please try again.'
        ]);
    } finally {
        button.disabled = false;
    }
});

/* Update Contact Type */

document.addEventListener('change', async function (event) {
    const dropdown = event.target;

    if (!dropdown.matches('#contact-type')) {
        return;
    }

    const message = document.querySelector('#type-message');
    const contactId = new URLSearchParams(window.location.search).get('id');

    dropdown.disabled = true;

    try{
        const formData = new FormData();
        formData.append('contact_id', contactId);
        formData.append('type', dropdown.value);

        const response = await fetch('update_contact_type.php', {
            method: 'POST',
            headers: {'Accept': 'application/json'},
            body: formData
        });

        const result = await response.json();

        if (result.success) {
            showContactUpdate(message, result);
        } else {
            showMessage(message, 'error', [result.message]);
        }

    }catch (error) {
        showMessage(message, 'error', [
            'Something went wrong. Please try again.'
        ]);
    } finally {
        dropdown.disabled = false;
    }
});

/* Load Contact Notes */

async function loadNotes() {
    const notesList = document.querySelector('#notes-list');

    if (!notesList) {
        return;
    }

    const contactId = new URLSearchParams(window.location.search).get('id');

    try {
        const response = await fetch('get_notes.php?contact_id=' + contactId);
        const result = await response.json();

        if (result.success && result.notes.length > 0) {
            notesList.replaceChildren();

            result.notes.forEach(function(note) {
                const noteDiv = document.createElement('div');

                const comment = document.createElement('p');
                comment.textContent = note.comment;

                const author = document.createElement('p');
                author.textContent = 'Added by: ' + note.firstname + ' ' + note.lastname;

                const date = document.createElement('p');
                date.textContent = note.created_at;

                noteDiv.append(comment, author, date);
                notesList.appendChild(noteDiv);
            });

        } else {
            notesList.textContent = 'No notes have been added yet.';
        }

    } catch (error) {
        notesList.textContent = 'Unable to load notes.';
    }
}

document.addEventListener('DOMContentLoaded', loadNotes);

/* Add Contact Note */

document.addEventListener('submit', async function (event){
    const form = event.target;

    if (!form.matches('#add-note-form')) {
        return;
    }

    event.preventDefault();

    const message = document.querySelector('#note-message');
    const comment = document.querySelector('#note-comment');
    const contactId = new URLSearchParams(window.location.search).get('id');
    const button = form.querySelector('button[type="submit"]');

    button.disabled = true;

    try{
        const formData = new FormData();
        formData.append('contact_id', contactId);
        formData.append('comment', comment.value);

        const response = await fetch('add_note.php', {
            method: 'POST',
            headers: {'Accept': 'application/json'},
            body: formData
        });

        const result = await response.json();

        if (result.success) {
            form.reset();
            showContactUpdate(message, result);
            loadNotes();
        } else {
            showMessage(message, 'error', [result.message]);
        }

    } catch (error) {
        showMessage(message, 'error', [
            'Something went wrong. Please try again.'
        ]);
    } finally {
        button.disabled = false;
    }
});