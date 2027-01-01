/* ==========================================================================
   ApnaNest Homepage — Lightweight Zero-Dependency Motion Controller
   Uses IntersectionObserver + rAF. Strictly respects prefers-reduced-motion.
   ========================================================================== */
(function () {
    'use strict';

    const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const isMobile = window.matchMedia && window.matchMedia('(max-width: 767px)').matches;
    const isFinePointer = window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches;

    if (prefersReduced) return;

    const root = document.documentElement;
    root.classList.add('an-motion-init');

    function init() {
        setupHeroWordReveal();
        setupHeroParallax();
        setupScrollReveals();
        setupPriceCountUp();
        setupHeartPop();
        setupMagneticButtons();
    }

    /* ── 1. Hero Heading Word-by-Word Masked Reveal ── */
    function setupHeroWordReveal() {
        const heading = document.querySelector('.market-hero h1');
        if (heading && !heading.dataset.anSplit) {
            heading.dataset.anSplit = '1';
            let wordIdx = 0;

            const wrapNode = (node) => {
                if (node.nodeType === Node.TEXT_NODE) {
                    const parts = node.textContent.split(/(\s+)/);
                    const frag = document.createDocumentFragment();
                    parts.forEach((part) => {
                        if (!part) return;
                        if (/^\s+$/.test(part)) {
                            frag.appendChild(document.createTextNode(part));
                        } else {
                            const mask = document.createElement('span');
                            mask.className = 'an-word-mask';
                            const inner = document.createElement('span');
                            inner.className = 'an-word-inner';
                            inner.textContent = part;
                            inner.style.transitionDelay = (wordIdx * 55) + 'ms';
                            wordIdx++;
                            mask.appendChild(inner);
                            frag.appendChild(mask);
                        }
                    });
                    return frag;
                }
                if (node.nodeType === Node.ELEMENT_NODE && node.tagName !== 'BR') {
                    const clone = node.cloneNode(false);
                    Array.from(node.childNodes).forEach((child) => clone.appendChild(wrapNode(child)));
                    return clone;
                }
                return node.cloneNode(true);
            };

            const nextFrag = document.createDocumentFragment();
            Array.from(heading.childNodes).forEach((child) => nextFrag.appendChild(wrapNode(child)));
            heading.innerHTML = '';
            heading.appendChild(nextFrag);
        }

        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                document.querySelector('.market-hero')?.classList.add('an-hero-ready');
            });
        });
    }

    /* ── 2. Subtle Hero Scroll Parallax (Desktop / Tablet only) ── */
    function setupHeroParallax() {
        if (isMobile) return;
        const hero = document.querySelector('.market-hero');
        const slider = document.querySelector('.market-hero-slider');
        if (!hero || !slider) return;

        let ticking = false;
        const onScroll = () => {
            if (ticking) return;
            ticking = true;
            requestAnimationFrame(() => {
                const y = window.scrollY;
                const heroH = hero.offsetHeight || 600;
                if (y <= heroH * 1.2) {
                    const shift = Math.min(48, y * 0.12);
                    slider.style.setProperty('--an-hero-parallax', shift.toFixed(1) + 'px');
                }
                ticking = false;
            });
        };
        window.addEventListener('scroll', onScroll, { passive: true });
    }

    /* ── 3. Staggered Scroll Reveals & Clip-Path Masks ── */
    function setupScrollReveals() {
        const groups = [
            { sel: '.apna-cat-grid > *', stagger: 75, cls: 'an-reveal' },
            { sel: '.apna-prop-grid > *, .apna-featured-grid > *', stagger: 70, cls: 'an-reveal' },
            { sel: '.apna-comm-grid > *', stagger: 80, cls: 'an-reveal' },
            { sel: '.apna-budget-grid > *', stagger: 60, cls: 'an-reveal' },
            { sel: '.apna-steps-grid > *', stagger: 120, cls: 'an-reveal' },
            { sel: '.apna-locality-grid > *', stagger: 55, cls: 'an-reveal' },
            { sel: '.apna-dark-grid > *', stagger: 80, cls: 'an-reveal' },
            { sel: '.apna-home-blog-grid > *', stagger: 85, cls: 'an-reveal' },
            { sel: '.apna-faq-grid-2 > *', stagger: 55, cls: 'an-reveal' },
            { sel: '.apna-cta-box, .market-owner-banner .owner-banner-content, .site-footer .footer-col, footer .grid > div', stagger: 70, cls: 'an-reveal' },
            { sel: '.apna-prop-card img, .apna-comm-card img, .apna-blog-card-media', stagger: 60, cls: 'an-clip-reveal' },
        ];

        const targets = [];

        groups.forEach(({ sel, stagger, cls }) => {
            const nodes = document.querySelectorAll(sel);
            nodes.forEach((el, idx) => {
                if (el.classList.contains(cls)) return;
                el.classList.add(cls);
                const delay = Math.min(idx * stagger, 420);
                el.style.setProperty('--an-delay', (isMobile ? Math.round(delay * 0.5) : delay) + 'ms');
                targets.push(el);
            });
        });

        const stepsGrid = document.querySelector('.apna-steps-grid');
        if (stepsGrid) targets.push(stepsGrid);

        if (!('IntersectionObserver' in window)) {
            targets.forEach((el) => el.classList.add('is-inview'));
            return;
        }

        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-inview');
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

        targets.forEach((el) => observer.observe(el));
    }

    /* ── 4. Property Price Count-Up (Triggered once on scroll) ── */
    function setupPriceCountUp() {
        const priceEls = Array.from(document.querySelectorAll('.apna-prop-price, .apna-comm-price')).filter(el => /₹\s*[\d,]+/.test(el.textContent));
        if (!priceEls.length || !('IntersectionObserver' in window)) return;

        const animatePrice = (el) => {
            if (el.dataset.anCounted) return;
            el.dataset.anCounted = '1';

            const original = el.innerHTML;
            const match = el.textContent.match(/₹\s*([\d,]+)/);
            if (!match) return;

            const targetNum = parseInt(match[1].replace(/,/g, ''), 10);
            if (!Number.isFinite(targetNum) || targetNum <= 0) return;

            const rawText = match[0];
            const start = performance.now();
            const duration = 780;

            const step = (now) => {
                const progress = Math.min(1, (now - start) / duration);
                const eased = 1 - Math.pow(1 - progress, 3);
                const current = Math.round(targetNum * eased);
                el.innerHTML = original.replace(rawText, '₹' + current.toLocaleString('en-IN'));
                if (progress < 1) {
                    requestAnimationFrame(step);
                } else {
                    el.innerHTML = original;
                }
            };
            requestAnimationFrame(step);
        };

        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    animatePrice(entry.target);
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.35 });

        priceEls.forEach((el) => observer.observe(el));
    }

    /* ── 5. Delightful Wishlist Heart Pop ── */
    function setupHeartPop() {
        document.addEventListener('click', (e) => {
            const btn = e.target.closest('button[onclick*="toggleWishlist"], .wishlist-btn, [id^="wishlist-btn-"]');
            if (!btn) return;
            btn.classList.remove('an-heart-pop');
            void btn.offsetWidth;
            btn.classList.add('an-heart-pop');
        }, { passive: true });
    }

    /* ── 6. Subtle Magnetic Button Hover (Desktop pointer only) ── */
    function setupMagneticButtons() {
        if (!isFinePointer) return;
        const buttons = document.querySelectorAll('.market-owner-banner a.owner-btn-primary, .market-owner-banner a[href*="register"], .apna-cta-primary');
        buttons.forEach((btn) => {
            btn.classList.add('an-magnetic');
            btn.addEventListener('mousemove', (e) => {
                const rect = btn.getBoundingClientRect();
                const x = ((e.clientX - rect.left) / rect.width - 0.5) * 10;
                const y = ((e.clientY - rect.top) / rect.height - 0.5) * 8;
                btn.style.transform = `translate3d(${x.toFixed(1)}px, ${y.toFixed(1)}px, 0)`;
            });
            btn.addEventListener('mouseleave', () => {
                btn.style.transform = '';
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
