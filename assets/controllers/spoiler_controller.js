import { Controller } from '@hotwired/stimulus';

/* Spoiler reviews are blurred (CSS) until the reader explicitly reveals them. */
export default class extends Controller {
    static targets = ['content', 'button'];

    reveal() {
        this.element.classList.add('spoiler--revealed');
        this.buttonTarget.remove();
        this.contentTarget.focus?.();
    }
}
