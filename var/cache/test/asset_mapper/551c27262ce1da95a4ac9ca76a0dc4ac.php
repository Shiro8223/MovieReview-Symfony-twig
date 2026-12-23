O:41:"Symfony\Component\AssetMapper\MappedAsset":12:{s:10:"sourcePath";s:59:"C:\Users\Elven\Downloads\MovieReviews\assets\styles\app.css";s:10:"publicPath";s:30:"/assets/styles/app-UMlGbyl.css";s:23:"publicPathWithoutDigest";s:22:"/assets/styles/app.css";s:15:"publicExtension";s:3:"css";s:7:"content";s:41919:"/* CineCritique theme: layered on Bootstrap 5.3 CSS variables, so light/dark mode come for free.
 *
 * Design language: warm charcoal + cinema red, square edges, borderless surfaces (separation comes from
 * background tone, not lines), IBM Plex type.
 *
 * Accessibility (WCAG 2.2 AA), measured with the contrast formula in .tools/session_scripts:
 *   body text 16.4:1, muted text 6.6:1, red links 6.3-6.9:1, white on red buttons 6.2:1, dark-mode rose links 7.7-8.4:1;
 *   non-text (empty stars, input borders, slider track) 3.7:1 or more. State is never shown by colour alone:
 *   selected pills get a tick, pressed reactions get weight + an underline bar, the active nav link is underlined,
 *   the runtime band is shaded AND labelled. Focus rings are 3px, high contrast, on every interactive element. */

/* ---------- fonts (self-hosted, SIL Open Font License: see assets/fonts/OFL.txt) ---------- */
@font-face { font-family: 'IBM Plex Sans'; font-style: normal; font-weight: 400; font-display: swap; src: url("../fonts/ibm-plex-sans-latin-400-normal-dCzU-sz.woff2") format('woff2'); }
@font-face { font-family: 'IBM Plex Sans'; font-style: italic; font-weight: 400; font-display: swap; src: url("../fonts/ibm-plex-sans-latin-400-italic-eMjXh-T.woff2") format('woff2'); }
@font-face { font-family: 'IBM Plex Sans'; font-style: normal; font-weight: 500; font-display: swap; src: url("../fonts/ibm-plex-sans-latin-500-normal-mSIWrNY.woff2") format('woff2'); }
@font-face { font-family: 'IBM Plex Sans'; font-style: normal; font-weight: 600; font-display: swap; src: url("../fonts/ibm-plex-sans-latin-600-normal-pA5FLX3.woff2") format('woff2'); }
@font-face { font-family: 'IBM Plex Sans'; font-style: normal; font-weight: 700; font-display: swap; src: url("../fonts/ibm-plex-sans-latin-700-normal-zdWo2v5.woff2") format('woff2'); }
@font-face { font-family: 'IBM Plex Mono'; font-style: normal; font-weight: 400; font-display: swap; src: url("../fonts/ibm-plex-mono-latin-400-normal-78NWkmx.woff2") format('woff2'); }
@font-face { font-family: 'IBM Plex Mono'; font-style: normal; font-weight: 500; font-display: swap; src: url("../fonts/ibm-plex-mono-latin-500-normal-QJNNIVc.woff2") format('woff2'); }
@font-face { font-family: 'IBM Plex Mono'; font-style: normal; font-weight: 600; font-display: swap; src: url("../fonts/ibm-plex-mono-latin-600-normal-uhfYm1a.woff2") format('woff2'); }

:root {
    --cc-ink: #1c1416;            /* warm charcoal with a red undertone (nav, footer, hero) */
    --cc-ink-2: #2a1a1e;
    --cc-red: #c1121f;            /* brand red: buttons, fills (white text on it 6.2:1) */
    --cc-red-hover: #9b0e19;
    --cc-red-text: #b3122e;       /* red used as text/links on light surfaces (6.3:1+) */
    --cc-rose: #ff8a98;           /* red used as text on dark surfaces (8:1+) */
    --cc-tint: #fbe9eb;           /* faint red wash for selected/hover states */
    --cc-surface: #ffffff;
    --cc-surface-2: #f1eaeb;      /* recessed areas: pills, chips, tracks */
    --cc-control-border: #8c8285; /* 3.7:1 against white: form controls stay perceivable */
    --cc-skeleton: #e4dcdd;
    --cc-skeleton-text: #6f6567;
    --cc-focus: #1c1517;
    --cc-on-ink-focus: #ffffff;

    --bs-body-bg: #f7f4f4;
    --bs-body-color: #1c1517;
    --bs-secondary-color: #5f5557;
    --bs-link-color-rgb: 179, 18, 46;
    --bs-link-hover-color-rgb: 155, 14, 25;
    --bs-body-font-family: 'IBM Plex Sans', system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
    --bs-font-monospace: 'IBM Plex Mono', SFMono-Regular, Menlo, Consolas, monospace;
    --bs-primary: var(--cc-red);
    --bs-primary-rgb: 193, 18, 31;

    --awd-radius: 0;
    --awd-star-on: #c1121f;
    --awd-star-off: #8c8285;
    --awd-bar-track: #e4dcdd;
    --awd-bar-fill: #c1121f;

    /* Square edges everywhere: every Bootstrap component reads its radius from these variables. */
    --bs-border-radius: 0;
    --bs-border-radius-sm: 0;
    --bs-border-radius-lg: 0;
    --bs-border-radius-xl: 0;
    --bs-border-radius-xxl: 0;
    --bs-border-radius-2xl: 0;
    --bs-border-radius-pill: 0;
}
[data-bs-theme="dark"] {
    --cc-red-text: #ff8a98;
    --cc-tint: #3a1a20;
    --cc-surface: #1f191b;
    --cc-surface-2: #2a2225;
    --cc-control-border: #857a7d;
    --cc-skeleton: #2e2629;
    --cc-skeleton-text: #a89da0;
    --cc-focus: #ffffff;
    --bs-body-bg: #141012;
    --bs-body-color: #efe9ea;
    --bs-secondary-color: #b5aaac;
    --bs-link-color-rgb: 255, 138, 152;
    --bs-link-hover-color-rgb: 255, 179, 188;
    --awd-star-on: #ff6b7d;
    --awd-star-off: #7d7376;
    --awd-bar-track: #2e2629;
    --awd-bar-fill: #ff6b7d;
}

/* Belt and braces for the few Bootstrap rules that hard-code a radius. The spinner is the only legitimate circle. */
*:not(.spinner-border):not(.spinner-grow), *::before, *::after { border-radius: 0 !important; }

body { background: var(--bs-body-bg); color: var(--bs-body-color); font-feature-settings: 'ss01' on; }
h1, h2, h3, .h1, .h2, .h3, .display-5, .display-6 { letter-spacing: -.01em; }
.font-mono { font-family: var(--bs-font-monospace); }
.skip-link { position: absolute; left: 1rem; top: .5rem; z-index: 2000; background: var(--cc-red); color: #fff; padding: .5rem .9rem; font-weight: 600; }

/* ---------- focus: one visible, high-contrast ring for everything (WCAG 2.4.7 / 2.4.11) ---------- */
:focus-visible { outline: 3px solid var(--cc-focus) !important; outline-offset: 2px; box-shadow: none !important; }
.site-nav :focus-visible, .site-footer :focus-visible, .spotlight :focus-visible, .director-hero :focus-visible, .movie-hero :focus-visible { outline-color: var(--cc-on-ink-focus) !important; }

/* ---------- buttons: Bootstrap's "warning" is the site's primary action, re-skinned red ---------- */
.btn-warning { --bs-btn-color: #fff; --bs-btn-bg: var(--cc-red); --bs-btn-border-color: var(--cc-red);
    --bs-btn-hover-color: #fff; --bs-btn-hover-bg: var(--cc-red-hover); --bs-btn-hover-border-color: var(--cc-red-hover);
    --bs-btn-active-color: #fff; --bs-btn-active-bg: var(--cc-red-hover); --bs-btn-active-border-color: var(--cc-red-hover);
    --bs-btn-disabled-color: #fff; --bs-btn-disabled-bg: var(--cc-red); --bs-btn-disabled-border-color: var(--cc-red); font-weight: 600; }
.btn-outline-warning { --bs-btn-color: var(--cc-red-text); --bs-btn-border-color: currentColor; --bs-btn-hover-color: #fff; --bs-btn-hover-bg: var(--cc-red); --bs-btn-hover-border-color: var(--cc-red); }
.btn-quiet { --bs-btn-color: var(--bs-body-color); --bs-btn-bg: var(--cc-surface-2); --bs-btn-border-color: transparent; --bs-btn-hover-bg: var(--cc-tint); --bs-btn-hover-color: var(--bs-body-color); --bs-btn-hover-border-color: transparent; }
.btn-outline-secondary { --bs-btn-color: var(--bs-body-color); --bs-btn-border-color: var(--cc-control-border); }
.btn, .reaction-btn, .gpill__label, .page-link { min-height: 24px; } /* WCAG 2.5.8 target size */
.link-warning { color: var(--cc-rose) !important; }
.text-bg-warning { background-color: #ffd166 !important; color: #1c1517 !important; }

/* ---------- forms: control boundaries keep >= 3:1 contrast (WCAG 1.4.11) ---------- */
.form-control, .form-select, .form-check-input { border-color: var(--cc-control-border); background-color: var(--cc-surface); }
.form-check-input:checked { background-color: var(--cc-red); border-color: var(--cc-red); }
.form-check-input:checked[type="radio"] {
    --bs-form-check-bg-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='-4 -4 8 8'%3e%3crect x='-2' y='-2' width='4' height='4' fill='%23fff'/%3e%3c/svg%3e");
}
.form-check-input:checked[type="checkbox"] {
    --bs-form-check-bg-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20'%3e%3cpath fill='none' stroke='%23fff' stroke-linecap='square' stroke-width='3' d='m6 10 3 3 6-6'/%3e%3c/svg%3e");
}
.invalid-feedback, .form-error-message { font-weight: 500; }

/* ---------- navigation & footer ---------- */
.site-nav { background: var(--cc-ink); --bs-navbar-color: rgba(255,255,255,.86); --bs-navbar-hover-color: #fff; --bs-navbar-active-color: #fff; --bs-navbar-brand-color: #fff; --bs-navbar-brand-hover-color: #fff; }
.site-nav .nav-link.active { box-shadow: inset 0 -3px 0 var(--cc-rose); } /* underline: not colour alone */
.site-nav .navbar-toggler { border-color: rgba(255,255,255,.5); }
.site-nav .navbar-toggler-icon { filter: invert(1); }
.site-nav .form-control { background: rgba(255,255,255,.1); border-color: rgba(255,255,255,.45); color: #fff; }
.site-nav .form-control::placeholder { color: rgba(255,255,255,.72); }
.brand-mark { display: block; width: 34px; height: 34px; } /* the favicon, reused as the logo */
.site-footer { background: var(--cc-ink); color: rgba(255,255,255,.8); }
.site-footer a { color: #fff; }

/* Site colour options inside the profile dropdown. */
.dropdown-menu { --bs-dropdown-border-width: 0; box-shadow: 0 10px 30px rgba(0,0,0,.25); --bs-dropdown-link-active-bg: var(--cc-red); }
.dropdown-header.theme-heading { font-size: .7rem; text-transform: uppercase; letter-spacing: .08em; }
.theme-option { display: flex; align-items: center; justify-content: space-between; gap: 1rem; }
.theme-option__check { visibility: hidden; font-family: var(--bs-font-monospace); }
.theme-option[aria-checked="true"] .theme-option__check { visibility: visible; }

/* ---------- nav search: underline field + suggestions popover ---------- */
/* No box: a magnifier and an underline that stretch across the free space between the nav links and the
 * account links. The popover hangs directly off the underline at exactly the same width. */
.site-nav .nav-search { position: relative; display: flex; align-items: center; min-width: 12rem; }
.nav-search__icon { position: absolute; left: .15rem; color: rgba(255,255,255,.75); pointer-events: none; }
.nav-search__input { width: 100%; min-height: 40px; padding: .35rem .5rem .35rem 1.9rem; background: transparent; color: #fff;
    border: 0; border-bottom: 2px solid rgba(255,255,255,.45); font-size: .95rem; transition: border-color .15s ease, background-color .15s ease; }
.nav-search__input::placeholder { color: rgba(255,255,255,.72); }
.nav-search__input:hover { border-bottom-color: rgba(255,255,255,.75); }
.nav-search__input:focus { outline: none; background: rgba(255,255,255,.06); border-bottom-color: var(--cc-rose); }
.nav-search__input:focus-visible { outline: 3px solid #fff !important; outline-offset: 2px; }
.nav-search__input[aria-expanded="true"] { border-bottom-color: var(--cc-red); background: rgba(255,255,255,.06); }
.nav-search:focus-within .nav-search__icon { color: #fff; }
.nav-search__panel { position: absolute; top: 100%; left: 0; right: 0; z-index: 1050;
    background: var(--cc-surface); color: var(--bs-body-color); box-shadow: 0 18px 40px rgba(0,0,0,.35); padding: .75rem; border-top: 3px solid var(--cc-red); }
.nav-search__panel[hidden] { display: none; }
.nav-search__label { font-size: .7rem; text-transform: uppercase; letter-spacing: .08em; color: var(--bs-secondary-color); margin: .25rem 0 .4rem; font-weight: 600; }
.nav-search__tags { display: flex; flex-wrap: wrap; gap: .3rem; margin-bottom: .5rem; }
.tag-btn { border: 0; background: var(--cc-surface-2); color: var(--bs-body-color); font-size: .8rem; padding: .25rem .55rem; min-height: 28px; }
.tag-btn:hover { background: var(--cc-tint); }
.tag-btn[aria-pressed="true"] { background: var(--cc-red); color: #fff; font-weight: 600; }
.tag-btn[aria-pressed="true"]::before { content: '✓ '; }
.suggest-list { list-style: none; margin: 0; padding: 0; }
.suggest-list__item { display: flex; align-items: center; gap: .6rem; padding: .4rem .5rem; cursor: pointer; }
.suggest-list__item[aria-selected="true"], .suggest-list__item:hover { background: var(--cc-tint); box-shadow: inset 3px 0 0 var(--cc-red); }
.suggest-list__thumb { width: 26px; aspect-ratio: 2 / 3; object-fit: cover; background: var(--cc-skeleton); flex-shrink: 0; }
.suggest-list__kind { margin-left: auto; font-size: .72rem; color: var(--bs-secondary-color); text-transform: uppercase; letter-spacing: .05em; }
.suggest-list__empty { color: var(--bs-secondary-color); font-size: .85rem; padding: .3rem .5rem; }

/* ---------- home: spotlight carousel ---------- */
.spotlight { position: relative; color: #fff; background: var(--cc-ink); overflow: hidden; isolation: isolate; }
.spotlight__stage { display: grid; }
.spotlight__slide { grid-area: 1 / 1; position: relative; min-height: 470px; opacity: 0; visibility: hidden;
    transition: opacity .9s ease, visibility 0s linear .9s; }
.spotlight__slide.is-active { opacity: 1; visibility: visible; transition: opacity .9s ease, visibility 0s; }
.spotlight__slide[hidden] { display: none; }
/* Poster art blended into the backdrop: a blurred colour wash, then the poster at full header height with
 * its edges masked away so it melts into the charcoal instead of sitting there as a hard rectangle. */
.spotlight__art { position: absolute; top: 0; bottom: 0; right: 0; width: 62%; overflow: hidden; }
.spotlight__art-glow { position: absolute; inset: -40px; background: var(--bg) center 30% / cover no-repeat; filter: blur(34px) saturate(1.25); opacity: .55; }
.spotlight__frame { position: absolute; top: 0; bottom: 0; left: 0; right: 0; margin: 0 auto; pointer-events: none; }
.spotlight__art-img { position: absolute; top: 0; right: calc(var(--bs-gutter-x, 1.5rem) * .5); height: 100%; width: auto; aspect-ratio: 2 / 3; object-fit: cover;
    -webkit-mask-image: linear-gradient(to right, transparent 0%, #000 30%, #000 72%, transparent 100%), linear-gradient(to bottom, #000 70%, transparent 100%);
    -webkit-mask-composite: source-in;
    mask-image: linear-gradient(to right, transparent 0%, #000 30%, #000 72%, transparent 100%), linear-gradient(to bottom, #000 70%, transparent 100%);
    mask-composite: intersect;
    transform-origin: 60% 40%; }
.spotlight__slide.is-active .spotlight__art-img { animation: spotlight-drift 16s ease-out forwards; }
@keyframes spotlight-drift { from { transform: scale(1); } to { transform: scale(1.07); } }
.spotlight__shade { position: absolute; inset: 0;
    background: linear-gradient(90deg, var(--cc-ink) 0%, var(--cc-ink) 36%, rgba(28,20,22,.82) 50%, rgba(28,20,22,.15) 72%, rgba(28,20,22,0) 100%),
                linear-gradient(0deg, rgba(28,20,22,.95) 0%, rgba(28,20,22,0) 30%); }
.spotlight__inner { position: relative; display: block; max-width: 40rem; padding: 3rem 0 4rem; }
.spotlight__kicker { font-size: .75rem; letter-spacing: .14em; text-transform: uppercase; color: var(--cc-rose); font-weight: 600; }
.spotlight__title { font-size: clamp(1.9rem, 4.2vw, 3.2rem); font-weight: 700; margin: .3rem 0 .5rem; }
.spotlight__meta { color: rgba(255,255,255,.88); }
.spotlight__synopsis { color: rgba(255,255,255,.94); font-size: 1.05rem; }
.spotlight__link { color: inherit; text-decoration: none; }
.spotlight__link:hover .spotlight__title { text-decoration: underline; text-decoration-color: var(--cc-rose); text-underline-offset: .2em; }

/* Previous / next: invisible edge zones that turn into half-transparent overlay panels on hover or focus. */
.spot-edge { position: absolute; top: 0; bottom: 24px; z-index: 3; width: clamp(56px, 8vw, 112px); border: 0; padding: 0;
    display: grid; place-items: center; color: #fff; font-size: 2.6rem; line-height: 1;
    background: rgba(20, 12, 14, .5); opacity: 0; transition: opacity .2s ease; cursor: pointer; }
.spot-edge--prev { left: 0; }
.spot-edge--next { right: 0; }
.spot-edge:hover, .spot-edge:focus-visible { opacity: 1; }
.spot-edge:focus-visible { outline-offset: -4px; }
@media (hover: none) { .spot-edge { opacity: .55; width: 44px; } }

/* Indicator row: one segment per film across the full width; the active one fills up as a countdown. */
.spot-indicators { position: absolute; left: 0; right: 0; bottom: 0; z-index: 4; }
.spot-indicators__row { display: flex; gap: .5rem; }
/* Each segment is a 24px-tall button (WCAG 2.5.8 target) whose visible bar sits on the very bottom edge. */
.spot-ind { flex: 1 1 0; min-width: 0; height: 24px; display: flex; flex-direction: column; justify-content: flex-end; padding: 0; border: 0; background: transparent; cursor: pointer; }
.spot-ind__bar { position: relative; display: block; height: 4px; background: rgba(255,255,255,.28); overflow: hidden; }
.spot-ind__fill { position: absolute; inset: 0; width: 0; background: var(--cc-rose); }
.spot-ind[aria-current="true"] .spot-ind__bar { height: 6px; }
.spot-ind[aria-current="true"] .spot-ind__fill { animation: spot-fill var(--dur, 7000ms) linear forwards; }
.spotlight.is-held .spot-ind__fill { animation-play-state: paused; }
@keyframes spot-fill { from { width: 0; } to { width: 100%; } }
.spot-ind:hover .spot-ind__bar { background: rgba(255,255,255,.5); }
@media (prefers-reduced-motion: reduce) { .spot-ind[aria-current="true"] .spot-ind__fill { width: 100%; } }
@media (max-width: 767.98px) {
    .spotlight__art { width: 100%; opacity: .55; }
    .spotlight__frame { opacity: .4; }
    .spotlight__shade { background: linear-gradient(90deg, rgba(28,20,22,.94) 0%, rgba(28,20,22,.8) 100%); }
}

/* ---------- cookie banner ---------- */
.cookie-banner { position: fixed; left: 0; right: 0; bottom: 0; z-index: 1040; background: var(--cc-ink); color: #fff; box-shadow: 0 -10px 28px rgba(0,0,0,.35); padding: 1rem 0; }
.cookie-banner a { color: var(--cc-rose); }
.cookie-banner :focus-visible { outline-color: #fff !important; }
.cookie-banner__inner { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; }
.cookie-banner__actions { display: flex; gap: .5rem; }
.cookie-banner__actions .btn { min-width: 9rem; min-height: 44px; font-weight: 600; }
/* While the banner is up, the page gets bottom padding equal to its measured height (--cookie-h, set by
 * cookie_consent_controller.js; 9rem without JavaScript), so the footer and focused items can scroll clear of it. */
body:has(.cookie-banner) { padding-bottom: var(--cookie-h, 9rem); }
html:has(.cookie-banner) { scroll-padding-bottom: calc(var(--cookie-h, 9rem) + 1rem); }

/* ---------- navbar light/dark toggle (visitors) ---------- */
.theme-toggle { font-size: 1.15rem; line-height: 1; min-width: 40px; }

/* ---------- live password checklist ---------- */
.pw-rules { margin: -.5rem 0 1rem; }
.pw-rules li { color: var(--bs-secondary-color); }
.pw-rules li.is-met { color: var(--bs-body-color); font-weight: 600; }
.pw-rules__icon { display: inline-block; width: 1.2em; font-family: var(--bs-font-monospace); }
.pw-rules li.is-met .pw-rules__icon { color: var(--cc-red-text); }

/* ---------- section headings + boxy "see more" call to action ---------- */
.section-head { margin-bottom: 1rem; }
.section-head h2 { margin-bottom: .15rem; }
.section-head p { margin: 0; color: var(--bs-secondary-color); font-size: .9rem; }
.section-cta { display: flex; align-items: center; justify-content: space-between; gap: 1rem; margin-top: 1rem; padding: .9rem 1.1rem;
    background: var(--cc-surface); color: var(--bs-body-color); text-decoration: none; font-weight: 600; box-shadow: inset 4px 0 0 var(--cc-red);
    transition: background-color .15s ease, box-shadow .15s ease; min-height: 48px; }
.section-cta__arrow { font-size: 1.35rem; line-height: 1; color: var(--cc-red-text); transition: transform .15s ease; }
.section-cta:hover { background: var(--cc-tint); color: var(--bs-body-color); box-shadow: inset 8px 0 0 var(--cc-red); }
.section-cta:hover .section-cta__arrow { transform: translateX(4px); }
.section-cta small { font-weight: 400; color: var(--bs-secondary-color); }

/* ---------- heroes (film and director pages) ---------- */
.movie-hero { color: #fff; background: linear-gradient(135deg, var(--cc-ink-2) 0%, var(--cc-ink) 70%); }
.movie-hero .breadcrumb { --bs-breadcrumb-divider-color: rgba(255,255,255,.7); --bs-breadcrumb-item-active-color: rgba(255,255,255,.85); }
.movie-hero .breadcrumb a, .director-hero .breadcrumb a { color: var(--cc-rose); }
.movie-facts dt { font-weight: 600; opacity: .85; }
.director-hero { color: #fff; background: linear-gradient(135deg, var(--cc-ink-2) 0%, var(--cc-ink) 70%); }
.movie-hero .awd-stars, .director-hero .awd-stars { --awd-star-on: #ff8a98; --awd-star-off: #8f8386; }

/* ---------- posters + skeleton loading ---------- */
/* While an image loads the poster box is a flat grey block with a slow, low-contrast pulse;
 * app.js adds .is-loaded once the image has arrived and the pulse stops. */
.poster { width: 100%; aspect-ratio: 2 / 3; object-fit: cover; display: block; background: var(--cc-skeleton); color: transparent; }
img.poster:not(.is-loaded) { animation: skeleton-pulse 1.6s ease-in-out infinite; }
@keyframes skeleton-pulse { 0%, 100% { opacity: 1; } 50% { opacity: .55; } }
.poster--placeholder { display: flex; flex-direction: column; justify-content: flex-end; gap: .15rem; padding: .8rem; overflow: hidden; color: var(--cc-skeleton-text); }
.poster__title { font-weight: 600; font-size: clamp(.8rem, 1.4vw, 1.05rem); line-height: 1.15; }
.poster__year { font-size: .75rem; font-family: var(--bs-font-monospace); }

/* ---------- movie cards (borderless) ---------- */
.movie-card { position: relative; background: var(--cc-surface); overflow: hidden; transition: transform .15s ease, box-shadow .15s ease; }
.movie-card:hover, .movie-card:focus-within { transform: translateY(-2px); box-shadow: 0 0 0 2px var(--cc-red), 0 12px 28px rgba(0,0,0,.14); }
.movie-card__body { padding: .7rem .8rem .9rem; }
.movie-card__title { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.genre-pill { background: var(--cc-surface-2); color: var(--bs-body-color); font-weight: 500; }
.movie-card .genre-pill { position: relative; z-index: 2; }

/* ---------- inline [Genre|count] toggle pills (search facets) ---------- */
.gpills { display: flex; flex-wrap: wrap; gap: .35rem; }
.gpill { position: relative; }
.gpill__input { position: absolute; opacity: 0; width: 1px; height: 1px; pointer-events: none; }
.gpill__label { display: inline-flex; align-items: stretch; background: var(--cc-surface-2); font-size: .8rem; line-height: 1.7; cursor: pointer; user-select: none; transition: background-color .1s; }
.gpill__name { padding: .1rem .5rem; }
.gpill__count { padding: .1rem .45rem; border-left: 1px solid var(--cc-control-border); font-family: var(--bs-font-monospace); font-size: .75rem; display: inline-flex; align-items: center; }
.gpill__label:hover { background: var(--cc-tint); }
.gpill__input:focus-visible + .gpill__label { outline: 3px solid var(--cc-focus); outline-offset: 2px; }
.gpill__input:checked + .gpill__label { background: var(--cc-red); color: #fff; font-weight: 600; }
.gpill__input:checked + .gpill__label .gpill__name::before { content: '✓ '; }
.gpill__input:checked + .gpill__label .gpill__count { border-left-color: rgba(255,255,255,.55); }
.gpill--empty .gpill__label { opacity: .5; }
.chip { background: var(--cc-tint); color: var(--cc-red-text); font-size: .8rem; font-weight: 600; padding: .2rem .6rem; }

/* ---------- reviews (borderless cards) ---------- */
.review-card { background: var(--cc-surface); padding: 1.1rem 1.2rem; margin-bottom: 1rem; scroll-margin-top: 1rem; }
.review-card:target { box-shadow: inset 4px 0 0 var(--cc-red); }
.review-card--hidden { opacity: .85; box-shadow: inset 4px 0 0 #b26b00; }
.review-card__body { white-space: normal; line-height: 1.6; }
.spoiler__content { filter: blur(6px); user-select: none; transition: filter .2s; }
.spoiler--revealed .spoiler__content { filter: none; user-select: auto; }
.spoiler__toggle { margin-bottom: .5rem; }

/* ---------- reactions ---------- */
.reactions { display: flex; flex-wrap: wrap; gap: .3rem; margin: 0; }
.reaction-btn { display: inline-flex; align-items: center; gap: .3rem; padding: .2rem .55rem; border: 0; background: var(--cc-surface-2); color: var(--bs-body-color); font-size: .85rem; line-height: 1.5; transition: background-color .1s; }
.reaction-btn:hover:not(:disabled) { background: var(--cc-tint); }
.reaction-btn[aria-pressed="true"] { background: var(--cc-tint); font-weight: 700; box-shadow: inset 0 -3px 0 var(--cc-red); }
.reaction-btn:disabled { opacity: .6; }
.reaction-btn__count { font-family: var(--bs-font-monospace); font-size: .78rem; min-width: 1ch; }
.reactions--readonly .reaction-btn { cursor: default; }
.reactions--readonly .reaction-btn[data-count="0"] { display: none; }

/* ---------- avatars (square, like everything else) ---------- */
.avatar { width: var(--size, 40px); height: var(--size, 40px); object-fit: cover; flex-shrink: 0; }
.avatar--initials { display: inline-grid; place-items: center; font-weight: 600; font-size: calc(var(--size, 40px) * .4); color: #fff; background: hsl(var(--hue, 200) 22% 34%); }
.avatar--xl { width: 120px; height: 120px; }

/* ---------- directors ---------- */
.director-card { position: relative; display: flex; gap: .9rem; align-items: center; background: var(--cc-surface); padding: .9rem 1rem; height: 100%; transition: box-shadow .15s ease; }
.director-card:hover, .director-card:focus-within { box-shadow: inset 4px 0 0 var(--cc-red); }
.director-card .min-w-0 { min-width: 0; }
.director-card__name { font-weight: 600; }
.director-card a.stretched-link { text-decoration: none; color: inherit; }
.director-strip { display: flex; gap: .35rem; }
.director-strip .poster { width: 28px; }
.director-strip .poster__title, .director-strip .poster__year { display: none; }
.stat-tiles { display: grid; grid-template-columns: repeat(auto-fit, minmax(8.5rem, 1fr)); gap: .5rem; }
.stat-tile { background: rgba(255,255,255,.07); padding: .6rem .8rem; }
.stat-tile__value { font-size: 1.5rem; font-weight: 700; line-height: 1.1; font-variant-numeric: tabular-nums; }
.stat-tile__label { font-size: .75rem; text-transform: uppercase; letter-spacing: .06em; opacity: .85; }
.standout-film { font-size: .85rem; }

/* ---------- rating panel ---------- */
.rating-panel { background: var(--cc-surface); padding: 1.2rem; position: sticky; top: 1rem; }
.rating-big { font-size: 3rem; font-weight: 700; line-height: 1; font-variant-numeric: tabular-nums; }

/* ---------- filter panel ---------- */
/* Sticky on large screens, but never taller than the viewport: it scrolls inside itself, and its header
 * (with Apply) stays pinned, so nothing is unreachable without scrolling the whole page. */
.facets { background: var(--cc-surface); padding: 0 1rem 1rem; }
@media (min-width: 992px) {
    .facets { position: sticky; top: 1rem; max-height: calc(100vh - 2rem); overflow-y: auto; overscroll-behavior: contain; scrollbar-width: thin; }
}
.facets__head { position: sticky; top: 0; z-index: 2; display: flex; align-items: center; justify-content: space-between; gap: .5rem;
    margin: 0 -1rem 1rem; padding: .8rem 1rem; background: var(--cc-surface); box-shadow: 0 1px 0 var(--cc-surface-2); }
.facet { margin-bottom: 1.1rem; }
.facet__title { font-size: .75rem; font-weight: 600; text-transform: uppercase; letter-spacing: .08em; color: var(--bs-secondary-color); margin-bottom: .45rem; }
.facet-note { color: var(--bs-secondary-color); margin-top: .3rem; }
.facet-stars .awd-star-input__star { font-size: 1.9rem; padding: 0 .05rem; }
.decade-bars__row { display: grid; grid-template-columns: 3.3rem 1fr 1.6rem; align-items: center; gap: .4rem; font-size: .75rem; font-family: var(--bs-font-monospace); }
.decade-bars__bar { display: block; height: .45rem; background: var(--cc-red); min-width: 2px; }

/* Running-time histogram + dual-handle slider */
.rt-histogram { display: flex; align-items: flex-end; gap: 3px; height: 38px; margin-bottom: 2px; }
.rt-histogram__bar { flex: 1; background: var(--cc-control-border); opacity: .4; transition: background-color .12s, opacity .12s; }
.rt-histogram__bar.is-in { background: var(--cc-red); opacity: 1; }
.dual-range { --lo: 0%; --hi: 0%; position: relative; height: 28px; }
.dual-range__track { position: absolute; left: 0; right: 0; top: 50%; height: 4px; transform: translateY(-50%); background: var(--cc-control-border); }
.dual-range__fill { position: absolute; top: -2px; bottom: -2px; left: var(--lo); right: calc(100% - var(--hi)); background: var(--cc-red); }
.dual-range__input { position: absolute; inset: 0; width: 100%; margin: 0; background: transparent; pointer-events: none; -webkit-appearance: none; appearance: none; }
.dual-range__input--max { z-index: 2; }
.dual-range__input::-webkit-slider-runnable-track { background: transparent; height: 28px; }
.dual-range__input::-moz-range-track { background: transparent; height: 28px; }
.dual-range__input::-webkit-slider-thumb { -webkit-appearance: none; pointer-events: auto; width: 22px; height: 22px; margin-top: 3px; background: var(--cc-surface); border: 3px solid var(--cc-red); cursor: grab; }
.dual-range__input::-moz-range-thumb { pointer-events: auto; width: 16px; height: 16px; background: var(--cc-surface); border: 3px solid var(--cc-red); cursor: grab; }
.dual-range__input:focus-visible { outline: none !important; }
.dual-range__input:focus-visible::-webkit-slider-thumb { outline: 3px solid var(--cc-focus); outline-offset: 2px; }
.dual-range__input:focus-visible::-moz-range-thumb { outline: 3px solid var(--cc-focus); outline-offset: 2px; }
.dual-range__scale { display: flex; justify-content: space-between; font-size: .7rem; font-family: var(--bs-font-monospace); color: var(--bs-secondary-color); }

/* Results header: title on the left, pagination on the right (top of the list, not only the bottom). */
.results-bar { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-end; gap: .75rem; }
.results-bar .pagination { margin: 0; }

/* ---------- misc ---------- */
.auth-card { background: var(--cc-surface); padding: 2rem; }
.empty-state { background: var(--cc-surface); }
.recent-list { background: var(--cc-surface); padding: .75rem; margin: 0; }
.recent-list li { padding: .4rem; }
.recent-list li:hover { background: var(--cc-tint); }
.recent-list__poster { width: 52px; flex-shrink: 0; }
.recent-list__poster .poster__title, .recent-list__poster .poster__year { display: none; }
.genre-grid .form-check { display: inline-block; min-width: 9rem; }
.poster-preview img { max-width: 220px; }
.pagination { --bs-pagination-border-color: transparent; --bs-pagination-bg: var(--cc-surface); --bs-pagination-color: var(--bs-body-color);
    --bs-pagination-hover-bg: var(--cc-tint); --bs-pagination-hover-color: var(--bs-body-color); --bs-pagination-hover-border-color: transparent;
    --bs-pagination-active-bg: var(--cc-red); --bs-pagination-active-border-color: var(--cc-red); --bs-pagination-active-color: #fff;
    --bs-pagination-disabled-bg: var(--cc-surface); --bs-pagination-disabled-border-color: transparent; --bs-pagination-disabled-color: var(--bs-secondary-color); --bs-pagination-focus-box-shadow: none; gap: 2px; }
.page-item.active .page-link { font-weight: 700; text-decoration: underline; text-underline-offset: .2em; }
.badge { font-weight: 600; letter-spacing: .02em; }
.table { --bs-table-bg: var(--cc-surface); }
.legal h2 { font-size: 1.15rem; margin-top: 1.6rem; }
.legal { max-width: 46rem; }

@media (prefers-reduced-motion: reduce) {
    *, *::before, *::after { transition: none !important; animation: none !important; scroll-behavior: auto !important; }
}

/* Posters inside card links must not inherit link underline/colour. */
.movie-card__link, .movie-card__link:hover { text-decoration: none; color: inherit; }
.recent-list a.stretched-link { text-decoration: none; }

/* ---------- watched films (profile tiles) ---------- */
.watched-tile { display: grid; grid-template-columns: 84px 1fr; gap: .9rem; height: 100%; padding: .75rem; background: var(--cc-surface); transition: box-shadow .15s ease; }
.watched-tile:hover, .watched-tile:focus-within { box-shadow: inset 4px 0 0 var(--cc-red); }
.watched-tile--hidden { box-shadow: inset 4px 0 0 #b26b00; }
.watched-tile__poster { display: block; align-self: start; }
.watched-tile__poster .poster__title, .watched-tile__poster .poster__year { display: none; }
.watched-tile__headline { font-weight: 600; line-height: 1.3; }
.watched-tile__body { min-width: 0; }
.watched-visibility { max-width: 24rem; }
.watched-btn[aria-pressed="true"] { background: rgba(255,255,255,.14); font-weight: 600; }
/* Square switch knob to match the rest of the UI (Bootstrap's is a circle). */
.form-switch .form-check-input { --bs-form-switch-bg: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='-4 -4 8 8'%3e%3crect x='-3' y='-3' width='6' height='6' fill='%238c8285'/%3e%3c/svg%3e"); width: 2.4em; }
.form-switch .form-check-input:checked { --bs-form-switch-bg: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='-4 -4 8 8'%3e%3crect x='-3' y='-3' width='6' height='6' fill='%23fff'/%3e%3c/svg%3e"); }

/* ---------- "Add a movie" template tile (first card in Browse) ---------- */
.add-movie-card { display: flex; flex-direction: column; height: 100%; text-decoration: none; color: var(--bs-body-color); background: var(--cc-surface); transition: box-shadow .15s ease, transform .15s ease; }
.add-movie-card__art { aspect-ratio: 2 / 3; display: grid; place-items: center; background: var(--cc-surface);
    outline: 2px dashed var(--cc-control-border); outline-offset: -10px; }
/* Just a big red plus on a blank card: the empty space is what makes it stand out. */
.add-movie-card__plus { color: var(--cc-red-text); font-size: 5rem; line-height: 1; font-weight: 300; transition: transform .15s ease; }
.add-movie-card:hover .add-movie-card__plus, .add-movie-card:focus-visible .add-movie-card__plus { transform: scale(1.12); }
.add-movie-card__body { padding: .7rem .8rem .9rem; }
.add-movie-card:hover, .add-movie-card:focus-visible { color: var(--bs-body-color); transform: translateY(-2px); box-shadow: 0 0 0 2px var(--cc-red), 0 12px 28px rgba(0,0,0,.14); }

/* ---------- write a review: film picker ---------- */
.pick-card { position: relative; background: var(--cc-surface); height: 100%; }
.pick-card__body { padding: .6rem .7rem .8rem; }
.pick-card:hover, .pick-card:focus-within { box-shadow: 0 0 0 2px var(--cc-red); }

/* Development only: Symfony's debug toolbar is pinned to the bottom too; keep the cookie banner above it. */
body:has(.sf-toolbar) .cookie-banner { bottom: 36px; }

/* Bootstrap nav pills/tabs: site red instead of the default blue, active state also bold (not colour alone). */
.nav-pills { --bs-nav-pills-link-active-bg: var(--cc-red); --bs-nav-pills-link-active-color: #fff; --bs-nav-link-color: var(--bs-body-color); --bs-nav-link-hover-color: var(--cc-red-text); }
.nav-pills .nav-link.active, .nav-tabs .nav-link.active { font-weight: 700; }
.nav-tabs { --bs-nav-link-color: var(--bs-body-color); --bs-nav-link-hover-color: var(--cc-red-text); --bs-nav-tabs-link-active-border-color: var(--cc-red) var(--cc-red) var(--bs-body-bg); }

/* ---------- review feed (/reviews) ---------- */
.feed-item { display: grid; grid-template-columns: 92px 1fr; gap: 1rem; align-items: start; margin-bottom: 1rem; }
.feed-item .review-card { margin-bottom: 0; }
.feed-item__poster .poster__title, .feed-item__poster .poster__year { display: none; }
@media (max-width: 575.98px) { .feed-item { grid-template-columns: 64px 1fr; gap: .6rem; } }
/* Star links: filled up to the chosen minimum; hovering previews the fill (shape + colour, not colour alone). */
.star-filter { display: inline-flex; gap: .1rem; margin-bottom: .2rem; }
.star-filter__star { font-size: 1.9rem; line-height: 1; padding: 0 .05rem; color: var(--awd-star-off); text-decoration: none; transition: color .1s, transform .1s; }
.star-filter__star.is-on { color: var(--awd-star-on); }
.star-filter:hover .star-filter__star { color: var(--awd-star-on); }
.star-filter .star-filter__star:hover ~ .star-filter__star { color: var(--awd-star-off); }
.star-filter__star:hover { transform: scale(1.12); }
.star-filter__star[aria-current="true"] { text-decoration: underline; text-underline-offset: .15em; text-decoration-thickness: 2px; }

/* ---------- report a review ---------- */
.report { position: relative; }
.report__toggle { list-style: none; cursor: pointer; font-size: .82rem; color: var(--bs-secondary-color); padding: .25rem .4rem; min-height: 28px; display: inline-flex; align-items: center; gap: .3rem; }
.report__toggle::-webkit-details-marker { display: none; }
.report__toggle:hover { color: var(--cc-red-text); }
.report[open] .report__toggle { color: var(--cc-red-text); font-weight: 600; }
.report__form { position: absolute; z-index: 20; left: 0; bottom: calc(100% + 4px); width: 16rem; padding: .75rem; background: var(--cc-surface); box-shadow: 0 12px 30px rgba(0,0,0,.25); border-top: 3px solid var(--cc-red); }
.report__form fieldset { margin: 0; }

/* ---------- moderation statuses (text + shape, not colour alone) ---------- */
.status { display: inline-block; font-weight: 700; padding: 0 .35rem; }
.status--reported { background: var(--cc-red); color: #fff; }
.status--pending { background: var(--cc-surface-2); }
.status--approved { color: #146c43; }
[data-bs-theme="dark"] .status--approved { color: #75d6a3; }
.status--hidden { background: #ffd166; color: #1c1517; }
.moderation-table tr.is-reported td:first-child { box-shadow: inset 4px 0 0 var(--cc-red); }

/* ---------- delete account ---------- */
.danger-zone { padding: 1.25rem; background: var(--cc-surface); box-shadow: inset 4px 0 0 #b02a37; }

/* ---------- profile timeline ---------- */
.profile-stats { display: flex; flex-wrap: wrap; gap: .25rem 1rem; color: var(--bs-secondary-color); }
.timeline-bar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .5rem 1rem; padding: .5rem .75rem; margin-bottom: 1rem; background: var(--cc-surface); }
.timeline-bar .nav-pills { gap: .25rem; }
.timeline__month { font-size: .78rem; font-weight: 700; text-transform: uppercase; letter-spacing: .08em; color: var(--bs-secondary-color); margin: 1.1rem 0 .4rem; }
.timeline__list { position: relative; margin: 0; }
/* Vertical rail on wider screens: date | rail dot | card */
.tl-entry { display: grid; grid-template-columns: 3.4rem 1fr; gap: .6rem; position: relative; padding-bottom: .5rem; }
.tl-entry::before { content: ''; position: absolute; left: 3.9rem; top: 0; bottom: 0; width: 2px; background: var(--cc-surface-2); }
.tl-entry__date { text-align: right; font-size: .72rem; line-height: 1.1; color: var(--bs-secondary-color); padding-top: .55rem; text-transform: uppercase; }
.tl-entry__day { display: block; font-size: 1.15rem; font-weight: 700; color: var(--bs-body-color); }
.tl-card { position: relative; display: grid; grid-template-columns: 56px 1fr; gap: .75rem; padding: .6rem .75rem; margin-left: .9rem; background: var(--cc-surface); }
.tl-card::before { content: ''; position: absolute; left: -1.1rem; top: .9rem; width: 10px; height: 10px; background: var(--cc-control-border); }
.tl-card__thumb .poster__title, .tl-card__thumb .poster__year { display: none; }
.tl-card__body { min-width: 0; }
.tl-card__meta { display: flex; flex-wrap: wrap; align-items: center; gap: .4rem; font-size: .8rem; }
.tl-card__title { font-size: 1rem; font-weight: 600; margin: .15rem 0 0; }
.tl-card__headline { font-weight: 600; margin: .1rem 0 0; }
.tl-card__excerpt { font-size: .88rem; color: var(--bs-secondary-color); margin: .1rem 0 0; }
.tl-chip { display: inline-block; padding: 0 .4rem; font-size: .72rem; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; background: var(--cc-surface-2); }
/* Director reviews stand out: red rail marker, red edge and a red chip with a clapper icon. */
.tl-card--director { box-shadow: inset 4px 0 0 var(--cc-red); }
.tl-card--director::before { background: var(--cc-red); }
.tl-chip--director { background: var(--cc-red); color: #fff; }
.tl-card--watched { grid-template-columns: 32px 1fr; align-items: center; padding: .35rem .75rem; font-size: .9rem; }
.tl-card__thumb--small .poster { width: 32px; }
.tl-chip--quiet { background: transparent; border: 1px solid var(--cc-control-border); }
@media (max-width: 575.98px) {
    .tl-entry { grid-template-columns: 1fr; gap: .15rem; }
    .tl-entry::before, .tl-card::before { display: none; }
    .tl-entry__date { text-align: left; padding: 0; display: flex; gap: .3rem; align-items: baseline; }
    .tl-entry__day { display: inline; font-size: .85rem; }
    .tl-card { margin-left: 0; grid-template-columns: 44px 1fr; gap: .5rem; padding: .5rem; }
    .timeline-bar { padding: .4rem; }
}
.tl-card--director { padding-left: calc(.75rem + 6px); }

/* Moderation actions stay on one line: compact buttons, no wrapping. */
.moderation-table .btn-sm { padding: .2rem .55rem; line-height: 1.3; white-space: nowrap; }
.moderation-table td:last-child > div { flex-wrap: nowrap !important; align-items: center; }

/* ---------- confirm dialog (native <dialog>, replaces the browser confirm box) ---------- */
.confirm-dialog { border: 0; padding: 1.25rem 1.5rem; width: min(26rem, calc(100vw - 2rem)); background: var(--cc-surface); color: var(--bs-body-color);
    box-shadow: 0 24px 60px rgba(0,0,0,.4); border-top: 4px solid #b02a37; }
.confirm-dialog::backdrop { background: rgba(20, 12, 14, .6); }
.confirm-dialog[open] { animation: confirm-in .15s ease-out; }
@keyframes confirm-in { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: none; } }

/* Edit/delete on own timeline entries and on the edit pages */
.tl-card__actions { display: flex; gap: .4rem; margin-top: .4rem; }
.edit-delete { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .5rem; margin-top: 1.25rem; padding: .6rem .75rem; background: var(--cc-surface); box-shadow: inset 4px 0 0 #b02a37; }
";s:6:"digest";s:32:"50c9466f29581b289c0a384fe5754a9b";s:13:"isPredigested";b:0;s:11:"logicalPath";s:14:"styles/app.css";s:8:"isVendor";b:0;s:55:" Symfony\Component\AssetMapper\MappedAsset dependencies";a:8:{i:0;O:41:"Symfony\Component\AssetMapper\MappedAsset":12:{s:10:"sourcePath";s:87:"C:\Users\Elven\Downloads\MovieReviews\assets\fonts\ibm-plex-sans-latin-400-normal.woff2";s:10:"publicPath";s:58:"/assets/fonts/ibm-plex-sans-latin-400-normal-dCzU-sz.woff2";s:23:"publicPathWithoutDigest";s:50:"/assets/fonts/ibm-plex-sans-latin-400-normal.woff2";s:15:"publicExtension";s:5:"woff2";s:7:"content";N;s:6:"digest";s:32:"742cd4facce3b977cf43689f420a0c83";s:13:"isPredigested";b:0;s:11:"logicalPath";s:42:"fonts/ibm-plex-sans-latin-400-normal.woff2";s:8:"isVendor";b:0;s:55:" Symfony\Component\AssetMapper\MappedAsset dependencies";a:0:{}s:59:" Symfony\Component\AssetMapper\MappedAsset fileDependencies";a:0:{}s:60:" Symfony\Component\AssetMapper\MappedAsset javaScriptImports";a:0:{}}i:1;O:41:"Symfony\Component\AssetMapper\MappedAsset":12:{s:10:"sourcePath";s:87:"C:\Users\Elven\Downloads\MovieReviews\assets\fonts\ibm-plex-sans-latin-400-italic.woff2";s:10:"publicPath";s:58:"/assets/fonts/ibm-plex-sans-latin-400-italic-eMjXh-T.woff2";s:23:"publicPathWithoutDigest";s:50:"/assets/fonts/ibm-plex-sans-latin-400-italic.woff2";s:15:"publicExtension";s:5:"woff2";s:7:"content";N;s:6:"digest";s:32:"78c8d787e4d127ecc19de50244336502";s:13:"isPredigested";b:0;s:11:"logicalPath";s:42:"fonts/ibm-plex-sans-latin-400-italic.woff2";s:8:"isVendor";b:0;s:55:" Symfony\Component\AssetMapper\MappedAsset dependencies";a:0:{}s:59:" Symfony\Component\AssetMapper\MappedAsset fileDependencies";a:0:{}s:60:" Symfony\Component\AssetMapper\MappedAsset javaScriptImports";a:0:{}}i:2;O:41:"Symfony\Component\AssetMapper\MappedAsset":12:{s:10:"sourcePath";s:87:"C:\Users\Elven\Downloads\MovieReviews\assets\fonts\ibm-plex-sans-latin-500-normal.woff2";s:10:"publicPath";s:58:"/assets/fonts/ibm-plex-sans-latin-500-normal-mSIWrNY.woff2";s:23:"publicPathWithoutDigest";s:50:"/assets/fonts/ibm-plex-sans-latin-500-normal.woff2";s:15:"publicExtension";s:5:"woff2";s:7:"content";N;s:6:"digest";s:32:"992216acd62c564c5920b12f360e9e3a";s:13:"isPredigested";b:0;s:11:"logicalPath";s:42:"fonts/ibm-plex-sans-latin-500-normal.woff2";s:8:"isVendor";b:0;s:55:" Symfony\Component\AssetMapper\MappedAsset dependencies";a:0:{}s:59:" Symfony\Component\AssetMapper\MappedAsset fileDependencies";a:0:{}s:60:" Symfony\Component\AssetMapper\MappedAsset javaScriptImports";a:0:{}}i:3;O:41:"Symfony\Component\AssetMapper\MappedAsset":12:{s:10:"sourcePath";s:87:"C:\Users\Elven\Downloads\MovieReviews\assets\fonts\ibm-plex-sans-latin-600-normal.woff2";s:10:"publicPath";s:58:"/assets/fonts/ibm-plex-sans-latin-600-normal-pA5FLX3.woff2";s:23:"publicPathWithoutDigest";s:50:"/assets/fonts/ibm-plex-sans-latin-600-normal.woff2";s:15:"publicExtension";s:5:"woff2";s:7:"content";N;s:6:"digest";s:32:"a40e452d7de19378538dff3058f525ae";s:13:"isPredigested";b:0;s:11:"logicalPath";s:42:"fonts/ibm-plex-sans-latin-600-normal.woff2";s:8:"isVendor";b:0;s:55:" Symfony\Component\AssetMapper\MappedAsset dependencies";a:0:{}s:59:" Symfony\Component\AssetMapper\MappedAsset fileDependencies";a:0:{}s:60:" Symfony\Component\AssetMapper\MappedAsset javaScriptImports";a:0:{}}i:4;O:41:"Symfony\Component\AssetMapper\MappedAsset":12:{s:10:"sourcePath";s:87:"C:\Users\Elven\Downloads\MovieReviews\assets\fonts\ibm-plex-sans-latin-700-normal.woff2";s:10:"publicPath";s:58:"/assets/fonts/ibm-plex-sans-latin-700-normal-zdWo2v5.woff2";s:23:"publicPathWithoutDigest";s:50:"/assets/fonts/ibm-plex-sans-latin-700-normal.woff2";s:15:"publicExtension";s:5:"woff2";s:7:"content";N;s:6:"digest";s:32:"cdd5a8dafe4c0f5065b3148f42de9271";s:13:"isPredigested";b:0;s:11:"logicalPath";s:42:"fonts/ibm-plex-sans-latin-700-normal.woff2";s:8:"isVendor";b:0;s:55:" Symfony\Component\AssetMapper\MappedAsset dependencies";a:0:{}s:59:" Symfony\Component\AssetMapper\MappedAsset fileDependencies";a:0:{}s:60:" Symfony\Component\AssetMapper\MappedAsset javaScriptImports";a:0:{}}i:5;O:41:"Symfony\Component\AssetMapper\MappedAsset":12:{s:10:"sourcePath";s:87:"C:\Users\Elven\Downloads\MovieReviews\assets\fonts\ibm-plex-mono-latin-400-normal.woff2";s:10:"publicPath";s:58:"/assets/fonts/ibm-plex-mono-latin-400-normal-78NWkmx.woff2";s:23:"publicPathWithoutDigest";s:50:"/assets/fonts/ibm-plex-mono-latin-400-normal.woff2";s:15:"publicExtension";s:5:"woff2";s:7:"content";N;s:6:"digest";s:32:"efc356926c483cd2ea6d20f346c527cc";s:13:"isPredigested";b:0;s:11:"logicalPath";s:42:"fonts/ibm-plex-mono-latin-400-normal.woff2";s:8:"isVendor";b:0;s:55:" Symfony\Component\AssetMapper\MappedAsset dependencies";a:0:{}s:59:" Symfony\Component\AssetMapper\MappedAsset fileDependencies";a:0:{}s:60:" Symfony\Component\AssetMapper\MappedAsset javaScriptImports";a:0:{}}i:6;O:41:"Symfony\Component\AssetMapper\MappedAsset":12:{s:10:"sourcePath";s:87:"C:\Users\Elven\Downloads\MovieReviews\assets\fonts\ibm-plex-mono-latin-500-normal.woff2";s:10:"publicPath";s:58:"/assets/fonts/ibm-plex-mono-latin-500-normal-QJNNIVc.woff2";s:23:"publicPathWithoutDigest";s:50:"/assets/fonts/ibm-plex-mono-latin-500-normal.woff2";s:15:"publicExtension";s:5:"woff2";s:7:"content";N;s:6:"digest";s:32:"40934d21572b2021a8a9db714eac63d2";s:13:"isPredigested";b:0;s:11:"logicalPath";s:42:"fonts/ibm-plex-mono-latin-500-normal.woff2";s:8:"isVendor";b:0;s:55:" Symfony\Component\AssetMapper\MappedAsset dependencies";a:0:{}s:59:" Symfony\Component\AssetMapper\MappedAsset fileDependencies";a:0:{}s:60:" Symfony\Component\AssetMapper\MappedAsset javaScriptImports";a:0:{}}i:7;O:41:"Symfony\Component\AssetMapper\MappedAsset":12:{s:10:"sourcePath";s:87:"C:\Users\Elven\Downloads\MovieReviews\assets\fonts\ibm-plex-mono-latin-600-normal.woff2";s:10:"publicPath";s:58:"/assets/fonts/ibm-plex-mono-latin-600-normal-uhfYm1a.woff2";s:23:"publicPathWithoutDigest";s:50:"/assets/fonts/ibm-plex-mono-latin-600-normal.woff2";s:15:"publicExtension";s:5:"woff2";s:7:"content";N;s:6:"digest";s:32:"ba17d89b56ac599f77030bb350d64860";s:13:"isPredigested";b:0;s:11:"logicalPath";s:42:"fonts/ibm-plex-mono-latin-600-normal.woff2";s:8:"isVendor";b:0;s:55:" Symfony\Component\AssetMapper\MappedAsset dependencies";a:0:{}s:59:" Symfony\Component\AssetMapper\MappedAsset fileDependencies";a:0:{}s:60:" Symfony\Component\AssetMapper\MappedAsset javaScriptImports";a:0:{}}}s:59:" Symfony\Component\AssetMapper\MappedAsset fileDependencies";a:0:{}s:60:" Symfony\Component\AssetMapper\MappedAsset javaScriptImports";a:0:{}}