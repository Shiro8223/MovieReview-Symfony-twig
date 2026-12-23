import { Controller } from '@hotwired/stimulus';

/* Site colour: "system" (default: follows the operating system), "light" or "dark".
 *
 * Two UIs share this controller: the System/Light/Dark options in a member's profile menu (targets "option")
 * and the one-click light/dark toggle in the navbar for visitors (target "toggle").
 *
 * Storage follows the cookie choice: with "Accept all" the colour is remembered on this device
 * (localStorage); otherwise it lasts only for this visit (sessionStorage). The initial colour is applied
 * by an inline script in base.html.twig before first paint. Instances stay in sync via 'theme:changed'. */
const KEY = 'theme';
const media = window.matchMedia('(prefers-color-scheme: dark)');

const consentAll = () => /(?:^|;\s*)cc_consent=all(?:;|$)/.test(document.cookie);

function read() {
    try {
        const v = localStorage.getItem(KEY) || sessionStorage.getItem(KEY);
        return v === 'light' || v === 'dark' ? v : 'system';
    } catch (e) {
        return 'system';
    }
}

function write(mode) {
    try {
        localStorage.removeItem(KEY);
        sessionStorage.removeItem(KEY);
        if (mode !== 'system') (consentAll() ? localStorage : sessionStorage).setItem(KEY, mode);
    } catch (e) {
        // Storage blocked (private mode): the choice still applies to this page.
    }
}

const resolved = (mode) => (mode === 'system' ? (media.matches ? 'dark' : 'light') : mode);
const apply = (mode) => document.documentElement.setAttribute('data-bs-theme', resolved(mode));

export default class extends Controller {
    static targets = ['option', 'toggle'];

    connect() {
        this.onChange = () => this.render();
        this.onSystem = () => { if (read() === 'system') { apply('system'); this.render(); } };
        this.onConsent = () => write(read()); // re-store under the new consent rules
        document.addEventListener('theme:changed', this.onChange);
        document.addEventListener('consent:changed', this.onConsent);
        media.addEventListener('change', this.onSystem);
        this.render();
    }

    disconnect() {
        document.removeEventListener('theme:changed', this.onChange);
        document.removeEventListener('consent:changed', this.onConsent);
        media.removeEventListener('change', this.onSystem);
    }

    choose(event) {
        this.set(event.params.mode);
    }

    toggle() {
        this.set(resolved(read()) === 'dark' ? 'light' : 'dark');
    }

    set(mode) {
        write(mode);
        apply(mode);
        document.dispatchEvent(new CustomEvent('theme:changed', { detail: { mode } }));
    }

    render() {
        const mode = read();
        this.optionTargets.forEach((o) => o.setAttribute('aria-checked', o.dataset.themeModeParam === mode ? 'true' : 'false'));
        this.toggleTargets.forEach((t) => {
            const dark = resolved(mode) === 'dark';
            t.setAttribute('aria-pressed', dark ? 'true' : 'false');
            t.querySelector('[data-icon]').textContent = dark ? '☀' : '☾';
            t.title = dark ? 'Switch to light mode' : 'Switch to dark mode';
        });
    }
}
