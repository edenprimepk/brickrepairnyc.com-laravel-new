/**
 * Falcon Brickworks NYC front-end behaviour.
 * No framework, no jQuery: a handful of small, independent enhancements.
 */
(function () {
    'use strict';

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* ---------------------------------------------------------------
     * Mobile drawer
     * ------------------------------------------------------------- */
    const menu = document.getElementById('mobile-menu');

    if (menu) {
        const panel = menu.querySelector('[data-menu-panel]');
        const openButtons = document.querySelectorAll('[data-menu-open]');
        const closeButtons = menu.querySelectorAll('[data-menu-close]');
        let lastFocused = null;

        const openMenu = () => {
            lastFocused = document.activeElement;
            menu.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            requestAnimationFrame(() => panel.classList.remove('translate-x-full'));
            openButtons.forEach((button) => button.setAttribute('aria-expanded', 'true'));
            const firstLink = menu.querySelector('a, button');
            if (firstLink) firstLink.focus({ preventScroll: true });
        };

        const closeMenu = () => {
            panel.classList.add('translate-x-full');
            document.body.style.overflow = '';
            openButtons.forEach((button) => button.setAttribute('aria-expanded', 'false'));
            window.setTimeout(() => menu.classList.add('hidden'), prefersReducedMotion ? 0 : 300);
            if (lastFocused) lastFocused.focus({ preventScroll: true });
        };

        openButtons.forEach((button) => button.addEventListener('click', openMenu));
        closeButtons.forEach((button) => button.addEventListener('click', closeMenu));

        menu.addEventListener('click', (event) => {
            if (event.target.closest('a[href]')) closeMenu();
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !menu.classList.contains('hidden')) closeMenu();
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024 && !menu.classList.contains('hidden')) closeMenu();
        });
    }

    /* ---------------------------------------------------------------
     * Header elevation on scroll
     * ------------------------------------------------------------- */
    const header = document.getElementById('site-header');

    if (header) {
        const setElevation = () => {
            header.classList.toggle('is-stuck', window.scrollY > 8);
        };
        setElevation();
        window.addEventListener('scroll', setElevation, { passive: true });
    }

    /* ---------------------------------------------------------------
     * Reveal on scroll
     * ------------------------------------------------------------- */
    const revealTargets = document.querySelectorAll('[data-reveal]');

    if (revealTargets.length) {
        if (prefersReducedMotion || !('IntersectionObserver' in window)) {
            revealTargets.forEach((element) => element.classList.add('is-revealed'));
        } else {
            revealTargets.forEach((element) => element.classList.add('reveal'));

            const observer = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        if (!entry.isIntersecting) return;
                        entry.target.classList.add('is-revealed');
                        observer.unobserve(entry.target);
                    });
                },
                { rootMargin: '0px 0px -12% 0px', threshold: 0.08 }
            );

            revealTargets.forEach((element) => observer.observe(element));

            // Safety net: anything already on screen once images settle (deep links
            // such as the post-submit /#custom-form redirect) reveals immediately.
            window.addEventListener('load', () => {
                revealTargets.forEach((element) => {
                    const box = element.getBoundingClientRect();
                    if (box.top < window.innerHeight && box.bottom > 0) {
                        element.classList.add('is-revealed');
                    }
                });
            });
        }
    }

    /* ---------------------------------------------------------------
     * Review carousel: one card per step
     *
     * The track is a native scroll-snap container, so touch swipe, trackpad
     * and keyboard scrolling already work. This adds arrows, dots and a
     * timed advance on top, and wraps round at either end.
     * ------------------------------------------------------------- */
    document.querySelectorAll('[data-carousel]').forEach((carousel) => {
        const track = carousel.querySelector('[data-carousel-track]');
        if (!track || track.children.length < 2) return;

        const items = Array.from(track.children);
        const dotsWrap = carousel.querySelector('[data-carousel-dots]');
        let dots = [];
        let timer = null;

        // Distance between two neighbouring cards, gap included.
        const step = () => items[1].offsetLeft - items[0].offsetLeft || track.clientWidth;
        // Last position that still fills the track (two cards visible on desktop).
        const lastStop = () => Math.max(0, Math.round((track.scrollWidth - track.clientWidth) / step()));
        const current = () => Math.round(track.scrollLeft / step());

        const go = (index) => {
            const last = lastStop();
            const next = index > last ? 0 : index < 0 ? last : index;
            track.scrollTo({ left: next * step(), behavior: prefersReducedMotion ? 'auto' : 'smooth' });
        };

        const markDots = () => {
            const active = current();
            dots.forEach((dot, i) => dot.setAttribute('aria-current', i === active ? 'true' : 'false'));
        };

        const buildDots = () => {
            if (!dotsWrap) return;
            const count = lastStop() + 1;
            if (count === dots.length) return;
            dotsWrap.textContent = '';
            dots = [];
            for (let i = 0; i < count; i += 1) {
                const dot = document.createElement('button');
                dot.type = 'button';
                dot.setAttribute('data-carousel-dot', '');
                dot.setAttribute('aria-label', 'Show review ' + (i + 1));
                dot.appendChild(document.createElement('span'));
                dot.addEventListener('click', () => {
                    go(i);
                    start();
                });
                dotsWrap.appendChild(dot);
                dots.push(dot);
            }
            markDots();
        };

        const stop = () => {
            if (timer) window.clearInterval(timer);
            timer = null;
        };
        const start = () => {
            stop();
            if (prefersReducedMotion) return;
            timer = window.setInterval(() => go(current() + 1), 5000);
        };

        carousel.querySelectorAll('[data-carousel-prev]').forEach((button) =>
            button.addEventListener('click', () => {
                go(current() - 1);
                start();
            })
        );
        carousel.querySelectorAll('[data-carousel-next]').forEach((button) =>
            button.addEventListener('click', () => {
                go(current() + 1);
                start();
            })
        );

        let frame = null;
        track.addEventListener(
            'scroll',
            () => {
                if (frame) return;
                frame = window.requestAnimationFrame(() => {
                    frame = null;
                    markDots();
                });
            },
            { passive: true }
        );

        // Hands off while the visitor is reading or dragging.
        carousel.addEventListener('mouseenter', stop);
        carousel.addEventListener('mouseleave', start);
        carousel.addEventListener('focusin', stop);
        carousel.addEventListener('focusout', start);
        track.addEventListener('touchstart', stop, { passive: true });
        track.addEventListener('touchend', start, { passive: true });

        window.addEventListener('resize', () => {
            buildDots();
            markDots();
        });

        buildDots();
        start();
    });

    /* ---------------------------------------------------------------
     * Gallery lightbox
     * ------------------------------------------------------------- */
    const lightbox = document.getElementById('lightbox');

    if (lightbox) {
        const image = lightbox.querySelector('[data-lightbox-image]');
        const caption = lightbox.querySelector('[data-lightbox-caption]');
        const triggers = Array.from(document.querySelectorAll('[data-lightbox-trigger]'));
        let current = 0;
        let lastFocused = null;

        const render = (next) => {
            current = (next + triggers.length) % triggers.length;
            const trigger = triggers[current];
            image.src = trigger.dataset.lightboxTrigger;
            image.alt = trigger.dataset.lightboxCaption || '';
            caption.textContent = trigger.dataset.lightboxCaption || '';
        };

        const open = (i) => {
            lastFocused = document.activeElement;
            render(i);
            lightbox.classList.remove('hidden');
            lightbox.classList.add('flex');
            document.body.style.overflow = 'hidden';
            lightbox.querySelector('[data-lightbox-close]').focus({ preventScroll: true });
        };

        const close = () => {
            lightbox.classList.remove('flex');
            lightbox.classList.add('hidden');
            document.body.style.overflow = '';
            if (lastFocused) lastFocused.focus({ preventScroll: true });
        };

        triggers.forEach((trigger, i) =>
            trigger.addEventListener('click', (event) => {
                event.preventDefault();
                open(i);
            })
        );

        lightbox.querySelectorAll('[data-lightbox-close]').forEach((button) =>
            button.addEventListener('click', close)
        );
        lightbox.querySelectorAll('[data-lightbox-step]').forEach((button) =>
            button.addEventListener('click', () => render(current + Number(button.dataset.lightboxStep)))
        );

        document.addEventListener('keydown', (event) => {
            if (lightbox.classList.contains('hidden')) return;
            if (event.key === 'Escape') close();
            if (event.key === 'ArrowRight') render(current + 1);
            if (event.key === 'ArrowLeft') render(current - 1);
        });
    }

    /* ---------------------------------------------------------------
     * FAQ accordion: only one panel open at a time
     * ------------------------------------------------------------- */
    document.querySelectorAll('[data-accordion]').forEach((group) => {
        const items = Array.from(group.querySelectorAll('details'));
        items.forEach((item) =>
            item.addEventListener('toggle', () => {
                if (!item.open) return;
                items.forEach((other) => {
                    if (other !== item) other.open = false;
                });
            })
        );
    });
})();
