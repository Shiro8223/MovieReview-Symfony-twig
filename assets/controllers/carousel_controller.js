import { Controller } from '@hotwired/stimulus';

/* Looping spotlight carousel (WAI-ARIA APG "auto-rotating carousel" pattern, without a pause button by
 * design request; pausing is still possible by hovering or focusing it).
 *
 *  - Slides cross-fade (opacity transition in CSS). Hidden slides get aria-hidden + inert so screen readers
 *    and keyboard users only ever meet the visible one.
 *  - Edge buttons step backwards/forwards (wrapping round); they appear on hover or keyboard focus.
 *  - The active indicator fills up as a countdown to the next slide. Clicking an indicator shows that film
 *    and holds it for twice the normal cycle (the countdown slows down to show it), then rotation resumes.
 *  - Hover or focus inside pauses the countdown exactly where it is; leaving resumes it.
 *  - prefers-reduced-motion: no automatic rotation at all.
 *  - aria-live is "off" during automatic rotation and "polite" after a manual step. */
export default class extends Controller {
    static targets = ['slide', 'dot', 'controls', 'edge', 'viewport'];
    static values = { interval: { type: Number, default: 7000 } };

    connect() {
        if (this.slideTargets.length < 2) return;
        this.index = 0;
        this.held = false;
        this.auto = !window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        this.slideTargets.forEach((slide) => slide.removeAttribute('hidden'));
        this.controlsTarget.hidden = false;
        this.edgeTargets.forEach((edge) => { edge.hidden = false; });
        this.show(0, this.intervalValue);
    }

    disconnect() {
        clearTimeout(this.timer);
    }

    next() { this.manual(this.index + 1, this.intervalValue); }

    previous() { this.manual(this.index - 1, this.intervalValue); }

    /** Indicator click: show that slide and hold it for two full cycles. */
    goTo(event) { this.manual(Number(event.params.index), this.intervalValue * 2); }

    hold() {
        if (this.held) return;
        this.held = true;
        this.element.classList.add('is-held');
        if (this.timer) {
            clearTimeout(this.timer);
            this.timer = null;
            this.remaining -= performance.now() - this.started;
        }
    }

    release(event) {
        if (event && event.type === 'focusout' && this.element.contains(event.relatedTarget)) return;
        this.held = false;
        this.element.classList.remove('is-held');
        this.start(this.remaining);
    }

    manual(index, duration) {
        this.viewportTarget.setAttribute('aria-live', 'polite');
        this.show(index, duration);
    }

    show(index, duration) {
        const count = this.slideTargets.length;
        this.index = (index + count) % count;

        this.slideTargets.forEach((slide, i) => {
            const active = i === this.index;
            slide.classList.toggle('is-active', active);
            slide.setAttribute('aria-hidden', active ? 'false' : 'true');
            slide.inert = !active;
        });
        this.dotTargets.forEach((dot, i) => {
            if (i === this.index) {
                dot.setAttribute('aria-current', 'true');
                dot.style.setProperty('--dur', `${duration}ms`);
                // Restart the countdown fill animation on the newly active indicator.
                const fill = dot.querySelector('.spot-ind__fill');
                fill.style.animation = 'none';
                void fill.offsetWidth;
                fill.style.animation = '';
            } else {
                dot.removeAttribute('aria-current');
            }
        });

        this.remaining = duration;
        if (!this.held) this.start(duration);
    }

    start(delay) {
        clearTimeout(this.timer);
        this.timer = null;
        if (!this.auto) return;
        this.started = performance.now();
        this.timer = setTimeout(() => {
            this.viewportTarget.setAttribute('aria-live', 'off');
            this.show(this.index + 1, this.intervalValue);
        }, Math.max(0, delay));
    }
}
