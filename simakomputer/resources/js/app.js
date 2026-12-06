let activeCarouselTimer = null;
let activeNavController = null;
let activePreviewObjectUrl = null;
let globalListenersBound = false;

document.addEventListener('DOMContentLoaded', () => {
    document.documentElement.classList.add('js-ready');

    initToasts();
    initGlobalEscapeHandler();
    initSoftNavigation();
    initPageWidgets();
});

function initPageWidgets() {
    initThemeToggle();
    initMobileMenu();
    initHeroCarousel();
    initQuickViewModal();
    initLoadingForms();
    initDemoQuickFill();
    initVideoUploadControl();
    initPaymentSelector();
    initAutoplayVideos();
    initScrollReveal();
}

function initGlobalEscapeHandler() {
    if (globalListenersBound) {
        return;
    }
    globalListenersBound = true;

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') {
            return;
        }

        const modal = document.querySelector('[data-quickview-modal]');
        if (modal && !modal.classList.contains('hidden')) {
            modal.classList.add('hidden');
            document.body.style.overflow = '';
            return;
        }

        const drawer = document.querySelector('[data-mobile-menu]');
        const toggle = document.querySelector('[data-mobile-menu-toggle]');
        if (drawer && toggle && !drawer.classList.contains('hidden')) {
            drawer.classList.add('hidden');
            toggle.setAttribute('aria-expanded', 'false');
            toggle.setAttribute('aria-label', 'Buka menu navigasi');
            if (toggle instanceof HTMLElement) {
                toggle.focus();
            }
        }
    });
}

function initThemeToggle() {
    const syncState = () => {
        const isDark = document.documentElement.classList.contains('dark');
        document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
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

    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        if (!(button instanceof HTMLElement) || button.dataset.themeBound === '1') {
            return;
        }
        button.dataset.themeBound = '1';

        button.addEventListener('click', () => {
            const nextDark = !document.documentElement.classList.contains('dark');
            document.documentElement.classList.toggle('dark', nextDark);
            try {
                localStorage.setItem('simakomputer-theme', nextDark ? 'dark' : 'light');
            } catch {
                // Ignore storage errors in restricted contexts.
            }
            syncState();
            window.showToast?.(
                nextDark ? 'Mode gelap lavender diaktifkan.' : 'Mode terang lavender diaktifkan.',
                'success',
                { key: 'theme' }
            );
        });
    });
}

function initToasts() {
    const stack = document.querySelector('[data-toast-stack]');
    if (!stack) {
        return;
    }

    const TOAST_DURATION_MS = 3600;
    const EXIT_DURATION_MS = 140;
    const MAX_TOASTS = 3;

    const dismissToast = (toast) => {
        if (!(toast instanceof HTMLElement) || toast.dataset.toastLeaving === '1') {
            return;
        }
        toast.dataset.toastLeaving = '1';
        if (toast._toastTimer) {
            window.clearTimeout(toast._toastTimer);
            toast._toastTimer = null;
        }
        toast.classList.add('is-leaving');
        window.setTimeout(() => toast.remove(), EXIT_DURATION_MS);
    };

    const startTimer = (toast) => {
        if (toast._toastTimer) {
            window.clearTimeout(toast._toastTimer);
        }
        toast._toastTimer = window.setTimeout(() => dismissToast(toast), TOAST_DURATION_MS);
    };

    const stopTimer = (toast) => {
        if (toast._toastTimer) {
            window.clearTimeout(toast._toastTimer);
            toast._toastTimer = null;
        }
    };

    const bindToast = (toast) => {
        if (!(toast instanceof HTMLElement) || toast.dataset.toastBound === '1') {
            return;
        }
        toast.dataset.toastBound = '1';

        toast.querySelector('[data-toast-close]')?.addEventListener('click', () => dismissToast(toast));
        toast.addEventListener('mouseenter', () => stopTimer(toast));
        toast.addEventListener('mouseleave', () => startTimer(toast));
        toast.addEventListener('focusin', () => stopTimer(toast));
        toast.addEventListener('focusout', () => startTimer(toast));

        startTimer(toast);
    };

    stack.querySelectorAll('[data-toast]').forEach(bindToast);

    window.showToast = (message, type = 'success', options = {}) => {
        const cleanMessage = String(message || '').trim();
        if (!cleanMessage) {
            return;
        }

        const isError = type === 'error';
        const key = options.key ? String(options.key) : '';

        // Reuse an existing matching toast in place instead of stacking redundant animations.
        const existing = Array.from(stack.querySelectorAll('[data-toast]:not(.is-leaving)')).find((node) => {
            if (!(node instanceof HTMLElement)) {
                return false;
            }
            if (key && node.dataset.toastKey === key) {
                return true;
            }
            const msgEl = node.querySelector('[data-toast-message]');
            return msgEl && msgEl.textContent?.trim() === cleanMessage;
        });

        if (existing instanceof HTMLElement) {
            const msgEl = existing.querySelector('[data-toast-message]');
            if (msgEl) {
                msgEl.textContent = cleanMessage;
            }
            startTimer(existing);
            return;
        }

        const activeToasts = Array.from(stack.querySelectorAll('[data-toast]:not(.is-leaving)'));
        while (activeToasts.length >= MAX_TOASTS) {
            const oldest = activeToasts.shift();
            if (oldest) {
                dismissToast(oldest);
            }
        }

        const el = document.createElement('div');
        el.setAttribute('data-toast', '');
        el.setAttribute('data-toast-type', type);
        if (key) {
            el.dataset.toastKey = key;
        }
        el.setAttribute('role', isError ? 'alert' : 'status');
        el.className = 'glass-toast pointer-events-auto flex items-start gap-3 p-3.5';

        const iconWrap = document.createElement('span');
        iconWrap.setAttribute('aria-hidden', 'true');
        iconWrap.className = isError
            ? 'mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-lg bg-[var(--danger-bg)] text-[var(--danger-text)] border border-[var(--danger-border)]'
            : 'mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-lg bg-[var(--success-bg)] text-[var(--success-text)] border border-[var(--success-border)]';
        iconWrap.innerHTML = isError
            ? '<svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 8v5M12 16.5h.01" /></svg>'
            : '<svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6 9 17l-5-5" /></svg>';

        const body = document.createElement('div');
        body.className = 'min-w-0 flex-1';
        const title = document.createElement('p');
        title.className = isError ? 'text-xs font-bold text-[var(--danger-text)]' : 'text-xs font-bold text-[var(--ink-primary)]';
        title.textContent = isError ? 'Perhatian' : 'Berhasil';
        const text = document.createElement('p');
        text.setAttribute('data-toast-message', '');
        text.className = 'mt-0.5 text-xs leading-relaxed text-[var(--ink-secondary)]';
        text.textContent = cleanMessage;
        body.append(title, text);

        const closeBtn = document.createElement('button');
        closeBtn.type = 'button';
        closeBtn.setAttribute('data-toast-close', '');
        closeBtn.setAttribute('aria-label', 'Tutup notifikasi');
        closeBtn.className = 'inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-[var(--ink-muted)] transition hover:bg-[var(--lavender-soft)] hover:text-[var(--ink-primary)]';
        closeBtn.innerHTML = '<svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12" /></svg>';

        el.append(iconWrap, body, closeBtn);
        stack.appendChild(el);
        bindToast(el);
    };
}

function initSoftNavigation() {
    let progressBar = document.querySelector('[data-nav-progress]');
    if (!progressBar) {
        progressBar = document.createElement('div');
        progressBar.setAttribute('data-nav-progress', '');
        progressBar.setAttribute('aria-hidden', 'true');
        progressBar.className = 'nav-progress';
        document.body.prepend(progressBar);
    }

    let progressTimer = null;

    const startProgress = () => {
        if (progressTimer) {
            window.clearTimeout(progressTimer);
        }
        progressTimer = window.setTimeout(() => {
            progressBar.classList.add('is-active');
            progressBar.style.transform = 'scaleX(0.68)';
        }, 70);
    };

    const finishProgress = () => {
        if (progressTimer) {
            window.clearTimeout(progressTimer);
            progressTimer = null;
        }
        if (progressBar.classList.contains('is-active')) {
            progressBar.style.transform = 'scaleX(1)';
            window.setTimeout(() => {
                progressBar.classList.remove('is-active');
                progressBar.style.transform = 'scaleX(0)';
            }, 140);
        }
    };

    const shouldInterceptLink = (link, event) => {
        if (!(link instanceof HTMLAnchorElement)) {
            return false;
        }
        if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
            return false;
        }
        if (link.hasAttribute('download') || link.hasAttribute('data-no-soft-nav')) {
            return false;
        }
        if (link.target && link.target !== '_self') {
            return false;
        }
        const href = link.getAttribute('href');
        if (!href || href.startsWith('#') || href.startsWith('mailto:') || href.startsWith('tel:') || href.startsWith('javascript:')) {
            return false;
        }

        let targetUrl;
        try {
            targetUrl = new URL(link.href, window.location.href);
        } catch {
            return false;
        }

        if (targetUrl.origin !== window.location.origin) {
            return false;
        }

        // Pure in-page hash scroll on the exact same path+query stays native.
        if (
            targetUrl.pathname === window.location.pathname &&
            targetUrl.search === window.location.search &&
            targetUrl.hash
        ) {
            return false;
        }

        return true;
    };

    const navigateTo = async (url, { push = true } = {}) => {
        if (activeNavController) {
            activeNavController.abort();
        }
        activeNavController = new AbortController();
        startProgress();

        try {
            const response = await fetch(url, {
                method: 'GET',
                credentials: 'same-origin',
                signal: activeNavController.signal,
                headers: {
                    'X-Soft-Nav': '1',
                    Accept: 'text/html, application/xhtml+xml',
                },
            });

            const contentType = response.headers.get('content-type') || '';
            if (!contentType.includes('text/html')) {
                window.location.assign(url);
                return;
            }

            const html = await response.text();
            const doc = new DOMParser().parseFromString(html, 'text/html');
            const nextShell = doc.querySelector('[data-page-shell]');
            const currentShell = document.querySelector('[data-page-shell]');

            if (!nextShell || !currentShell) {
                window.location.assign(url);
                return;
            }

            const currentLayout = currentShell.getAttribute('data-layout');
            const nextLayout = nextShell.getAttribute('data-layout');

            // Update document metadata
            if (doc.title) {
                document.title = doc.title;
            }
            const nextCsrf = doc.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            const currentCsrf = document.querySelector('meta[name="csrf-token"]');
            if (nextCsrf && currentCsrf) {
                currentCsrf.setAttribute('content', nextCsrf);
            }

            // Smart DOM swap without hard refresh
            if (currentLayout === 'admin' && nextLayout === 'admin') {
                const currentMain = document.getElementById('admin-main');
                const nextMain = doc.getElementById('admin-main');
                const currentNav = document.querySelector('[data-admin-sidebar-links]');
                const nextNav = doc.querySelector('[data-admin-sidebar-links]');

                if (currentMain && nextMain) {
                    currentMain.innerHTML = nextMain.innerHTML;
                    if (currentNav && nextNav) {
                        currentNav.innerHTML = nextNav.innerHTML;
                    }
                } else {
                    currentShell.replaceWith(document.importNode(nextShell, true));
                }
            } else if (currentLayout === 'storefront' && nextLayout === 'storefront') {
                const currentMain = document.getElementById('main-content');
                const nextMain = doc.getElementById('main-content');
                const currentHeader = currentShell.querySelector('header');
                const nextHeader = nextShell.querySelector('header');

                if (currentMain && nextMain) {
                    currentMain.innerHTML = nextMain.innerHTML;
                    if (currentHeader && nextHeader) {
                        currentHeader.innerHTML = nextHeader.innerHTML;
                    }
                } else {
                    currentShell.replaceWith(document.importNode(nextShell, true));
                }
            } else {
                // Cross-layout swap (Admin <-> Storefront) keeps persistent toast stack untouched.
                currentShell.replaceWith(document.importNode(nextShell, true));
            }

            // Transfer any server flash toasts from the fetched document into the persistent stack
            doc.querySelectorAll('[data-toast-stack] [data-toast]').forEach((toastEl) => {
                const type = toastEl.getAttribute('data-toast-type') || 'success';
                const key = toastEl.getAttribute('data-toast-key') || undefined;
                const paragraphs = toastEl.querySelectorAll('p');
                const msg = paragraphs[1]?.textContent?.trim() || paragraphs[0]?.textContent?.trim();
                if (msg) {
                    window.showToast?.(msg, type, { key });
                }
            });

            document.body.style.overflow = '';

            const finalUrl = response.url || url;
            const parsedTarget = new URL(url, window.location.href);
            const finalParsed = new URL(finalUrl, window.location.href);
            if (parsedTarget.hash && !finalParsed.hash && parsedTarget.pathname === finalParsed.pathname) {
                finalParsed.hash = parsedTarget.hash;
            }

            if (push) {
                window.history.pushState({ softNav: true, url: finalParsed.href }, '', finalParsed.href);
            }

            initPageWidgets();

            if (finalParsed.hash) {
                const targetEl = document.getElementById(finalParsed.hash.slice(1));
                if (targetEl) {
                    targetEl.scrollIntoView({ behavior: 'auto', block: 'start' });
                } else {
                    window.scrollTo(0, 0);
                }
            } else {
                window.scrollTo(0, 0);
            }
        } catch (error) {
            if (error && error.name === 'AbortError') {
                return;
            }
            window.location.assign(url);
        } finally {
            finishProgress();
        }
    };

    document.addEventListener('click', (event) => {
        const target = event.target;
        if (!(target instanceof Element)) {
            return;
        }
        const link = target.closest('a[href]');
        if (!link || !shouldInterceptLink(link, event)) {
            return;
        }
        event.preventDefault();
        navigateTo(link.href, { push: true });
    });

    window.addEventListener('popstate', () => {
        navigateTo(window.location.href, { push: false });
    });
}

function initMobileMenu() {
    const toggle = document.querySelector('[data-mobile-menu-toggle]');
    const drawer = document.querySelector('[data-mobile-menu]');
    if (!toggle || !drawer || toggle.dataset.mobileBound === '1') {
        return;
    }
    toggle.dataset.mobileBound = '1';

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
}

function initHeroCarousel() {
    if (activeCarouselTimer !== null) {
        window.clearInterval(activeCarouselTimer);
        activeCarouselTimer = null;
    }

    const carousel = document.querySelector('[data-hero-carousel]');
    if (!carousel || carousel.dataset.carouselBound === '1') {
        return;
    }
    carousel.dataset.carouselBound = '1';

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
        if (activeCarouselTimer !== null) {
            window.clearInterval(activeCarouselTimer);
            activeCarouselTimer = null;
        }
    };

    const startAuto = () => {
        stopAuto();
        if (!isPaused) {
            activeCarouselTimer = window.setInterval(() => {
                if (!document.body.contains(carousel)) {
                    stopAuto();
                    return;
                }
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
    if (!modal || modal.dataset.qvBound === '1') {
        return;
    }
    modal.dataset.qvBound = '1';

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
}

function initLoadingForms() {
    document.querySelectorAll('form[data-loading-form]').forEach((form) => {
        if (!(form instanceof HTMLFormElement) || form.dataset.loadingBound === '1') {
            return;
        }
        form.dataset.loadingBound = '1';

        form.addEventListener('submit', (event) => {
            const submit =
                event.submitter instanceof HTMLButtonElement
                    ? event.submitter
                    : form.querySelector('button[type="submit"]');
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
        if (!(button instanceof HTMLElement) || button.dataset.demoBound === '1') {
            return;
        }
        button.dataset.demoBound = '1';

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

function initVideoUploadControl() {
    document.querySelectorAll('[data-video-file-input]').forEach((input) => {
        if (!(input instanceof HTMLInputElement) || input.dataset.uploadBound === '1') {
            return;
        }
        input.dataset.uploadBound = '1';

        const container = input.closest('div');
        const nameDisplay = container?.querySelector('[data-video-file-name]');
        const uploadBtn = container?.querySelector('[data-upload-video-btn]');
        const previewContainer = document.querySelector('[data-video-preview-container]');

        input.addEventListener('change', () => {
            const file = input.files?.[0];
            if (!file) {
                if (nameDisplay) {
                    nameDisplay.textContent = 'Belum ada file dipilih';
                }
                return;
            }

            const sizeMb = (file.size / (1024 * 1024)).toFixed(1);
            if (nameDisplay) {
                nameDisplay.textContent = `${file.name} (${sizeMb} MB)`;
                nameDisplay.classList.remove('text-[var(--ink-muted)]');
                nameDisplay.classList.add('font-medium', 'text-[var(--ink-primary)]');
            }

            if (previewContainer && file.type.startsWith('video/')) {
                if (activePreviewObjectUrl) {
                    URL.revokeObjectURL(activePreviewObjectUrl);
                }
                activePreviewObjectUrl = URL.createObjectURL(file);
                previewContainer.innerHTML = '';
                const video = document.createElement('video');
                video.autoplay = true;
                video.muted = true;
                video.loop = true;
                video.playsInline = true;
                video.src = activePreviewObjectUrl;
                video.className = 'block h-full w-full object-cover';
                previewContainer.appendChild(video);
                video.play().catch(() => {});
            }

            window.showToast?.(`File "${file.name}" siap diunggah. Klik Upload Video untuk menerapkan.`, 'success', {
                key: 'video-upload',
            });
        });

        if (uploadBtn instanceof HTMLButtonElement) {
            uploadBtn.addEventListener('click', (event) => {
                if (!input.files || input.files.length === 0) {
                    event.preventDefault();
                    input.click();
                    window.showToast?.('Pilih file video MP4 atau WebM terlebih dahulu.', 'error', {
                        key: 'video-upload',
                    });
                }
            });
        }
    });
}

function initPaymentSelector() {
    const selector = document.querySelector('[data-payment-selector]');
    if (selector && selector.dataset.paymentBound !== '1') {
        selector.dataset.paymentBound = '1';

        const radios = selector.querySelectorAll('[data-payment-radio]');
        const logoWrap = selector.querySelector('[data-payment-panel-logo-wrap]');
        const logoImg = selector.querySelector('[data-payment-panel-logo]');
        const accountLabel = selector.querySelector('[data-payment-panel-account-label]');
        const accountNumber = selector.querySelector('[data-payment-panel-number]');
        const instruction = selector.querySelector('[data-payment-panel-instruction]');
        const copyBtn = selector.querySelector('[data-payment-copy-btn]');
        const qrisBox = selector.querySelector('[data-payment-qris-box]');

        const syncSelected = (radio) => {
            if (!(radio instanceof HTMLInputElement)) {
                return;
            }
            const d = radio.dataset;
            if (logoWrap && logoImg instanceof HTMLImageElement) {
                if (d.logo) {
                    logoImg.src = d.logo;
                    logoImg.alt = `Logo ${d.label || ''}`;
                    logoWrap.classList.remove('hidden');
                } else {
                    logoWrap.classList.add('hidden');
                }
            }
            if (accountLabel) {
                accountLabel.textContent = d.accountLabel || '';
            }
            if (accountNumber) {
                accountNumber.textContent = d.accountNumber || '';
            }
            if (instruction) {
                instruction.textContent = d.instruction || '';
            }
            if (copyBtn instanceof HTMLElement) {
                copyBtn.dataset.copyText = d.accountNumber || '';
            }
            if (qrisBox) {
                const isQris = d.isQris === '1';
                qrisBox.classList.toggle('flex', isQris);
                qrisBox.classList.toggle('hidden', !isQris);
            }
        };

        radios.forEach((radio) => {
            radio.addEventListener('change', () => syncSelected(radio));
        });
    }

    document.querySelectorAll('[data-copy-text]').forEach((button) => {
        if (!(button instanceof HTMLElement) || button.dataset.copyBound === '1') {
            return;
        }
        button.dataset.copyBound = '1';

        button.addEventListener('click', async () => {
            const value = button.dataset.copyText || '';
            if (!value) {
                return;
            }
            const label = value.length > 40 ? 'Payload QRIS berhasil disalin ke clipboard.' : `Kode pembayaran "${value}" berhasil disalin.`;
            try {
                await navigator.clipboard.writeText(value);
                window.showToast?.(label, 'success', { key: 'copy-payment' });
            } catch {
                window.showToast?.(value.length > 40 ? 'Payload QRIS siap digunakan.' : `Nomor pembayaran: ${value}`, 'success', {
                    key: 'copy-payment',
                });
            }
        });
    });
}

function initAutoplayVideos() {
    document.querySelectorAll('video[autoplay]').forEach((video) => {
        if (video instanceof HTMLVideoElement) {
            video.muted = true;
            video.play().catch(() => {});
        }
    });
}

function initScrollReveal() {
    const items = document.querySelectorAll('.reveal-on-scroll:not(.is-visible)');
    if (!items.length) {
        return;
    }

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) {
        items.forEach((el) => el.classList.add('is-visible'));
        return;
    }

    const viewportHeight = window.innerHeight || 900;
    const deferred = [];

    items.forEach((el) => {
        const rect = el.getBoundingClientRect();
        if (rect.top < viewportHeight * 1.05) {
            el.classList.add('is-visible');
        } else {
            deferred.push(el);
        }
    });

    if (!deferred.length) {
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

    deferred.forEach((el) => observer.observe(el));
}
