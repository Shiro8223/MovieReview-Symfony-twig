import { Controller } from '@hotwired/stimulus';

/* Navbar search with a suggestions panel (ARIA 1.2 combobox + listbox pattern).
 *
 *  - Focus opens the panel: genre tags you can toggle (they become genres[] in the submitted search) and,
 *    once you type 2+ characters, matching films / directors / actors from the suggest endpoint.
 *  - Keyboard: Down/Up move through suggestions, Enter opens the highlighted one (or searches), Escape closes.
 *  - Result counts are announced in a polite live region; nothing here is needed for the plain form to work. */
export default class extends Controller {
    static targets = ['input', 'panel', 'tags', 'list', 'status'];
    static values = { url: String };

    connect() {
        this.options = [];
        this.active = -1;
        this.selectedGenres = new Set();
    }

    async open() {
        this.panelTarget.hidden = false;
        this.inputTarget.setAttribute('aria-expanded', 'true');
        if (!this.genresLoaded) {
            this.genresLoaded = true;
            const data = await this.fetch('');
            if (data) this.renderTags(data.genres);
        }
        if (this.inputTarget.value.trim().length >= 2) this.type();
    }

    close() {
        this.panelTarget.hidden = true;
        this.inputTarget.setAttribute('aria-expanded', 'false');
        this.inputTarget.removeAttribute('aria-activedescendant');
        this.active = -1;
    }

    focusOut(event) {
        // Close only when focus leaves the whole search widget (not when moving to a tag or option).
        if (!this.element.contains(event.relatedTarget)) this.close();
    }

    type() {
        clearTimeout(this.timer);
        this.timer = setTimeout(async () => {
            const q = this.inputTarget.value.trim();
            if (q.length < 2) {
                this.renderOptions([], 'Start typing a title or a name.');
                return;
            }
            const data = await this.fetch(q);
            if (!data) return;
            const options = [
                ...data.movies.map((m) => ({ ...m, kind: 'Film' })),
                ...data.people,
            ];
            this.renderOptions(options, `No matches for “${q}”. Press Enter to search anyway.`);
        }, 160);
    }

    navigate(event) {
        if (this.panelTarget.hidden && ['ArrowDown', 'ArrowUp'].includes(event.key)) this.open();
        if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
            event.preventDefault();
            if (!this.options.length) return;
            const delta = event.key === 'ArrowDown' ? 1 : -1;
            this.setActive((this.active + delta + this.options.length) % this.options.length);
        } else if (event.key === 'Enter' && this.active >= 0) {
            event.preventDefault();
            window.location.assign(this.options[this.active].url);
        }
    }

    toggleTag(event) {
        const button = event.currentTarget;
        const slug = button.dataset.slug;
        const on = button.getAttribute('aria-pressed') !== 'true';
        button.setAttribute('aria-pressed', on ? 'true' : 'false');
        if (on) {
            this.selectedGenres.add(slug);
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'genres[]';
            input.value = slug;
            input.dataset.genre = slug;
            this.element.append(input);
        } else {
            this.selectedGenres.delete(slug);
            this.element.querySelector(`input[data-genre="${CSS.escape(slug)}"]`)?.remove();
        }
        this.statusTarget.textContent = `${this.selectedGenres.size} genre${this.selectedGenres.size === 1 ? '' : 's'} selected`;
    }

    async fetch(q) {
        try {
            const response = await fetch(`${this.urlValue}?q=${encodeURIComponent(q)}`, { headers: { Accept: 'application/json' } });
            return response.ok ? await response.json() : null;
        } catch (e) {
            return null;
        }
    }

    renderTags(genres) {
        this.tagsTarget.replaceChildren(...genres.map((g) => {
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'tag-btn';
            b.textContent = g.name;
            b.dataset.slug = g.slug;
            b.setAttribute('aria-pressed', 'false');
            b.addEventListener('click', (e) => this.toggleTag(e));
            return b;
        }));
    }

    renderOptions(options, emptyText) {
        this.options = options;
        this.active = -1;
        this.inputTarget.removeAttribute('aria-activedescendant');
        if (!options.length) {
            const li = document.createElement('li');
            li.className = 'suggest-list__empty';
            li.setAttribute('role', 'presentation');
            li.textContent = emptyText;
            this.listTarget.replaceChildren(li);
            this.statusTarget.textContent = this.inputTarget.value.trim().length >= 2 ? 'No suggestions' : '';
            return;
        }
        this.listTarget.replaceChildren(...options.map((o, i) => {
            const li = document.createElement('li');
            li.id = `nav-suggest-${i}`;
            li.className = 'suggest-list__item';
            li.setAttribute('role', 'option');
            li.setAttribute('aria-selected', 'false');
            if (o.kind === 'Film') {
                const img = document.createElement(o.thumb ? 'img' : 'span');
                img.className = 'suggest-list__thumb';
                if (o.thumb) { img.src = o.thumb; img.alt = ''; }
                li.append(img);
            }
            const label = document.createElement('span');
            label.textContent = o.label;
            const kind = document.createElement('span');
            kind.className = 'suggest-list__kind';
            kind.textContent = o.kind;
            li.append(label, kind);
            li.addEventListener('mousedown', (e) => e.preventDefault()); // keep focus in the input
            li.addEventListener('click', () => window.location.assign(o.url));
            return li;
        }));
        this.statusTarget.textContent = `${options.length} suggestion${options.length === 1 ? '' : 's'} available. Use the arrow keys to choose.`;
    }

    setActive(index) {
        const items = this.listTarget.querySelectorAll('[role="option"]');
        items.forEach((el, i) => el.setAttribute('aria-selected', i === index ? 'true' : 'false'));
        this.active = index;
        this.inputTarget.setAttribute('aria-activedescendant', items[index].id);
        items[index].scrollIntoView({ block: 'nearest' });
    }
}
