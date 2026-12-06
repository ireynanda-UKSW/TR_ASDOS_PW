/**
 * Modul JavaScript utama aplikasi simakomputer.
 * Mengelola tema Terang/Gelap, notifikasi toast pojok kanan atas, navigasi tanpa reload (soft nav),
 * carousel banner, kontrol upload video ProArt, pemilih pembayaran digital, dan animasi gulir.
 */

let activeCarouselTimer = null;
let activeNavController = null;
let activePreviewObjectUrl = null;
let globalListenersBound = false;

// Inisialisasi awal saat dokumen HTML selesai dimuat pertama kali
document.addEventListener('DOMContentLoaded', () => {
    document.documentElement.classList.add('js-ready');

    initToasts();
    initGlobalEscapeHandler();
    initSoftNavigation();
    initPageWidgets();
});

/**
 * Menginisialisasi ulang seluruh widget interaktif halaman (idempoten, aman dipanggil
 * kembali setiap kali perpindahan halaman lewat soft navigation selesai dilakukan).
 */
function initPageWidgets() {
    initThemeToggle();
    initMobileMenu();
    initHeroCarousel();
    initLoadingForms();
    initDemoQuickFill();
    initVideoUploadControl();
    initPaymentSelector();
    initAutoplayVideos();
    initScrollReveal();
}

/**
 * Menangani tombol Escape secara global (didaftarkan sekali) untuk menutup menu navigasi seluler.
 */
function initGlobalEscapeHandler() {
    if (globalListenersBound) {
        return;
    }
    globalListenersBound = true;

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') {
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

/**
 * Mengatur tombol ganti mode Terang / Gelap lavender, menyimpan preferensi ke localStorage,
 * menyinkronkan ikon matahari/bulan, dan menampilkan 1 toast notifikasi tanpa penumpukan.
 */
function initThemeToggle() {
    const syncState = () => {
        const isDark = document.documentElement.classList.contains('dark');
        document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
            const nextLabel = isDark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap';
            button.setAttribute('aria-pressed', String(isDark));
            button.setAttribute('aria-label', nextLabel);
            button.setAttribute('title', nextLabel);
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
                'info',
                { key: 'theme', title: nextDark ? 'Mode Gelap' : 'Mode Terang' }
            );
        });
    });
}

/**
 * Mengelola tumpukan notifikasi toast di pojok kanan atas (window.showToast):
 * - Auto-dismiss 3,6 detik (jeda otomatis saat kursor diarahkan atau fokus).
 * - Deduplikasi toast dengan kunci/pesan sama agar diperbarui di tempat tanpa animasi berulang.
 * - Membatasi maksimal 3 toast tampil bersamaan agar layar tetap rapi.
 */
function initToasts() {
    const stack = document.querySelector('[data-toast-stack]');
    if (!stack) {
        return;
    }

    const TOAST_DURATION_MS = 3800;
    const EXIT_DURATION_MS = 220;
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
        toast.classList.remove('is-bumping');
        toast.classList.add('is-leaving');
        window.setTimeout(() => toast.remove(), EXIT_DURATION_MS);
    };

    const restartProgressBar = (toast) => {
        const bar = toast.querySelector('[data-toast-progress]');
        if (!(bar instanceof HTMLElement)) {
            return;
        }
        bar.style.animation = 'none';
        // Force a minimal single-element animation reset on the progress bar only.
        void bar.offsetWidth;
        bar.style.animation = '';
    };

    const startTimer = (toast, duration = TOAST_DURATION_MS) => {
        if (toast._toastTimer) {
            window.clearTimeout(toast._toastTimer);
        }
        toast._toastRemaining = duration;
        toast._toastStartedAt = Date.now();
        toast._toastTimer = window.setTimeout(() => dismissToast(toast), duration);
    };

    const pauseTimer = (toast) => {
        if (toast._toastTimer) {
            window.clearTimeout(toast._toastTimer);
            toast._toastTimer = null;
            const elapsed = Date.now() - (toast._toastStartedAt || Date.now());
            toast._toastRemaining = Math.max(400, (toast._toastRemaining || TOAST_DURATION_MS) - elapsed);
        }
    };

    const resumeTimer = (toast) => {
        if (toast.dataset.toastLeaving === '1') {
            return;
        }
        startTimer(toast, toast._toastRemaining || TOAST_DURATION_MS);
    };

    const bindToast = (toast) => {
        if (!(toast instanceof HTMLElement) || toast.dataset.toastBound === '1') {
            return;
        }
        toast.dataset.toastBound = '1';
        toast.style.setProperty('--toast-duration', `${TOAST_DURATION_MS}ms`);

        toast.querySelector('[data-toast-close]')?.addEventListener('click', () => dismissToast(toast));
        toast.addEventListener('mouseenter', () => pauseTimer(toast));
        toast.addEventListener('mouseleave', () => resumeTimer(toast));
        toast.addEventListener('focusin', () => pauseTimer(toast));
        toast.addEventListener('focusout', () => resumeTimer(toast));

        startTimer(toast, TOAST_DURATION_MS);
    };

    stack.querySelectorAll('[data-toast]').forEach(bindToast);

    const resolveMeta = (type, customTitle) => {
        if (type === 'error') {
            return {
                role: 'alert',
                title: customTitle || 'Perhatian',
                titleClass: 'text-[13px] font-bold tracking-tight text-[var(--danger-text)]',
                iconClass: 'toast-icon toast-icon-error',
                progressClass: 'toast-progress toast-progress-error',
                svg: '<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8v5" /><path d="M12 16.5h.01" /></svg>',
            };
        }
        if (type === 'info') {
            return {
                role: 'status',
                title: customTitle || 'Informasi',
                titleClass: 'text-[13px] font-bold tracking-tight text-[var(--ink-primary)]',
                iconClass: 'toast-icon toast-icon-info',
                progressClass: 'toast-progress toast-progress-info',
                svg: '<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9" /><path d="M12 16v-4" /><path d="M12 8h.01" /></svg>',
            };
        }
        return {
            role: 'status',
            title: customTitle || 'Berhasil',
            titleClass: 'text-[13px] font-bold tracking-tight text-[var(--ink-primary)]',
            iconClass: 'toast-icon toast-icon-success',
            progressClass: 'toast-progress toast-progress-success',
            svg: '<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5" /></svg>',
        };
    };

    window.showToast = (message, type = 'success', options = {}) => {
        const cleanMessage = String(message || '').trim();
        if (!cleanMessage) {
            return;
        }

        const safeType = type === 'error' || type === 'info' ? type : 'success';
        const meta = resolveMeta(safeType, options.title);
        const key = options.key ? String(options.key) : '';

        // Perbarui toast yang sama di tempat dengan efek spring bump ringan tanpa menumpuk kartu baru.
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
            existing.setAttribute('data-toast-type', safeType);
            existing.setAttribute('role', meta.role);
            const titleEl = existing.querySelector('[data-toast-title]');
            if (titleEl) {
                titleEl.className = meta.titleClass;
                titleEl.textContent = meta.title;
            }
            const msgEl = existing.querySelector('[data-toast-message]');
            if (msgEl) {
                msgEl.textContent = cleanMessage;
            }
            existing.classList.remove('is-bumping');
            void existing.offsetWidth;
            existing.classList.add('is-bumping');
            restartProgressBar(existing);
            startTimer(existing, TOAST_DURATION_MS);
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
        el.setAttribute('data-toast-type', safeType);
        if (key) {
            el.dataset.toastKey = key;
        }
        el.setAttribute('role', meta.role);
        el.className = 'glass-toast pointer-events-auto flex items-center gap-3 px-4 pt-3.5 pb-4';

        const iconWrap = document.createElement('span');
        iconWrap.setAttribute('aria-hidden', 'true');
        iconWrap.className = meta.iconClass;
        iconWrap.innerHTML = meta.svg;

        const body = document.createElement('div');
        body.className = 'min-w-0 flex-1';
        const title = document.createElement('p');
        title.setAttribute('data-toast-title', '');
        title.className = meta.titleClass;
        title.textContent = meta.title;
        const text = document.createElement('p');
        text.setAttribute('data-toast-message', '');
        text.className = 'mt-0.5 text-xs leading-snug text-[var(--ink-secondary)]';
        text.textContent = cleanMessage;
        body.append(title, text);

        const closeBtn = document.createElement('button');
        closeBtn.type = 'button';
        closeBtn.setAttribute('data-toast-close', '');
        closeBtn.setAttribute('aria-label', 'Tutup notifikasi');
        closeBtn.className = 'inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-[var(--ink-muted)] transition hover:bg-[var(--lavender-soft)] hover:text-[var(--ink-primary)]';
        closeBtn.innerHTML = '<svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12" /></svg>';

        const progress = document.createElement('span');
        progress.setAttribute('aria-hidden', 'true');
        progress.setAttribute('data-toast-progress', '');
        progress.className = meta.progressClass;

        el.append(iconWrap, body, closeBtn, progress);
        stack.appendChild(el);
        bindToast(el);
    };
}

/**
 * Menjalankan navigasi antar halaman Admin dan Etalase tanpa hard refresh (PJAX / Soft Navigation):
 * - Mengambil HTML tujuan lewat fetch (header X-Soft-Nav: 1) dan memperbarui DOM secara selektif.
 * - Mempertahankan container toast tetap aktif saat berpindah lintas halaman/layout.
 * - Mendukung tombol Back/Forward browser (history.pushState & popstate) serta redirect 302.
 */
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

    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement) || !form.matches('form[data-soft-search]')) {
            return;
        }
        event.preventDefault();
        const targetUrl = new URL(form.action || window.location.href, window.location.href);
        const formData = new FormData(form);
        targetUrl.search = '';
        formData.forEach((val, key) => {
            const text = String(val).trim();
            if (text !== '') {
                targetUrl.searchParams.set(key, text);
            }
        });
        navigateTo(targetUrl.href, { push: true });
    });

    window.addEventListener('popstate', () => {
        navigateTo(window.location.href, { push: false });
    });
}

/**
 * Membuka dan menutup laci menu navigasi pada layar ponsel / tablet.
 */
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

/**
 * Mengendalikan carousel banner utama di beranda (tombol prev/next, dot indikator,
 * tombol Jeda/Putar, navigasi panah keyboard, dan putar otomatis tiap 6 detik).
 */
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

/**
 * Menampilkan status loading dan menonaktifkan tombol submit saat form sedang dikirim
 * untuk mencegah pengiriman ganda (mendukung event.submitter per tombol).
 */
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

/**
 * Mengisi otomatis kolom email dan password pada halaman /login saat tombol
 * "Isi Admin" atau "Isi Pelanggan" diklik.
 */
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

/**
 * Mengelola tombol "Pilih File MP4" dan "Upload Video" di halaman Admin Banner Iklan:
 * menampilkan nama & ukuran file terpilih, memutar pratinjau video lokal secara instan,
 * serta membuka pemilih file otomatis + toast bila Upload Video diklik saat file masih kosong.
 */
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

/**
 * Mengelola pemilihan metode pembayaran digital pada halaman /checkout (memperbarui logo,
 * nomor VA/e-wallet, instruksi, dan kotak QR code QRIS secara dinamis) serta tombol salin kode/payload.
 */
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

/**
 * Memastikan elemen video autoplay (muted) langsung berputar setelah perpindahan halaman soft navigation.
 */
function initAutoplayVideos() {
    document.querySelectorAll('video[autoplay]').forEach((video) => {
        if (video instanceof HTMLVideoElement) {
            video.muted = true;
            video.play().catch(() => {});
        }
    });
}

/**
 * Menampilkan bagian halaman secara halus saat digulir ke dalam layar (IntersectionObserver);
 * elemen yang sudah terlihat di viewport awal langsung ditampilkan tanpa jeda.
 */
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
