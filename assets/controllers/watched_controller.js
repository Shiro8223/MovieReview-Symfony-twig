import { Controller } from '@hotwired/stimulus';

/* "Mark as watched" toggle on a film page. Without JavaScript the form POSTs and redirects back;
 * with it, the same request is sent with fetch() and the button flips in place (aria-pressed, icon and
 * text all change, so the state is never shown by colour alone). */
export default class extends Controller {
    static targets = ['button', 'icon', 'label'];

    async toggle(event) {
        event.preventDefault();
        this.buttonTarget.disabled = true;
        try {
            const response = await fetch(this.element.action, {
                method: 'POST',
                body: new FormData(this.element),
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!response.ok) throw new Error(`HTTP ${response.status}`);
            const { watched } = await response.json();
            this.buttonTarget.setAttribute('aria-pressed', watched ? 'true' : 'false');
            this.iconTarget.textContent = watched ? '✓' : '+';
            this.labelTarget.textContent = watched ? 'Watched' : 'Mark as watched';
        } catch (e) {
            this.element.submit();
        } finally {
            this.buttonTarget.disabled = false;
        }
    }
}
