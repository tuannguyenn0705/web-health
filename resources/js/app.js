// Halewell Health — Interactive Motion, Scroll Reveal, Counters & Reading Progress Engine
document.addEventListener('DOMContentLoaded', () => {
    // 1. Staggered Scroll-Reveal Observer
    const revealEls = document.querySelectorAll('[data-reveal]');
    if ('IntersectionObserver' in window && revealEls.length > 0) {
        const revealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    const delay = parseInt(entry.target.getAttribute('data-reveal-delay') || '0', 10);
                    if (delay > 0) {
                        setTimeout(() => entry.target.classList.add('is-visible'), delay);
                    } else {
                        entry.target.classList.add('is-visible');
                    }
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08, rootMargin: '0px 0px -30px 0px' });

        revealEls.forEach((el) => revealObserver.observe(el));
    } else {
        revealEls.forEach((el) => el.classList.add('is-visible'));
    }

    // 2. Animated Clinical Stat Counters
    const counterEls = document.querySelectorAll('[data-count]');
    if ('IntersectionObserver' in window && counterEls.length > 0) {
        const countObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                const target = parseFloat(el.getAttribute('data-count') || '0');
                const suffix = el.getAttribute('data-suffix') || '';
                const prefix = el.getAttribute('data-prefix') || '';
                const decimals = parseInt(el.getAttribute('data-decimals') || '0', 10);
                const duration = 1200;
                const startTime = performance.now();

                function tick(now) {
                    const elapsed = Math.min(1, (now - startTime) / duration);
                    const eased = 1 - Math.pow(1 - elapsed, 3);
                    const current = target * eased;
                    const formatted = decimals > 0
                        ? current.toFixed(decimals)
                        : Math.round(current).toLocaleString();
                    el.textContent = prefix + formatted + suffix;
                    if (elapsed < 1) {
                        requestAnimationFrame(tick);
                    }
                }
                requestAnimationFrame(tick);
                observer.unobserve(el);
            });
        }, { threshold: 0.35 });

        counterEls.forEach((el) => countObserver.observe(el));
    }

    // 3. Article Reading Progress Bar & Floating Back-to-Top Button
    const progressBar = document.getElementById('readingProgressBar');
    const backToTopBtn = document.getElementById('halewellBackToTop');

    window.addEventListener('scroll', () => {
        const scrollTop = window.scrollY;
        const docHeight = document.documentElement.scrollHeight - window.innerHeight;

        if (progressBar && docHeight > 100) {
            const pct = Math.min(100, Math.max(0, (scrollTop / docHeight) * 100));
            progressBar.style.width = pct + '%';
        }

        if (backToTopBtn) {
            if (scrollTop > 480) {
                backToTopBtn.classList.remove('opacity-0', 'translate-y-4', 'pointer-events-none');
                backToTopBtn.classList.add('opacity-100', 'translate-y-0');
            } else {
                backToTopBtn.classList.add('opacity-0', 'translate-y-4', 'pointer-events-none');
                backToTopBtn.classList.remove('opacity-100', 'translate-y-0');
            }
        }
    }, { passive: true });
});
