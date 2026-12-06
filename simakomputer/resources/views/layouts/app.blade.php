<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'simakomputer. | Toko Laptop & PC Generasi Terbaru')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script>
        (function () {
            try {
                var saved = localStorage.getItem('simakomputer-theme');
                if (saved === 'dark') {
                    document.documentElement.classList.add('dark');
                }
            } catch (e) {}
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('partials.toast')

    <div data-page-shell data-layout="storefront" class="flex min-h-screen flex-1 flex-col">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 btn-lavender">
        Lewati ke konten utama
    </a>

    <header class="glass-nav sticky top-0 z-40">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-3 px-4 py-3 sm:px-6 lg:px-8">
            <div class="flex shrink-0 items-center gap-4 xl:gap-5">
                <a href="{{ route('home') }}" class="inline-flex items-baseline text-xl font-bold tracking-tight text-[var(--ink-primary)] no-underline">
                    <span>simakomputer</span><span class="text-[var(--lavender-solid)]">.</span>
                </a>

                <nav aria-label="Navigasi utama" class="hidden items-center gap-0.5 md:flex">
                    <a href="{{ route('home') }}#katalog" class="whitespace-nowrap rounded-lg px-2.5 py-2 text-sm font-medium text-[var(--ink-secondary)] transition hover:bg-[var(--lavender-soft)] hover:text-[var(--lavender-soft-text)]">
                        Katalog
                    </a>
                    <a href="{{ route('home') }}#brand" class="whitespace-nowrap rounded-lg px-2.5 py-2 text-sm font-medium text-[var(--ink-secondary)] transition hover:bg-[var(--lavender-soft)] hover:text-[var(--lavender-soft-text)]">
                        Merek
                    </a>
                    <a href="{{ route('home') }}#promo" class="hidden whitespace-nowrap rounded-lg px-2.5 py-2 text-sm font-medium text-[var(--ink-secondary)] transition hover:bg-[var(--lavender-soft)] hover:text-[var(--lavender-soft-text)] xl:inline-flex">
                        Banner Promo
                    </a>
                </nav>
            </div>

            {{-- Kolom Pencarian Utama Desktop --}}
            <form
                method="GET"
                action="{{ route('home') }}#katalog"
                role="search"
                data-soft-search
                class="relative hidden min-w-0 flex-1 max-w-sm items-center lg:flex xl:max-w-md"
            >
                <label for="navbar-search-desktop" class="sr-only">Cari laptop, PC rakitan, atau komponen</label>
                <svg aria-hidden="true" class="pointer-events-none absolute left-3 h-4 w-4 text-[var(--ink-muted)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="7" />
                    <path d="m20 20-3.5-3.5" />
                </svg>
                <input
                    id="navbar-search-desktop"
                    type="search"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Cari laptop, RTX 5060, OLED, PC rakitan..."
                    class="field-glass min-h-10 py-1.5 pr-16 pl-9 text-sm"
                >
                <button
                    type="submit"
                    class="btn-lavender absolute right-1.5 min-h-8 rounded-lg px-3 py-1 text-xs"
                >
                    Cari
                </button>
            </form>

            <div class="flex shrink-0 items-center gap-2 sm:gap-2.5">
                <button
                    type="button"
                    data-theme-toggle
                    aria-pressed="false"
                    aria-label="Aktifkan mode gelap"
                    title="Aktifkan mode gelap"
                    class="btn-glass h-11 w-11 p-0"
                >
                    <svg data-icon-moon aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z" />
                    </svg>
                    <svg data-icon-sun aria-hidden="true" class="hidden h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="4" />
                        <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41" />
                    </svg>
                </button>

                @unless (auth()->user()?->isAdmin())
                    <a
                        href="{{ route('cart.index') }}"
                        class="btn-glass relative h-11 w-11 p-0"
                        title="Keranjang belanja"
                        aria-label="Keranjang belanja ({{ $cartCount ?? 0 }} item)"
                    >
                        <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M6 6h15l-1.5 9h-12z" />
                            <path d="M6 6 5 3H2" />
                            <circle cx="9.5" cy="20" r="1.5" />
                            <circle cx="17.5" cy="20" r="1.5" />
                        </svg>
                        @if (($cartCount ?? 0) > 0)
                            <span class="tabular-nums absolute -top-1.5 -right-1.5 inline-flex min-w-5 items-center justify-center rounded-full bg-[var(--lavender-solid)] px-1.5 py-0.5 text-[11px] font-bold leading-none text-white shadow-sm">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>
                @endunless

                @auth
                    <div class="hidden items-center gap-2 md:flex">
                        <a
                            href="{{ route(auth()->user()->dashboardRoute()) }}"
                            title="{{ auth()->user()->isAdmin() ? 'Buka Panel Admin' : 'Buka Pesanan Saya' }}"
                            class="btn-glass whitespace-nowrap px-3 text-sm"
                        >
                            @if (auth()->user()->isAdmin())
                                <svg aria-hidden="true" class="h-4 w-4 shrink-0 text-[var(--lavender-solid)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z" />
                                    <path d="m9 12 2 2 4-4" />
                                </svg>
                            @else
                                <svg aria-hidden="true" class="h-4 w-4 shrink-0 text-[var(--lavender-solid)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="8" r="4" />
                                    <path d="M5 20a7 7 0 0 1 14 0" />
                                </svg>
                            @endif
                            <span class="max-w-36 truncate">{{ auth()->user()->name }}</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn-glass whitespace-nowrap px-3 text-sm">
                                Keluar
                            </button>
                        </form>
                    </div>
                @else
                    <div class="hidden items-center gap-2 md:flex">
                        <a href="{{ route('login') }}" class="btn-glass whitespace-nowrap px-3.5 text-sm">Masuk</a>
                        <a href="{{ route('register') }}" class="btn-lavender whitespace-nowrap px-4 text-sm">Daftar Akun</a>
                    </div>
                @endauth

                <button
                    type="button"
                    data-mobile-menu-toggle
                    aria-expanded="false"
                    aria-controls="mobile-nav-drawer"
                    aria-label="Buka menu navigasi"
                    class="btn-glass px-3 md:hidden"
                >
                    <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Kolom Pencarian Utama Mobile & Tablet --}}
        <div class="border-t border-[var(--divider)] px-4 py-2 sm:px-6 lg:hidden">
            <form
                method="GET"
                action="{{ route('home') }}#katalog"
                role="search"
                data-soft-search
                class="relative mx-auto flex max-w-7xl items-center"
            >
                <label for="navbar-search-mobile" class="sr-only">Cari laptop, PC rakitan, atau komponen</label>
                <svg aria-hidden="true" class="pointer-events-none absolute left-3 h-4 w-4 text-[var(--ink-muted)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="7" />
                    <path d="m20 20-3.5-3.5" />
                </svg>
                <input
                    id="navbar-search-mobile"
                    type="search"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Cari laptop, RTX 5060, OLED, PC rakitan..."
                    class="field-glass min-h-10 py-1.5 pr-16 pl-9 text-sm"
                >
                <button
                    type="submit"
                    class="btn-lavender absolute right-1.5 min-h-8 rounded-lg px-3 py-1 text-xs"
                >
                    Cari
                </button>
            </form>
        </div>

        <div id="mobile-nav-drawer" data-mobile-menu class="hidden border-t border-[var(--divider)] px-4 py-4 md:hidden">
            <nav aria-label="Navigasi seluler" class="flex flex-col gap-2">
                <a href="{{ route('home') }}#katalog" class="rounded-xl px-3 py-2.5 text-sm font-medium text-[var(--ink-primary)] hover:bg-[var(--lavender-soft)]">
                    Katalog Produk
                </a>
                <a href="{{ route('home') }}#brand" class="rounded-xl px-3 py-2.5 text-sm font-medium text-[var(--ink-primary)] hover:bg-[var(--lavender-soft)]">
                    Merek Pilihan
                </a>
                <a href="{{ route('home') }}#promo" class="rounded-xl px-3 py-2.5 text-sm font-medium text-[var(--ink-primary)] hover:bg-[var(--lavender-soft)]">
                    Banner Promo
                </a>
                @unless (auth()->user()?->isAdmin())
                    <a href="{{ route('cart.index') }}" class="rounded-xl px-3 py-2.5 text-sm font-medium text-[var(--ink-primary)] hover:bg-[var(--lavender-soft)]">
                        Keranjang ({{ $cartCount ?? 0 }})
                    </a>
                @endunless
                <div class="mt-2 flex flex-col gap-2 border-t border-[var(--divider)] pt-3">
                    @auth
                        <a href="{{ route(auth()->user()->dashboardRoute()) }}" class="btn-lavender w-full text-sm">
                            @if (auth()->user()->isAdmin())
                                <svg aria-hidden="true" class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z" />
                                    <path d="m9 12 2 2 4-4" />
                                </svg>
                            @else
                                <svg aria-hidden="true" class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="8" r="4" />
                                    <path d="M5 20a7 7 0 0 1 14 0" />
                                </svg>
                            @endif
                            <span>{{ auth()->user()->name }}</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn-glass w-full text-sm">Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn-glass w-full text-sm">Masuk ke Akun</a>
                        <a href="{{ route('register') }}" class="btn-lavender w-full text-sm">Daftar Akun Pelanggan</a>
                    @endauth
                </div>
            </nav>
        </div>
    </header>

    <main id="main-content" class="flex-1">
        @yield('content')
    </main>

    <footer class="mt-16 border-t border-[var(--divider)] bg-[var(--glass-bg-subtle)] backdrop-blur-md">
        <div class="mx-auto max-w-7xl space-y-6 px-4 py-10 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
                <div class="max-w-md space-y-2">
                    <a href="{{ route('home') }}" class="inline-flex items-baseline text-lg font-bold tracking-tight text-[var(--ink-primary)]">
                        <span>simakomputer</span><span class="text-[var(--lavender-solid)]">.</span>
                    </a>
                    <p class="text-sm leading-relaxed text-[var(--ink-secondary)]">
                        Lengkapi setup impian Anda bersama simakomputer. Pilihan laptop gaming, ultrabook kreator, monitor OLED, dan PC rakitan kustom bergaransi resmi yang siap kirim hari ini.
                    </p>
                </div>

                <nav aria-label="Tautan footer" class="flex flex-wrap items-center gap-x-6 gap-y-2 text-sm font-medium text-[var(--ink-secondary)]">
                    <a href="{{ route('home') }}#katalog" class="hover:text-[var(--lavender-solid)]">Katalog</a>
                    <a href="{{ route('home') }}#promo" class="hover:text-[var(--lavender-solid)]">Banner Promo</a>
                    @unless (auth()->user()?->isAdmin())
                        <a href="{{ route('cart.index') }}" class="hover:text-[var(--lavender-solid)]">Keranjang</a>
                    @endunless
                    @auth
                        <a href="{{ route(auth()->user()->dashboardRoute()) }}" class="hover:text-[var(--lavender-solid)]">{{ auth()->user()->isAdmin() ? 'Dashboard' : 'Pesanan Saya' }}</a>
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.home') }}" class="hover:text-[var(--lavender-solid)]">Portal Admin</a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="hover:text-[var(--lavender-solid)]">Masuk</a>
                        <a href="{{ route('register') }}" class="hover:text-[var(--lavender-solid)]">Daftar</a>
                        <a href="{{ route('admin.home') }}" class="hover:text-[var(--lavender-solid)]">Portal Admin</a>
                    @endauth
                </nav>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[var(--divider)] pt-5">
                <p class="text-xs font-semibold text-[var(--ink-muted)]">Metode Pembayaran Digital</p>
                <div class="flex flex-wrap items-center gap-2">
                    @foreach ([
                        ['src' => '/images/payments/qris.svg', 'alt' => 'QRIS'],
                        ['src' => '/images/payments/gopay.svg', 'alt' => 'GoPay'],
                        ['src' => '/images/payments/ovo.svg', 'alt' => 'OVO'],
                        ['src' => '/images/payments/dana.svg', 'alt' => 'DANA'],
                        ['src' => '/images/payments/shopeepay.svg', 'alt' => 'ShopeePay'],
                        ['src' => '/images/payments/bca.svg', 'alt' => 'Bank BCA'],
                        ['src' => '/images/payments/mandiri.svg', 'alt' => 'Bank Mandiri'],
                        ['src' => '/images/payments/bri.svg', 'alt' => 'Bank BRI'],
                        ['src' => '/images/payments/bni.svg', 'alt' => 'Bank BNI'],
                    ] as $logo)
                        <span class="payment-logo-pill-sm" title="{{ $logo['alt'] }}">
                            <img src="{{ $logo['src'] }}" alt="{{ $logo['alt'] }}" width="56" height="18" loading="lazy" class="max-h-4 max-w-full object-contain">
                        </span>
                    @endforeach
                </div>
            </div>
        </div>
    </footer>
    </div>
</body>
</html>
