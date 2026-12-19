document.addEventListener('DOMContentLoaded', () => {
    // Sticky header scroll elevation
    const header = document.querySelector('.site-header');
    if (header) {
        const updateHeaderScroll = () => {
            header.classList.toggle('is-scrolled', window.scrollY > 12);
        };
        updateHeaderScroll();
        window.addEventListener('scroll', updateHeaderScroll, { passive: true });
    }

    // Progressive scroll-reveal animations with staggered sibling delay
    const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (!prefersReducedMotion && 'IntersectionObserver' in window) {
        document.documentElement.classList.add('js-anim');
        const revealTargets = Array.from(document.querySelectorAll(
            '.room-card, .area-card, .intent-card, .benefit-card, .faq-item, .stat-pill, .locality-circle-item, [data-reveal-item]'
        ));
        revealTargets.forEach((el) => {
            if (!el.classList.contains('reveal-item')) {
                el.classList.add('reveal-item');
            }
            const siblings = el.parentElement ? Array.from(el.parentElement.children) : [];
            const idx = Math.max(0, siblings.indexOf(el));
            el.style.setProperty('--reveal-delay', `${Math.min(idx % 6, 5) * 55}ms`);
        });

        const revealVisibleAboveFold = () => {
            revealTargets.forEach((el) => {
                if (el.classList.contains('is-visible')) return;
                const rect = el.getBoundingClientRect();
                if (rect.top < window.innerHeight + 220) {
                    el.classList.add('is-visible');
                }
            });
        };

        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.01, rootMargin: '600px 0px 240px 0px' });

        revealTargets.forEach((el) => observer.observe(el));
        revealVisibleAboveFold();
        window.addEventListener('scroll', revealVisibleAboveFold, { passive: true });
        window.addEventListener('scrollend', revealVisibleAboveFold, { passive: true });
        window.addEventListener('resize', revealVisibleAboveFold, { passive: true });
    }

    // Subtle hero count-up animation
    document.querySelectorAll('[data-count]').forEach((el) => {
        const target = parseInt(el.getAttribute('data-count') || '0', 10);
        if (!target || prefersReducedMotion) return;
        const duration = 700;
        const start = performance.now();
        const step = (now) => {
            const p = Math.min(1, (now - start) / duration);
            const eased = 1 - Math.pow(1 - p, 3);
            el.textContent = String(Math.max(1, Math.round(target * eased)));
            if (p < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
    });

    // Mobile navigation drawer & expandable Areas submenu
    const navToggle = document.querySelector('[data-nav-toggle]');
    const mainNav = document.querySelector('[data-main-nav]');
    if (navToggle && mainNav) {
        const closeMenu = () => {
            mainNav.classList.remove('open');
            navToggle.setAttribute('aria-expanded', 'false');
            navToggle.setAttribute('aria-label', 'Open menu');
        };

        navToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            const isOpen = mainNav.classList.toggle('open');
            navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            navToggle.setAttribute('aria-label', isOpen ? 'Close menu' : 'Open menu');
        });

        document.addEventListener('click', (e) => {
            if (!mainNav.classList.contains('open')) return;
            if (!mainNav.contains(e.target) && !navToggle.contains(e.target)) {
                closeMenu();
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && mainNav.classList.contains('open')) {
                closeMenu();
            }
        });
    }

    document.querySelectorAll('[data-subnav-toggle]').forEach((subBtn) => {
        subBtn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            const drop = subBtn.closest('[data-nav-dropdown]');
            if (!drop) return;
            const isOpen = drop.classList.toggle('open');
            subBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    });

    // Quick room updates alert bar -> prefilled WhatsApp inquiry if text entered
    const alertForm = document.querySelector('[data-wa-alerts-form]');
    if (alertForm) {
        alertForm.addEventListener('submit', (e) => {
            const input = alertForm.querySelector('input[name="q"]');
            const val = input ? input.value.trim() : '';
            if (!val) return;
            const waPhone = alertForm.getAttribute('data-wa-phone') || '918837396279';
            e.preventDefault();
            const text = encodeURIComponent(`Namaste! Mujhe Varanasi room alerts chahiye: ${val}`);
            window.open(`https://wa.me/${waPhone}?text=${text}`, '_blank', 'noopener');
        });
    }

    // FAQ accordion (chevron rotation handled by CSS .faq-item.open)
    document.querySelectorAll('.faq-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            const item = btn.closest('.faq-item');
            if (!item) return;
            const isOpen = item.classList.toggle('open');
            btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    });

    // Landing page instant property type filter & rent sorter
    const qfBar = document.querySelector('[data-quick-filter]');
    const qfGrid = document.querySelector('[data-filter-grid]');
    if (qfBar && qfGrid) {
        const cards = Array.from(qfGrid.querySelectorAll('[data-property-card]'));
        cards.forEach((c, idx) => { c.dataset.origOrder = String(idx); });

        qfBar.querySelectorAll('[data-filter-type]').forEach((btn) => {
            btn.addEventListener('click', () => {
                qfBar.querySelectorAll('[data-filter-type]').forEach((b) => b.classList.remove('active'));
                btn.classList.add('active');
                const target = btn.getAttribute('data-filter-type') || 'all';
                cards.forEach((card) => {
                    const show = target === 'all' || card.getAttribute('data-type') === target;
                    card.style.display = show ? '' : 'none';
                });
            });
        });

        const sortSel = qfBar.querySelector('[data-sort-select]');
        if (sortSel) {
            sortSel.addEventListener('change', () => {
                const mode = sortSel.value;
                const sorted = [...cards].sort((a, b) => {
                    if (mode === 'rent_asc') return Number(a.dataset.rent || 0) - Number(b.dataset.rent || 0);
                    if (mode === 'rent_desc') return Number(b.dataset.rent || 0) - Number(a.dataset.rent || 0);
                    return Number(a.dataset.origOrder || 0) - Number(b.dataset.origOrder || 0);
                });
                sorted.forEach((c) => qfGrid.appendChild(c));
            });
        }
    }

    // Room gallery switcher & lightbox
    const mainImg = document.getElementById('galleryMainImg');
    const thumbs = document.querySelectorAll('[data-gallery-thumb]');
    if (mainImg && thumbs.length > 0) {
        thumbs.forEach((thumbBtn) => {
            thumbBtn.addEventListener('click', () => {
                const src = thumbBtn.getAttribute('data-src');
                if (!src) return;
                mainImg.src = src;
                thumbs.forEach((t) => t.classList.remove('active'));
                thumbBtn.classList.add('active');
            });
        });
    }

    const galleryTrigger = document.getElementById('galleryMainBox');
    const lightbox = document.getElementById('imageLightbox');
    const lightboxImg = document.getElementById('lightboxImg');
    const lightboxClose = document.getElementById('lightboxClose');
    if (galleryTrigger && mainImg && lightbox && lightboxImg) {
        galleryTrigger.addEventListener('click', () => {
            lightboxImg.src = mainImg.src;
            lightbox.classList.add('open');
        });
        const closeBox = () => lightbox.classList.remove('open');
        if (lightboxClose) lightboxClose.addEventListener('click', closeBox);
        lightbox.addEventListener('click', (e) => {
            if (e.target === lightbox) closeBox();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeBox();
        });
    }

    // Upload count hint on file inputs
    document.querySelectorAll('input[type="file"][data-max-files]').forEach((input) => {
        input.addEventListener('change', () => {
            const max = parseInt(input.getAttribute('data-max-files') || '4', 10);
            if (input.files && input.files.length > max) {
                alert(`Maximum ${max} images allowed. Only the first ${max} will be processed.`);
            }
        });
    });
});
