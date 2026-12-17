document.addEventListener('DOMContentLoaded', () => {
    // Mobile navigation toggle
    const navToggle = document.querySelector('[data-nav-toggle]');
    const mainNav = document.querySelector('[data-main-nav]');
    if (navToggle && mainNav) {
        navToggle.addEventListener('click', () => {
            const isOpen = mainNav.classList.toggle('open');
            navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    }

    // FAQ accordion
    document.querySelectorAll('.faq-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            const item = btn.closest('.faq-item');
            if (!item) return;
            const isOpen = item.classList.toggle('open');
            btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            const sign = btn.querySelector('.faq-sign');
            if (sign) sign.textContent = isOpen ? '−' : '+';
        });
    });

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
