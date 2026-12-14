import * as bootstrap from 'bootstrap';

window.bootstrap = bootstrap;

const onReady = (fn) => {
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', fn);
    } else {
        fn();
    }
};

onReady(() => {
    const navbar = document.querySelector('[data-main-navbar]');
    const backTop = document.querySelector('[data-back-top]');

    const onScroll = () => {
        const scrolled = window.scrollY > 10;
        if (navbar) navbar.classList.toggle('navbar-scrolled', scrolled);
        if (backTop) backTop.classList.toggle('show', window.scrollY > 600);
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    if (backTop) {
        backTop.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    const collapseEl = document.querySelector('[data-mobile-nav]');
    if (collapseEl) {
        collapseEl.querySelectorAll('.nav-link').forEach((link) => {
            link.addEventListener('click', () => {
                const instance = bootstrap.Collapse.getInstance(collapseEl);
                if (instance) instance.hide();
            });
        });
    }

    const revealObserver = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    revealObserver.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.12 }
    );
    document.querySelectorAll('.reveal').forEach((el) => revealObserver.observe(el));

    const counterObserver = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                counterObserver.unobserve(el);
                const target = Number(el.dataset.counter || 0);
                const duration = 1500;
                const start = performance.now();
                const tick = (now) => {
                    const progress = Math.min((now - start) / duration, 1);
                    el.textContent = Math.round(target * progress).toLocaleString();
                    if (progress < 1) requestAnimationFrame(tick);
                };
                requestAnimationFrame(tick);
            });
        },
        { threshold: 0.4 }
    );
    document.querySelectorAll('[data-counter]').forEach((el) => counterObserver.observe(el));

    document.querySelectorAll('[data-current-year]').forEach((el) => {
        el.textContent = new Date().getFullYear();
    });

    document.querySelectorAll('form[data-bootstrap-validate]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });
});
