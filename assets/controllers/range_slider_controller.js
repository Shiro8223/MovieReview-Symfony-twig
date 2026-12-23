import { Controller } from '@hotwired/stimulus';

/* Two-handle range slider built from two native <input type="range"> on one track (keyboard and
 * screen-reader support come from the browser).
 *
 *  - Both handles start at 0, which means "no filter". The RIGHT handle sits on top at that point, so the
 *    first drag always moves it; afterwards the left handle can be raised up to it.
 *  - The band between the handles is shaded (CSS variables --lo / --hi), and histogram bars inside the band
 *    are highlighted, so the selection is visible as a shape and a label, not only as a colour.
 *  - aria-valuetext gives screen readers "1 hour 30 minutes" instead of "90". */
export default class extends Controller {
    static targets = ['min', 'max', 'track', 'output', 'bar'];
    static values = { max: Number, step: Number };

    connect() {
        this.update();
    }

    update(event) {
        let min = Number(this.minTarget.value);
        let max = Number(this.maxTarget.value);

        // Keep min <= max: the handle being dragged stops at the other one.
        if (min > max) {
            if (event && event.target === this.minTarget) {
                min = max;
                this.minTarget.value = String(min);
            } else {
                max = min;
                this.maxTarget.value = String(max);
            }
        }

        // When both handles meet at the far right, lift the left one so it can be dragged back down.
        this.minTarget.style.zIndex = min === max && max >= this.maxValue ? '3' : '1';

        const active = max > 0 && !(min === 0 && max === this.maxValue);
        const lo = active ? (min / this.maxValue) * 100 : 0;
        const hi = active ? (max / this.maxValue) * 100 : 0;
        this.trackTarget.style.setProperty('--lo', `${lo}%`);
        this.trackTarget.style.setProperty('--hi', `${hi}%`);

        this.barTargets.forEach((bar) => {
            const start = Number(bar.dataset.start);
            bar.classList.toggle('is-in', active && start + this.stepValue > min && start < max);
        });

        this.minTarget.setAttribute('aria-valuetext', this.spoken(min, false));
        this.maxTarget.setAttribute('aria-valuetext', max === 0 ? 'not set' : this.spoken(max, true));
        if (this.hasOutputTarget) {
            this.outputTarget.textContent = active
                ? (max >= this.maxValue ? `${this.short(min)} and longer` : `${this.short(min)} to ${this.short(max)}`)
                : 'Any length. Drag the right handle first.';
        }
    }

    short(minutes) {
        const h = Math.floor(minutes / 60);
        const m = minutes % 60;
        if (h === 0) return `${m}m`;
        return m === 0 ? `${h}h` : `${h}h ${String(m).padStart(2, '0')}m`;
    }

    spoken(minutes, isUpper) {
        const h = Math.floor(minutes / 60);
        const m = minutes % 60;
        const parts = [];
        if (h) parts.push(`${h} hour${h === 1 ? '' : 's'}`);
        if (m || !h) parts.push(`${m} minutes`);
        const text = parts.join(' ');
        return isUpper && minutes >= this.maxValue ? `${text} or longer` : text;
    }
}
