import { stagger, countUp, pageEnter } from './motion';

/**
 * ZazaOGB admin panel: no full page refreshes.
 *
 * - Links between admin pages open with Livewire (wire:navigate), keeping the sidebar in place.
 * - Forms (save, delete, switch plugins on/off, uploads) are sent in the background and only the
 *   page content is swapped, so success messages and validation errors still show.
 * - A thin yellow bar at the top shows something is loading.
 *
 * Anything unusual (logging out, files to download, a session that expired, a server error)
 * falls back to a normal page load, so nothing can get stuck.
 */

const ADMIN_PATHS = /^\/(admin|dashboard|settings)(\/|$)/;

/* ---------- Progress bar ---------- */
let bar;
function progress(start) {
    if (!bar) {
        bar = document.createElement('div');
        bar.id = 'admin-progress';
        document.documentElement.appendChild(bar);
    }
    bar.classList.toggle('is-loading', start);
    if (!start) {
        bar.classList.add('is-done');
        setTimeout(() => bar.classList.remove('is-done'), 350);
    }
}

/* ---------- Links ---------- */
document.addEventListener('click', (event) => {
    if (!window.Livewire?.navigate || event.defaultPrevented || event.button !== 0) return;
    if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;

    const link = event.target.closest('a[href]');
    if (!link || link.target || link.hasAttribute('download') || link.hasAttribute('wire:navigate') || 'noNavigate' in link.dataset) return;

    const url = new URL(link.href, location.href);
    if (url.origin !== location.origin || !ADMIN_PATHS.test(url.pathname)) return;
    if (url.pathname === location.pathname && url.search === location.search && url.hash) return;

    event.preventDefault();
    window.Livewire.navigate(url.href);
});

/* ---------- SweetAlert dialogs and toasts ---------- */
const ICONS = {
    trash: '<path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>',
    question: '<path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z"/>',
    check: '<path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>',
};
const svg = (name, size = 20, stroke = 1.8) =>
    `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="${stroke}" stroke="currentColor" width="${size}" height="${size}" aria-hidden="true">${ICONS[name]}</svg>`;
const esc = (text) => String(text).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c]);

function isDelete(form) {
    const method = form.querySelector('input[name="_method"]')?.value || form.getAttribute('method') || '';
    return method.toUpperCase() === 'DELETE';
}

async function confirmAction(form) {
    const danger = isDelete(form);
    const title = form.dataset.confirmTitle || (danger ? 'Delete this item?' : 'Are you sure?');
    const text = form.dataset.confirm || (danger ? 'This item will be deleted.' : 'Please confirm to continue.');
    const okText = form.dataset.confirmButton || (danger ? 'Delete' : 'Continue');
    if (!window.Swal) return window.confirm(`${title}\n\n${text}`);

    const result = await window.Swal.fire({
        html: `
            <div class="zz-dialog">
                <span class="zz-dialog__icon ${danger ? 'is-danger' : 'is-brand'}">${svg(danger ? 'trash' : 'question', 26)}</span>
                <h2 class="zz-dialog__title">${esc(title)}</h2>
                <p class="zz-dialog__text">${esc(text)}</p>
            </div>`,
        showCancelButton: true,
        confirmButtonText: `${danger ? svg('trash', 17, 2) : svg('check', 17, 2.2)}<span>${esc(okText)}</span>`,
        cancelButtonText: 'Cancel',
        reverseButtons: true,
        focusCancel: danger,
        buttonsStyling: false,
        width: 440,
        padding: 0,
        customClass: {
            popup: 'zz-popup',
            htmlContainer: 'zz-html',
            actions: 'zz-actions',
            confirmButton: `zz-btn ${danger ? 'zz-btn--danger' : 'zz-btn--brand'}`,
            cancelButton: 'zz-btn zz-btn--ghost',
        },
    });
    return result.isConfirmed;
}

function toast(message, type = 'success') {
    if (!message) return;
    if (!window.Swal) return false;
    const ok = type === 'success';
    window.Swal.fire({
        toast: true,
        position: 'top-end',
        html: `<div class="zz-toast__body"><span class="zz-toast__icon ${ok ? 'is-ok' : 'is-bad'}">${svg(ok ? 'check' : 'question', 16, 2.4)}</span><span>${esc(message)}</span></div>`,
        showConfirmButton: false,
        showCloseButton: true,
        timer: 4500,
        timerProgressBar: true,
        customClass: { popup: 'zz-toast', htmlContainer: 'zz-toast__html', closeButton: 'zz-toast__close', timerProgressBar: 'zz-toast__bar' },
    });
    return true;
}

// Turn the green "saved" message into a toast in the corner.
function showFlash() {
    const ok = document.querySelector('main [data-flash]');
    if (ok && toast(ok.dataset.flash, 'success')) ok.remove();
    const bad = document.querySelector('main [data-flash-error]');
    if (bad && bad.dataset.flashError && toast(bad.dataset.flashError, 'error')) bad.dataset.flashError = '';
}
function whenSwalReady(fn, tries = 0) {
    if (window.Swal || tries > 40) return fn();
    setTimeout(() => whenSwalReady(fn, tries + 1), 50);
}
/* ---------- Rich text editor (Quill 2) for textareas with data-editor ---------- */
const QUILL_VERSION = '2.0.3';
let quillLoading;
function loadQuill() {
    if (window.Quill) return Promise.resolve(window.Quill);
    if (quillLoading) return quillLoading;
    quillLoading = new Promise((resolve, reject) => {
        const css = document.createElement('link');
        css.rel = 'stylesheet';
        css.href = `https://cdn.jsdelivr.net/npm/quill@${QUILL_VERSION}/dist/quill.snow.css`;
        document.head.appendChild(css);
        const js = document.createElement('script');
        js.src = `https://cdn.jsdelivr.net/npm/quill@${QUILL_VERSION}/dist/quill.js`;
        js.onload = () => resolve(window.Quill);
        js.onerror = () => { quillLoading = null; reject(new Error('Editor could not load')); };
        document.head.appendChild(js);
    });
    return quillLoading;
}

const escapeHtml = (t) => t.replace(/[&<>]/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;' })[c]);
function textToHtml(text) {
    if (/<(p|h[1-6]|ul|ol|li|strong|em|br|blockquote|a)\b/i.test(text)) return text;
    return text.split(/\r?\n\s*\r?\n/).map((p) => p.trim()).filter(Boolean)
        .map((p) => `<p>${escapeHtml(p).replace(/\r?\n/g, '<br>')}</p>`).join('');
}

function initEditors() {
    const areas = [...document.querySelectorAll('textarea[data-editor]:not([data-editor-ready])')];
    if (!areas.length) return;
    loadQuill().then((Quill) => areas.forEach((area) => {
        if (area.dataset.editorReady || !area.isConnected) return;
        area.dataset.editorReady = '1';

        const shell = document.createElement('div');
        shell.className = 'zz-editor';
        const holder = document.createElement('div');
        const footer = document.createElement('div');
        footer.className = 'zz-editor__footer';
        shell.append(holder, footer);
        area.insertAdjacentElement('afterend', shell);
        area.hidden = true;

        const quill = new Quill(holder, {
            theme: 'snow',
            placeholder: area.getAttribute('placeholder') || 'Start writing...',
            modules: {
                toolbar: [
                    [{ header: [2, 3, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ list: 'ordered' }, { list: 'bullet' }],
                    ['blockquote', 'link'],
                    [{ align: [] }],
                    ['clean'],
                ],
                history: { delay: 800, maxStack: 200, userOnly: true },
            },
        });
        quill.root.style.minHeight = `${area.dataset.editorHeight || 260}px`;
        if (area.value.trim()) quill.clipboard.dangerouslyPasteHTML(textToHtml(area.value), 'silent');
        quill.history.clear();

        const sync = () => {
            const empty = quill.getText().trim() === '';
            area.value = empty ? '' : quill.root.innerHTML;
            const words = empty ? 0 : quill.getText().trim().split(/\s+/).length;
            footer.textContent = `${words} ${words === 1 ? 'word' : 'words'} · about ${Math.max(1, Math.round(words / 200))} min read`;
        };
        quill.on('text-change', sync);
        quill.on('selection-change', (range) => shell.classList.toggle('is-focused', !!range));
        sync();
    })).catch(() => {
        // No internet for the editor: the plain text box still works.
        areas.forEach((a) => { a.hidden = false; });
    });
}
document.addEventListener('DOMContentLoaded', initEditors);
document.addEventListener('livewire:navigated', initEditors);

/* ---------- Motion: cards and rows rise in, numbers count up ---------- */
function adminMotion() {
    const main = document.querySelector('main');
    if (!main || main.dataset.motion) return;
    main.dataset.motion = '1';
    const items = [
        ...main.querySelectorAll('.adm-card, [role="alert"]'),
        ...[...main.querySelectorAll('tbody > tr, ul.divide-y > li')].slice(0, 14),
    ].filter((el) => el.offsetParent !== null);
    items.sort((a, b) => (a.compareDocumentPosition(b) & Node.DOCUMENT_POSITION_FOLLOWING ? -1 : 1));
    stagger(items.slice(0, 40), 40, 700);
    main.querySelectorAll('.adm-card .text-3xl, .adm-card .text-2xl').forEach((el) => countUp(el, 1100));
}
document.addEventListener('DOMContentLoaded', adminMotion);
document.addEventListener('livewire:navigated', () => {
    pageEnter(document.querySelector('main'));
    adminMotion();
});

document.addEventListener('DOMContentLoaded', () => whenSwalReady(showFlash));
document.addEventListener('livewire:navigated', () => whenSwalReady(showFlash));

/* ---------- Instant on/off switches ---------- */
function flipSwitch(form) {
    const sw = form.querySelector('[role="switch"]');
    if (!sw) return;
    const on = sw.getAttribute('aria-checked') !== 'true';
    sw.setAttribute('aria-checked', on ? 'true' : 'false');
    sw.classList.toggle('bg-brand-400', on);
    sw.classList.toggle('bg-slate-300', !on);
    const knob = sw.querySelector('span:not(.sr-only)');
    knob?.classList.toggle('left-6', on);
    knob?.classList.toggle('left-1', !on);
}

async function instantToggle(form) {
    if (form.dataset.busy) return;
    form.dataset.busy = '1';
    const card = form.closest('[data-plugin-card]');
    flipSwitch(form);
    try {
        const response = await fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            credentials: 'same-origin',
            headers: { Accept: 'text/html' },
        });
        if (!response.ok) throw new Error('save failed');
        const next = new DOMParser().parseFromString(await response.text(), 'text/html');
        const fresh = card?.id ? next.getElementById(card.id) : null;
        if (fresh && card) {
            // Keep the card where it is; just update its look (Alpine picks up the new markup).
            card.replaceWith(fresh);
        }
        const flash = next.querySelector('main [data-flash]')?.dataset.flash;
        whenSwalReady(() => toast(flash || 'Saved.', 'success'));
    } catch (e) {
        flipSwitch(form); // put the switch back
        whenSwalReady(() => toast('Could not save. Please try again.', 'error'));
    } finally {
        delete form.dataset.busy;
    }
}

/* ---------- Forms ---------- */
document.addEventListener('submit', async (event) => {
    const form = event.target;
    if (!(form instanceof HTMLFormElement) || event.defaultPrevented) return;

    // Ask first (nice SweetAlert dialog) before deleting anything.
    if ((form.dataset.confirm || isDelete(form)) && form.dataset.confirmed !== '1') {
        event.preventDefault();
        const submitter = event.submitter;
        if (await confirmAction(form)) {
            form.dataset.confirmed = '1';
            submitter && submitter.form === form ? form.requestSubmit(submitter) : form.requestSubmit();
        }
        return;
    }
    delete form.dataset.confirmed;
    if (form.hasAttribute('wire:submit') || form.target || 'fullReload' in form.dataset) return;

    // On/off switches (plugins): flip instantly, save in the background, refresh only that card.
    if ('instant' in form.dataset) {
        event.preventDefault();
        instantToggle(form);
        return;
    }

    const action = new URL(form.getAttribute('action') || location.href, location.href);
    if (action.origin !== location.origin || /\/logout$/.test(action.pathname)) return;

    const method = (form.getAttribute('method') || 'GET').toUpperCase();

    // Search and other GET forms: just open the result page with Livewire.
    if (method === 'GET') {
        if (!window.Livewire?.navigate) return;
        event.preventDefault();
        action.search = new URLSearchParams(new FormData(form)).toString();
        window.Livewire.navigate(action.href);
        return;
    }

    event.preventDefault();
    const submitter = event.submitter;
    const buttons = [...form.querySelectorAll('button[type="submit"], button:not([type])')];
    if (submitter && !buttons.includes(submitter)) buttons.push(submitter);
    buttons.forEach((b) => b.setAttribute('disabled', ''));
    progress(true);

    try {
        const body = new FormData(form);
        if (submitter?.name) body.append(submitter.name, submitter.value);

        const response = await fetch(action.href, {
            method: 'POST',
            body,
            credentials: 'same-origin',
            headers: { Accept: 'text/html' },
        });

        const finalUrl = new URL(response.url);
        const type = response.headers.get('content-type') || '';
        if (!response.ok || !type.includes('text/html') || !ADMIN_PATHS.test(finalUrl.pathname)) {
            throw new Error('fallback');
        }

        const html = await response.text();
        const next = new DOMParser().parseFromString(html, 'text/html');
        const nextMain = next.querySelector('main');
        const main = document.querySelector('main');
        if (!nextMain || !main) throw new Error('fallback');

        // Swap the page content, the header (unread count) and the sidebar (badges, active page).
        main.replaceWith(nextMain);
        const swap = (selector) => {
            const now = document.querySelector(selector);
            const fresh = next.querySelector(selector);
            if (now && fresh) now.replaceWith(fresh);
        };
        swap('[data-admin-header]');
        swap('[data-admin-nav]');
        document.title = next.title;
        showFlash();
        initEditors();
        pageEnter(nextMain);
        adminMotion();

        if (finalUrl.href !== location.href) {
            history.pushState({}, '', finalUrl.href);
            window.scrollTo({ top: 0 });
        } else {
            const notice = document.querySelector('main [role="alert"]');
            if (notice) notice.scrollIntoView({ block: 'center', behavior: 'smooth' });
        }
    } catch (error) {
        // Let the browser do it the normal way.
        HTMLFormElement.prototype.submit.call(form);
        return;
    } finally {
        progress(false);
        buttons.forEach((b) => b.isConnected && b.removeAttribute('disabled'));
    }
});

// Pages added with history.pushState above: load them properly on Back/Forward.
window.addEventListener('popstate', (event) => {
    if (!event.state || !Object.keys(event.state).length) location.reload();
});
