import { Controller } from '@hotwired/stimulus';

/* Cookie banner, pinned to the bottom of the viewport (position: fixed).
 *
 *  - While it is visible, its real height is published as --cookie-h so the page gets matching bottom
 *    padding: the footer and any focused element can always scroll clear of it (WCAG 2.4.11).
 *  - A choice records the cc_consent cookie (same format as CookieConsentController) without a reload,
 *    removes the banner and tells the theme controller (site colour storage depends on consent).
 *  - The buttons are ordinary submit buttons, so without JavaScript the form POSTs to /cookies/consent. */
export default class extends Controller {
    connect() {
        this.measure = () => document.documentElement.style.setProperty('--cookie-h', `${this.element.offsetHeight}px`);
        this.measure();
        this.observer = new ResizeObserver(this.measure);
        this.observer.observe(this.element);
    }

    disconnect() {
        this.observer?.disconnect();
        document.documentElement.style.removeProperty('--cookie-h');
    }

    choose(event) {
        const choice = event.submitter?.value;
        if (!choice) return;
        event.preventDefault();

        const secure = window.location.protocol === 'https:' ? '; Secure' : '';
        document.cookie = `cc_consent=${choice}; Max-Age=${180 * 24 * 3600}; Path=/; SameSite=Lax${secure}`;
        document.dispatchEvent(new CustomEvent('consent:changed', { detail: { choice } }));

        // Move focus somewhere sensible before the banner (which may hold focus) disappears.
        document.getElementById('main')?.focus({ preventScroll: true });
        this.element.remove();
    }
}
