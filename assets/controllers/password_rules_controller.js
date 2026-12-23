import { Controller } from '@hotwired/stimulus';

/* Ticks off the password rules as the member types (WCAG 3.3.2 labels/instructions, 3.3.4 error prevention).
 * The rules mirror the server-side constraints in RegistrationFormType; the server remains the authority.
 * Each rule shows a symbol change (○ → ✓) and a text change for screen readers, not just a colour change. */
const TESTS = {
    length: (v) => v.length >= 9,
    letter: (v) => /[A-Za-z]/.test(v),
    digit: (v) => /[0-9]/.test(v),
    special: (v) => /[^A-Za-z0-9]/.test(v),
};

export default class extends Controller {
    static targets = ['input', 'rule'];

    connect() {
        this.check();
    }

    check() {
        const value = this.inputTarget.value;
        this.ruleTargets.forEach((rule) => {
            const met = TESTS[rule.dataset.test](value);
            rule.classList.toggle('is-met', met);
            rule.querySelector('.pw-rules__icon').textContent = met ? '✓' : '○';
            rule.querySelector('[data-state]').textContent = met ? ' (met)' : ' (not met yet)';
        });
    }
}
