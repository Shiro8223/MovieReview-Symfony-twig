import { Controller } from '@hotwired/stimulus';

/* Shows the image a user picked in a file input before they upload it. */
export default class extends Controller {
    static targets = ['output'];

    preview(event) {
        const [file] = event.target.files || [];
        if (!file || !file.type.startsWith('image/') || !this.hasOutputTarget) {
            return;
        }
        if (this.objectUrl) {
            URL.revokeObjectURL(this.objectUrl);
        }
        this.objectUrl = URL.createObjectURL(file);
        this.outputTarget.src = this.objectUrl;
        this.outputTarget.classList.remove('d-none');
    }

    disconnect() {
        if (this.objectUrl) {
            URL.revokeObjectURL(this.objectUrl);
        }
    }
}
