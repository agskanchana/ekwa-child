/**
 * Ekwa Child Theme — Frontend JavaScript.
 *
 * Common JS for the child theme. Add site-specific interactivity,
 * scroll effects, animations, and custom behavior here.
 *
 * @package ekwa-child
 */
/* ==========================================================================
   WALDEN DENTAL – SCRIPTS
   ========================================================================== */

document.addEventListener('DOMContentLoaded', () => {

    

    /* ---- Scroll Reveal (IntersectionObserver) ---- */
    const revealEls = document.querySelectorAll('.reveal');

    if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    io.unobserve(entry.target);
                }
            });
        }, {
            rootMargin: '0px 0px -60px 0px',
            threshold: 0.12
        });

        revealEls.forEach(el => io.observe(el));
    } else {
        // Fallback for old browsers
        revealEls.forEach(el => el.classList.add('visible'));
    }

    /* ---- Smooth anchor scrolling offset for sticky header ---- */
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;
            const target = document.querySelector(targetId);
            if (!target) return;
            e.preventDefault();
            const headerH = header.offsetHeight || 80;
            const top = target.getBoundingClientRect().top + window.pageYOffset - headerH - 16;
            window.scrollTo({ top, behavior: 'smooth' });
        });
    });

    /* ---- Mobile Call Popup ---- */
    const callBtn = document.getElementById('mobileCallBtn');
    const callPopup = document.getElementById('callPopup');
    const callOverlay = document.getElementById('callPopupOverlay');
    const callClose = document.getElementById('callPopupClose');

    function openCallPopup() {
        callOverlay.classList.add('active');
        callPopup.classList.add('active');
    }
    function closeCallPopup() {
        callPopup.classList.remove('active');
        callOverlay.classList.remove('active');
    }

    if (callBtn) callBtn.addEventListener('click', openCallPopup);
    if (callClose) callClose.addEventListener('click', closeCallPopup);
    if (callOverlay) callOverlay.addEventListener('click', closeCallPopup);

    /* ---- Scroll to Top Button ---- */
    const scrollTopBtn = document.getElementById('scrollTopBtn');
    if (scrollTopBtn) {
        scrollTopBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }
});
