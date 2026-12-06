<div
    data-toast-stack
    aria-live="polite"
    aria-atomic="true"
    class="toast-stack"
>
    @if (session('status'))
        <div
            data-toast
            data-toast-type="success"
            data-toast-key="flash-status"
            role="status"
            class="glass-toast pointer-events-auto flex items-center gap-3 px-4 pt-3.5 pb-4"
        >
            <span aria-hidden="true" class="toast-icon toast-icon-success">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 6 9 17l-5-5" />
                </svg>
            </span>
            <div class="min-w-0 flex-1">
                <p class="text-[13px] font-bold tracking-tight text-[var(--ink-primary)]">Berhasil</p>
                <p data-toast-message class="mt-0.5 text-xs leading-snug text-[var(--ink-secondary)]">{{ session('status') }}</p>
            </div>
            <button
                type="button"
                data-toast-close
                aria-label="Tutup notifikasi"
                class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-[var(--ink-muted)] transition hover:bg-[var(--lavender-soft)] hover:text-[var(--ink-primary)]"
            >
                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M18 6 6 18M6 6l12 12" />
                </svg>
            </button>
            <span aria-hidden="true" data-toast-progress class="toast-progress toast-progress-success"></span>
        </div>
    @endif

    @if (session('error'))
        <div
            data-toast
            data-toast-type="error"
            data-toast-key="flash-error"
            role="alert"
            class="glass-toast pointer-events-auto flex items-center gap-3 px-4 pt-3.5 pb-4"
        >
            <span aria-hidden="true" class="toast-icon toast-icon-error">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 8v5" />
                    <path d="M12 16.5h.01" />
                </svg>
            </span>
            <div class="min-w-0 flex-1">
                <p class="text-[13px] font-bold tracking-tight text-[var(--danger-text)]">Perhatian</p>
                <p data-toast-message class="mt-0.5 text-xs leading-snug text-[var(--ink-secondary)]">{{ session('error') }}</p>
            </div>
            <button
                type="button"
                data-toast-close
                aria-label="Tutup notifikasi"
                class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-[var(--ink-muted)] transition hover:bg-[var(--lavender-soft)] hover:text-[var(--ink-primary)]"
            >
                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M18 6 6 18M6 6l12 12" />
                </svg>
            </button>
            <span aria-hidden="true" data-toast-progress class="toast-progress toast-progress-error"></span>
        </div>
    @endif

    @if ($errors->any())
        <div
            data-toast
            data-toast-type="error"
            data-toast-key="flash-validation"
            role="alert"
            class="glass-toast pointer-events-auto flex items-center gap-3 px-4 pt-3.5 pb-4"
        >
            <span aria-hidden="true" class="toast-icon toast-icon-error">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 8v5" />
                    <path d="M12 16.5h.01" />
                </svg>
            </span>
            <div class="min-w-0 flex-1">
                <p class="text-[13px] font-bold tracking-tight text-[var(--danger-text)]">Validasi Gagal</p>
                <p data-toast-message class="mt-0.5 text-xs leading-snug text-[var(--ink-secondary)]">{{ $errors->first() }}</p>
            </div>
            <button
                type="button"
                data-toast-close
                aria-label="Tutup notifikasi"
                class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-[var(--ink-muted)] transition hover:bg-[var(--lavender-soft)] hover:text-[var(--ink-primary)]"
            >
                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M18 6 6 18M6 6l12 12" />
                </svg>
            </button>
            <span aria-hidden="true" data-toast-progress class="toast-progress toast-progress-error"></span>
        </div>
    @endif
</div>
