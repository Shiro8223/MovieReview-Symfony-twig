import { Controller } from '@hotwired/stimulus';

/* Re-runs the faceted search as soon as a filter changes. Without JS the form still has a submit button. */
export default class extends Controller {
    submit() {
        clearTimeout(this.timer);
        // Small debounce so ticking several boxes quickly triggers one request.
        this.timer = setTimeout(() => this.element.requestSubmit(), 150);
    }
}
