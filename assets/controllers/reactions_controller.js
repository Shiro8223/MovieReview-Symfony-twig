import { Controller } from '@hotwired/stimulus';

/* Progressive enhancement for the reaction bar under a review.
 *
 * Without JavaScript the bar is one <form> with a submit button per reaction type (name="type"),
 * so a click performs a normal POST + redirect. With JavaScript the same submit is sent with fetch(),
 * and the JSON reply ({mine, counts, total}) updates every button in place. */
export default class extends Controller {
    static targets = ['button'];
    static values = { mine: String };

    async submit(event) {
        event.preventDefault();
        const submitter = event.submitter;
        if (!submitter || !submitter.value) {
            return;
        }

        const body = new FormData(this.element);
        body.set('type', submitter.value);
        this.setBusy(true);
        try {
            const response = await fetch(this.element.action, {
                method: 'POST',
                body,
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }
            const data = await response.json();
            this.mineValue = data.mine ?? '';
            this.buttonTargets.forEach((button) => {
                const count = data.counts[button.value] ?? 0;
                button.querySelector('[data-count]').textContent = count;
                button.dataset.count = count;
            });
        } catch (e) {
            // Fall back to the classic form post, keeping the clicked type.
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'type';
            input.value = submitter.value;
            this.element.append(input);
            this.element.submit();
        } finally {
            this.setBusy(false);
        }
    }

    mineValueChanged() {
        this.buttonTargets.forEach((button) => {
            button.setAttribute('aria-pressed', button.value === this.mineValue ? 'true' : 'false');
        });
    }

    setBusy(busy) {
        this.buttonTargets.forEach((button) => { button.disabled = busy; });
    }
}
