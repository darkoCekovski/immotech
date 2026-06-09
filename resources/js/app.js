import './bootstrap';
import Alpine from 'alpinejs';
import Swiper from 'swiper/bundle';
import 'swiper/css/bundle';

window.Alpine = Alpine;
window.Swiper = Swiper;
Alpine.start();

// Theme
const themeKey = 'immotech_theme';

function applyTheme(t) {
    const dark = t === 'dark' || (t === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
    document.documentElement.classList.toggle('dark', dark);
}

applyTheme(localStorage.getItem(themeKey) || 'system');
window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
    if ((localStorage.getItem(themeKey) || 'system') === 'system') applyTheme('system');
});
window.setTheme = (t) => {
    localStorage.setItem(themeKey, t);
    applyTheme(t);
};
window.getTheme = () => localStorage.getItem(themeKey) || 'system';

// ── Locale — swap first URL segment ────────────────────────────
const SUPPORTED_LOCALES = ['en', 'de', 'mk', 'sr', 'hr', 'sl', 'bg', 'el', 'sq'];

window.setLocale = (locale) => {
    if (!SUPPORTED_LOCALES.includes(locale)) return;

    const parts = window.location.pathname
        .split('/')
        .filter(Boolean); // remove empty strings from leading slash

    if (SUPPORTED_LOCALES.includes(parts[0])) {
        // Replace existing locale segment
        parts[0] = locale;
    } else {
        // No locale segment yet — prepend
        parts.unshift(locale);
    }

    window.location.href = '/' + parts.join('/') + window.location.search;
};

window.getLocale = () => {
    const first = window.location.pathname.split('/').filter(Boolean)[0];
    return SUPPORTED_LOCALES.includes(first) ? first : 'en';
};

// ── Favourite toggle ────────────────────────────────────────────
window.toggleFav = async function (el) {
    const btn = el.closest ? el.closest('[data-url]') : el;
    if (!btn) return;

    const url = btn.dataset.url;
    const wasFaved = btn.dataset.favorited === 'true';
    const icon = btn.querySelector('i');
    const label = btn.querySelector('.fav-label');
    const csrf = document.querySelector('meta[name="csrf-token"]').content;

    if (!url) return;

    const nowFaved = !wasFaved;
    if (icon) icon.className = nowFaved ? 'fa-solid fa-heart text-red-500 text-sm mr-2' : 'fa-regular fa-heart text-slate-400 text-sm mr-2';
    if (label) label.textContent = nowFaved ? 'Saved' : 'Save';
    btn.dataset.favorited = nowFaved ? 'true' : 'false';

    try {
        const resp = await fetch(url, {
            method: 'POST',
            headers: {'X-CSRF-TOKEN': csrf, 'Accept': 'application/json', 'Content-Type': 'application/json'},
        });
        if (!resp.ok) throw new Error();
        const data = await resp.json();
        if (icon) icon.className = data.favorited ? 'fa-solid fa-heart text-red-500 text-sm mr-2' : 'fa-regular fa-heart text-slate-400 text-sm mr-2';
        if (label) label.textContent = data.favorited ? 'Saved' : 'Save';
        btn.dataset.favorited = data.favorited ? 'true' : 'false';
    } catch {
        if (icon) icon.className = wasFaved ? 'fa-solid fa-heart text-red-500 text-sm mr-2' : 'fa-regular fa-heart text-slate-400 text-sm mr-2';
        if (label) label.textContent = wasFaved ? 'Saved' : 'Save';
        btn.dataset.favorited = wasFaved ? 'true' : 'false';
    }
};

// ── Swipers ─────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    if (document.querySelector('.hero-swiper')) {
        new Swiper('.hero-swiper', {
            loop: true, autoplay: {delay: 5000, disableOnInteraction: false},
            pagination: {el: '.swiper-pagination', clickable: true},
            navigation: {nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev'},
        });
    }
    if (document.querySelector('.featured-swiper')) {
        new Swiper('.featured-swiper', {
            slidesPerView: 1.2, spaceBetween: 16,
            autoplay: {delay: 4000, disableOnInteraction: false},
            pagination: {el: '.featured-pagination', clickable: true},
            breakpoints: {640: {slidesPerView: 2.2}, 1024: {slidesPerView: 3}},
        });
    }
    if (document.querySelector('.testimonials-swiper')) {
        new Swiper('.testimonials-swiper', {
            slidesPerView: 1, spaceBetween: 24, loop: true,
            autoplay: {delay: 6000},
            pagination: {el: '.testimonials-pagination', clickable: true},
            breakpoints: {768: {slidesPerView: 2}, 1024: {slidesPerView: 3}},
        });
    }
    if (document.querySelector('.gallery-main-swiper')) {
        const thumbs = new Swiper('.gallery-thumbs-swiper', {
            spaceBetween: 8, slidesPerView: 5, freeMode: true, watchSlidesProgress: true,
        });
        new Swiper('.gallery-main-swiper', {
            loop: true,
            navigation: {nextEl: '.gallery-next', prevEl: '.gallery-prev'},
            thumbs: {swiper: thumbs},
        });
    }
});