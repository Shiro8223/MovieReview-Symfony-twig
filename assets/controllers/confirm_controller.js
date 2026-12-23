import { Controller } from '@hotwired/stimulus';

/* Confirms destructive form submissions (delete review / director review / movie) in the site's own dialog
 * instead of the browser's confirm() box.
 *
 * Built on the native <dialog> element opened with showModal(): the browser traps focus inside it, Escape
 * cancels, the page behind is inert, and focus returns to the delete button afterwards. Focus starts on
 * "Cancel" so a stray Enter never deletes anything. Without JavaScript the form simply submits. */
let dialog = null;

function getDialog() {
    if (dialog) return dialog;
    dialog = document.createElement('dialog');
    dialog.className = 'confirm-dialog';
    dialog.setAttribute('aria-labelledby', 'confirm-dialog-title');
    dialog.setAttribute('aria-describedby', 'confirm-dialog-message');
    dialog.innerHTML = `
        <form method="dialog">
            <h2 class="h5 mb-2" id="confirm-dialog-title">Are you sure?</h2>
            <p class="mb-3" id="confirm-dialog-message"></p>
            <div class="d-flex justify-content-end gap-2">
                <button type="submit" value="cancel" class="btn btn-quiet" data-cancel>Cancel</button>
                <button type="submit" value="confirm" class="btn btn-danger" data-confirm>Delete</button>
            </div>
        </form>`;
    document.body.append(dialog);
    return dialog;
}

export default class extends Controller {
    static values = {
        message: { type: String, default: 'This cannot be undone.' },
        title: { type: String, default: 'Delete permanently?' },
        button: { type: String, default: 'Delete' },
    };

    ask(event) {
        if (this.confirmed) return; // second pass: the user said yes
        event.preventDefault();
        const d = getDialog();
        d.querySelector('#confirm-dialog-title').textContent = this.titleValue;
        d.querySelector('#confirm-dialog-message').textContent = this.messageValue;
        d.querySelector('[data-confirm]').textContent = this.buttonValue;
        d.returnValue = '';
        d.addEventListener('close', () => {
            if (d.returnValue === 'confirm') {
                this.confirmed = true;
                this.element.requestSubmit();
            }
        }, { once: true });
        d.showModal();
        d.querySelector('[data-cancel]').focus();
    }
}
