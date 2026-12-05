document.addEventListener('DOMContentLoaded', () => {
    document.documentElement.classList.add('js-ready');

    initThemeToggle();
    initMobileMenu();
    initHeroCarousel();
    initQuickViewModal();
    initLoadingForms();
    initDemoQuickFill();
    initScrollReveal();
});

function initThemeToggle() {
    const buttons = document.querySelectorAll('[data-theme-toggle]');
    if (!buttons.length) {
        return;
    }

    const syncState = () => {
        const isDark = document.documentElement.classList.contains('dark');
        buttons.forEach((button) => {
            button.setAttribute('aria-pressed', String(isDark));
            button.setAttribute('aria-label', isDark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');
            const label = button.querySelector('[data-theme-label]');
            if (label) {
                label.textContent = isDark ? 'Terang' : 'Gelap';
            }
            const sunIcon = button.querySelector('[data-icon-sun]');
            const moonIcon = button.querySelector('[data-icon-moon]');
            if (sunIcon && moonIcon) {
                sunIcon.classList.toggle('hidden', !isDark);
                moonIcon.classList.toggle('hidden', isDark);
            }
        });
    };

    syncState();

    buttons.forEach((button) => {
        button.addEventListener('click', () => {
            const nextDark = !document.documentElement.classList.contains('dark');
            document.documentElement.classList.toggle('dark', nextDark);
            try {
                localStorage.setItem('simakomputer-theme', nextDark ? 'dark' : 'light');
            } catch {
                // Ignore storage errors in restricted contexts.
            }
            syncState();
        });
    });
}

function initMobileMenu() {
    const toggle = document.querySelector('[data-mobile-menu-toggle]');
    const drawer = document.querySelector('[data-mobile-menu]');
    if (!toggle || !drawer) {
        return;
    }

    const setOpen = (open) => {
        drawer.classList.toggle('hidden', !open);
        toggle.setAttribute('aria-expanded', String(open));
        toggle.setAttribute('aria-label', open ? 'Tutup menu navigasi' : 'Buka menu navigasi');
    };

    toggle.addEventListener('click', () => {
        const isOpen = !drawer.classList.contains('hidden');
        setOpen(!isOpen);
    });

    drawer.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => setOpen(false));
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !drawer.classList.contains('hidden')) {
            setOpen(false);
            toggle.focus();
        }
    });
}

function initHeroCarousel() {
    const carousel = document.querySelector('[data-hero-carousel]');
    if (!carousel) {
        return;
    }

    const slides = Array.from(carousel.querySelectorAll('[data-carousel-slide]'));
    const dots = Array.from(carousel.querySelectorAll('[data-carousel-dot]'));
    const prevBtn = carousel.querySelector('[data-carousel-prev]');
    const nextBtn = carousel.querySelector('[data-carousel-next]');
    const pauseBtn = carousel.querySelector('[data-carousel-pause]');
    const counter = carousel.querySelector('[data-carousel-counter]');

    if (slides.length <= 1) {
        return;
    }

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let activeIndex = 0;
    let isPaused = prefersReducedMotion;
    let timerId = null;

    const showSlide = (index) => {
        activeIndex = (index + slides.length) % slides.length;
        slides.forEach((slide, i) => {
            const active = i === activeIndex;
            slide.classList.toggle('is-active', active);
            slide.setAttribute('aria-hidden', String(!active));
        });
        dots.forEach((dot, i) => {
            const active = i === activeIndex;
            dot.setAttribute('aria-selected', String(active));
            dot.classList.toggle('bg-white', active);
            dot.classList.toggle('w-7', active);
            dot.classList.toggle('bg-white/45', !active);
            dot.classList.toggle('w-2.5', !active);
        });
        if (counter) {
            counter.textContent = `${activeIndex + 1} / ${slides.length}`;
        }
    };

    const syncPauseButton = () => {
        if (!pauseBtn) {
            return;
        }
        pauseBtn.setAttribute('aria-pressed', String(isPaused));
        pauseBtn.textContent = isPaused ? 'Putar' : 'Jeda';
    };

    const stopAuto = () => {
        if (timerId !== null) {
            window.clearInterval(timerId);
            timerId = null;
        }
    };

    const startAuto = () => {
        stopAuto();
        if (!isPaused) {
            timerId = window.setInterval(() => {
                showSlide(activeIndex + 1);
            }, 6000);
        }
    };

    prevBtn?.addEventListener('click', () => {
        showSlide(activeIndex - 1);
        startAuto();
    });

    nextBtn?.addEventListener('click', () => {
        showSlide(activeIndex + 1);
        startAuto();
    });

    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => {
            showSlide(index);
            startAuto();
        });
    });

    pauseBtn?.addEventListener('click', () => {
        isPaused = !isPaused;
        syncPauseButton();
        if (isPaused) {
            stopAuto();
        } else {
            startAuto();
        }
    });

    carousel.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowLeft') {
            showSlide(activeIndex - 1);
            startAuto();
        } else if (event.key === 'ArrowRight') {
            showSlide(activeIndex + 1);
            startAuto();
        }
    });

    showSlide(0);
    syncPauseButton();
    startAuto();
}

function initQuickViewModal() {
    const modal = document.querySelector('[data-quickview-modal]');
    if (!modal) {
        return;
    }

    const triggers = document.querySelectorAll('[data-quickview-trigger]');
    const closeButtons = modal.querySelectorAll('[data-quickview-close]');
    const imgEl = modal.querySelector('[data-qv-image]');
    const brandEl = modal.querySelector('[data-qv-brand]');
    const titleEl = modal.querySelector('[data-qv-title]');
    const generationEl = modal.querySelector('[data-qv-generation]');
    const priceEl = modal.querySelector('[data-qv-price]');
    const stockEl = modal.querySelector('[data-qv-stock]');
    const cpuEl = modal.querySelector('[data-qv-cpu]');
    const gpuEl = modal.querySelector('[data-qv-gpu]');
    const ramEl = modal.querySelector('[data-qv-ram]');
    const storageEl = modal.querySelector('[data-qv-storage]');
    const displayEl = modal.querySelector('[data-qv-display]');
    const descEl = modal.querySelector('[data-qv-description]');
    const detailLink = modal.querySelector('[data-qv-detail-link]');
    const cartForm = modal.querySelector('[data-qv-cart-form]');
    const cartSubmit = modal.querySelector('[data-qv-cart-submit]');

    let lastFocused = null;

    const closeModal = () => {
        modal.classList.add('hidden');
        document.body.style.overflow = '';
        if (lastFocused instanceof HTMLElement) {
            lastFocused.focus();
        }
    };

    triggers.forEach((trigger) => {
        trigger.addEventListener('click', () => {
            lastFocused = document.activeElement;
            const d = trigger.dataset;

            if (imgEl) {
                imgEl.src = d.image || '';
                imgEl.alt = d.name || 'Foto produk';
            }
            if (brandEl) brandEl.textContent = `${d.brand || ''} / ${d.category || ''}`;
            if (titleEl) titleEl.textContent = d.name || '';
            if (generationEl) generationEl.textContent = d.generation || '';
            if (priceEl) priceEl.textContent = d.price || '';
            if (stockEl) stockEl.textContent = Number(d.stock || 0) > 0 ? `Stok tersedia: ${d.stock} unit` : 'Stok habis';
            if (cpuEl) cpuEl.textContent = d.processor || '';
            if (gpuEl) gpuEl.textContent = d.gpu || '';
            if (ramEl) ramEl.textContent = d.ram || '';
            if (storageEl) storageEl.textContent = d.storage || '';
            if (displayEl) displayEl.textContent = d.display || '';
            if (descEl) descEl.textContent = d.description || '';
            if (detailLink) detailLink.href = d.detailUrl || '#';
            if (cartForm) cartForm.action = d.cartUrl || '#';
            if (cartSubmit) {
                const inStock = Number(d.stock || 0) > 0;
                cartSubmit.disabled = !inStock;
                cartSubmit.textContent = inStock ? 'Tambah ke Keranjang' : 'Stok Kosong';
            }

            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            const firstClose = modal.querySelector('[data-quickview-close]');
            if (firstClose instanceof HTMLElement) {
                firstClose.focus();
            }
        });
    });

    closeButtons.forEach((btn) => btn.addEventListener('click', closeModal));

    modal.addEventListener('click', (event) => {
        if (event.target === modal) {
            closeModal();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });
}

function initLoadingForms() {
    document.querySelectorAll('form[data-loading-form]').forEach((form) => {
        form.addEventListener('submit', () => {
            const submit = form.querySelector('button[type="submit"]');
            if (submit instanceof HTMLButtonElement && !submit.disabled) {
                submit.dataset.originalText = submit.textContent || '';
                submit.textContent = submit.dataset.loadingText || 'Memproses...';
                submit.disabled = true;
            }
        });
    });
}

function initDemoQuickFill() {
    document.querySelectorAll('[data-fill-login]').forEach((button) => {
        button.addEventListener('click', () => {
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            if (emailInput instanceof HTMLInputElement && passwordInput instanceof HTMLInputElement) {
                emailInput.value = button.dataset.email || '';
                passwordInput.value = button.dataset.password || '';
                emailInput.focus();
            }
        });
    });
}

function initScrollReveal() {
    const items = document.querySelectorAll('.reveal-on-scroll');
    if (!items.length) {
        return;
    }

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) {
        items.forEach((el) => el.classList.add('is-visible'));
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.08, rootMargin: '0px 0px -24px 0px' }
    );

    items.forEach((el) => observer.observe(el));
}
