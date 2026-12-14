const onReady = (fn) => {
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', fn);
    } else {
        fn();
    }
};

onReady(() => {
    const menuBtn = document.querySelector('[data-menu-btn]');
    const mobileMenu = document.querySelector('[data-mobile-menu]');

    if (menuBtn && mobileMenu) {
        menuBtn.addEventListener('click', () => {
            const open = mobileMenu.classList.toggle('hidden');
            menuBtn.setAttribute('aria-expanded', String(!open));
        });
    }

    const header = document.querySelector('[data-site-header]');
    const onScroll = () => {
        if (!header) return;
        header.classList.toggle('shadow-lg', window.scrollY > 10);
        header.classList.toggle('shadow-navy/10', window.scrollY > 10);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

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
                const duration = 1400;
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

    const track = document.querySelector('[data-testimonial-track]');
    if (track) {
        const slides = track.children.length;
        let index = 0;
        const show = () => {
            track.style.transform = `translateX(-${index * 100}%)`;
            document.querySelectorAll('[data-testimonial-dot]').forEach((dot, i) => {
                dot.classList.toggle('bg-gold', i === index);
                dot.classList.toggle('bg-navy/20', i !== index);
                dot.classList.toggle('w-8', i === index);
                dot.classList.toggle('w-3', i !== index);
            });
        };
        const nextBtn = document.querySelector('[data-testimonial-next]');
        const prevBtn = document.querySelector('[data-testimonial-prev]');
        if (nextBtn) nextBtn.addEventListener('click', () => { index = (index + 1) % slides; show(); });
        if (prevBtn) prevBtn.addEventListener('click', () => { index = (index - 1 + slides) % slides; show(); });
        document.querySelectorAll('[data-testimonial-dot]').forEach((dot, i) => {
            dot.addEventListener('click', () => { index = i; show(); });
        });
        setInterval(() => { index = (index + 1) % slides; show(); }, 6000);
        show();
    }

    const filterButtons = document.querySelectorAll('[data-filter-btn]');
    if (filterButtons.length) {
        filterButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                filterButtons.forEach((b) => b.classList.remove('active'));
                btn.classList.add('active');
                const filter = btn.dataset.filterBtn;
                document.querySelectorAll('[data-filter-item]').forEach((item) => {
                    const showItem = filter === 'all' || item.dataset.filterItem === filter;
                    item.classList.toggle('hidden', !showItem);
                });
            });
        });
    }

    const backTop = document.querySelector('[data-back-top]');
    if (backTop) {
        window.addEventListener('scroll', () => {
            backTop.classList.toggle('hidden', window.scrollY < 600);
        }, { passive: true });
        backTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    }
});
