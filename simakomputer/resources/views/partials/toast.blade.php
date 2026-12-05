<div
    data-toast-stack
    aria-live="polite"
    aria-atomic="true"
    class="pointer-events-none fixed top-4 right-4 z-50 flex w-[calc(100vw-2rem)] max-w-sm flex-col gap-2.5"
>
    @if (session('status'))
        <div
            data-toast
            data-toast-type="success"
            data-toast-key="flash-status"
            role="status"
            class="glass-toast pointer-events-auto flex items-start gap-3 p-3.5"
        >
            <span aria-hidden="true" class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-lg border border-[var(--success-border)] bg-[var(--success-bg)] text-[var(--success-text)]">
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M20 6 9 17l-5-5" />
                </svg>
            </span>
            <div class="min-w-0 flex-1">
                <p class="text-xs font-bold text-[var(--ink-primary)]">Berhasil</p>
                <p data-toast-message class="mt-0.5 text-xs leading-relaxed text-[var(--ink-secondary)]">{{ session('status') }}</p>
            </div>
            <button
                type="button"
                data-toast-close
                aria-label="Tutup notifikasi"
                class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-[var(--ink-muted)] transition hover:bg-[var(--lavender-soft)] hover:text-[var(--ink-primary)]"
            >
                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M18 6 6 18M6 6l12 12" />
                </svg>
            </button>
        </div>
    @endif

    @if (session('error'))
        <div
            data-toast
            data-toast-type="error"
            data-toast-key="flash-error"
            role="alert"
            class="glass-toast pointer-events-auto flex items-start gap-3 p-3.5"
        >
            <span aria-hidden="true" class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-lg border border-[var(--danger-border)] bg-[var(--danger-bg)] text-[var(--danger-text)]">
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M12 8v5M12 16.5h.01" />
                </svg>
            </span>
            <div class="min-w-0 flex-1">
                <p class="text-xs font-bold text-[var(--danger-text)]">Perhatian</p>
                <p data-toast-message class="mt-0.5 text-xs leading-relaxed text-[var(--ink-secondary)]">{{ session('error') }}</p>
            </div>
            <button
                type="button"
                data-toast-close
                aria-label="Tutup notifikasi"
                class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-[var(--ink-muted)] transition hover:bg-[var(--lavender-soft)] hover:text-[var(--ink-primary)]"
            >
                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M18 6 6 18M6 6l12 12" />
                </svg>
            </button>
        </div>
    @endif

    @if ($errors->any())
        <div
            data-toast
            data-toast-type="error"
            data-toast-key="flash-validation"
            role="alert"
            class="glass-toast pointer-events-auto flex items-start gap-3 p-3.5"
        >
            <span aria-hidden="true" class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-lg border border-[var(--danger-border)] bg-[var(--danger-bg)] text-[var(--danger-text)]">
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M12 8v5M12 16.5h.01" />
                </svg>
            </span>
            <div class="min-w-0 flex-1">
                <p class="text-xs font-bold text-[var(--danger-text)]">Validasi Gagal</p>
                <p data-toast-message class="mt-0.5 text-xs leading-relaxed text-[var(--ink-secondary)]">{{ $errors->first() }}</p>
            </div>
            <button
                type="button"
                data-toast-close
                aria-label="Tutup notifikasi"
                class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-[var(--ink-muted)] transition hover:bg-[var(--lavender-soft)] hover:text-[var(--ink-primary)]"
            >
                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M18 6 6 18M6 6l12 12" />
                </svg>
            </button>
        </div>
    @endif
</div>
