/*
 * Main JavaScript entrypoint, loaded through AssetMapper's importmap.
 */
import './stimulus_bootstrap.js';
import 'bootstrap/dist/css/bootstrap.min.css';
import './styles/app.css';
import * as bootstrap from 'bootstrap';

// Enable Bootstrap tooltips declared with data-bs-toggle="tooltip".
document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => new bootstrap.Tooltip(el));

// Skeleton loading: posters pulse as flat grey blocks until their image has arrived (or failed).
// 'load'/'error' do not bubble, so listen in the capture phase; images already cached are marked at once.
const markLoaded = (img) => img.classList.add('is-loaded');
document.addEventListener('load', (e) => { if (e.target instanceof HTMLImageElement) markLoaded(e.target); }, true);
document.addEventListener('error', (e) => { if (e.target instanceof HTMLImageElement) markLoaded(e.target); }, true);
document.querySelectorAll('img.poster').forEach((img) => { if (img.complete) markLoaded(img); });
