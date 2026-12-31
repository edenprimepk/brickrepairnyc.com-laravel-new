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
            header.classList.toggle('shadow-card', window.scrollY > 8);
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
     * Testimonial slider
     * ------------------------------------------------------------- */
    const slider = document.querySelector('[data-slider]');

    if (slider) {
        const slides = Array.from(slider.querySelectorAll('[data-slide]'));
        const dots = Array.from(slider.querySelectorAll('[data-slide-to]'));
        const total = slides.length;
        let index = 0;
        let timer = null;

        const show = (next) => {
            index = (next + total) % total;
            slides.forEach((slide, i) => {
                const active = i === index;
                slide.classList.toggle('opacity-0', !active);
                slide.classList.toggle('pointer-events-none', !active);
                slide.classList.toggle('translate-y-3', !active);
                slide.setAttribute('aria-hidden', active ? 'false' : 'true');
            });
            dots.forEach((dot, i) => {
                const active = i === index;
                // The button is the (accessible-size) hit area; the span is the dot.
                const mark = dot.querySelector('[data-slide-dot]') || dot;
                mark.classList.toggle('w-8', active);
                mark.classList.toggle('bg-amber-500', active);
                mark.classList.toggle('w-2.5', !active);
                mark.classList.toggle('bg-ink-950/20', !active);
                dot.setAttribute('aria-current', active ? 'true' : 'false');
            });
        };

        const start = () => {
            if (prefersReducedMotion) return;
            stop();
            timer = window.setInterval(() => show(index + 1), 7000);
        };
        const stop = () => {
            if (timer) window.clearInterval(timer);
            timer = null;
        };

        dots.forEach((dot, i) =>
            dot.addEventListener('click', () => {
                show(i);
                start();
            })
        );

        slider.querySelectorAll('[data-slide-step]').forEach((button) =>
            button.addEventListener('click', () => {
                show(index + Number(button.dataset.slideStep));
                start();
            })
        );

        slider.addEventListener('mouseenter', stop);
        slider.addEventListener('mouseleave', start);
        slider.addEventListener('focusin', stop);

        show(0);
        start();
    }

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
            document.body.style.overflow = 'hidden';
            lightbox.querySelector('[data-lightbox-close]').focus({ preventScroll: true });
        };

        const close = () => {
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
