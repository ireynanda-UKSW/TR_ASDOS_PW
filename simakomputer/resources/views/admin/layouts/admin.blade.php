<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel | simakomputer.')</title>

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

    <div data-page-shell data-layout="admin">
    <a href="#admin-main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 btn-lavender">
        Lewati ke konten admin
    </a>

    <div class="mx-auto flex min-h-screen w-full max-w-[1440px] flex-col lg:flex-row">
        {{-- Desktop & Mobile Admin Sidebar --}}
        <aside aria-label="Menu Admin" class="glass-nav lg:glass-panel lg:m-4 lg:flex lg:w-68 lg:shrink-0 lg:flex-col lg:justify-between lg:self-start lg:sticky lg:top-4">
            <div class="flex items-center justify-between gap-3 px-4 py-3.5 lg:block lg:p-5">
                <div class="flex items-center gap-2">
                    <a href="{{ route('home') }}" title="Ke halaman utama simakomputer." class="inline-flex items-baseline text-xl font-bold tracking-tight text-[var(--ink-primary)] transition hover:opacity-80">
                        <span>simakomputer<span class="text-[var(--lavender-solid)]">.</span></span>
                    </a>
                    <a href="{{ route('admin.dashboard') }}" title="Dashboard Admin" class="chip-lavender text-[11px]">Admin</a>
                </div>

                <div class="flex items-center gap-2 lg:hidden">
                    <button
                        type="button"
                        data-theme-toggle
                        aria-pressed="false"
                        aria-label="Aktifkan mode gelap"
                        class="btn-glass px-3 text-xs"
                    >
                        <svg data-icon-moon aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z" />
                        </svg>
                        <svg data-icon-sun aria-hidden="true" class="hidden h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="4" />
                            <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41" />
                        </svg>
                    </button>
                    <button
                        type="button"
                        data-mobile-menu-toggle
                        aria-expanded="false"
                        aria-controls="admin-sidebar-nav"
                        aria-label="Buka menu navigasi admin"
                        class="btn-glass px-3"
                    >
                        <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 7h16M4 12h16M4 17h16" />
                        </svg>
                    </button>
                </div>

                <div class="mt-4 hidden items-center gap-2.5 rounded-xl bg-[var(--glass-bg-subtle)] p-3 lg:flex">
                    <span aria-hidden="true" class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[var(--lavender-soft)] text-[var(--lavender-solid)]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z" />
                            <path d="m9 12 2 2 4-4" />
                        </svg>
                    </span>
                    <div class="min-w-0">
                        <p class="truncate text-sm font-bold text-[var(--ink-primary)]">{{ auth()->user()->name }}</p>
                        <p class="truncate text-xs text-[var(--ink-muted)]">{{ auth()->user()->email }}</p>
                    </div>
                </div>
            </div>

            <div id="admin-sidebar-nav" data-mobile-menu class="hidden border-t border-[var(--divider)] px-4 py-4 lg:block lg:border-t-0 lg:px-4 lg:pt-0">
                <nav data-admin-sidebar-links aria-label="Navigasi panel admin" class="flex flex-col gap-1.5">
                    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'btn-lavender' : 'btn-glass' }} justify-between text-sm">
                        <span>Dashboard Admin</span>
                    </a>
                    <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'btn-lavender' : 'btn-glass' }} justify-between text-sm">
                        <span>Kelola Produk</span>
                        <span class="tabular-nums rounded-md bg-black/10 px-1.5 py-0.5 text-xs">{{ $adminNavCounts['products'] ?? 0 }}</span>
                    </a>
                    <a href="{{ route('admin.banners.index') }}" class="{{ request()->routeIs('admin.banners.*') ? 'btn-lavender' : 'btn-glass' }} justify-between text-sm">
                        <span>Banner Iklan</span>
                        <span class="tabular-nums rounded-md bg-black/10 px-1.5 py-0.5 text-xs">{{ $adminNavCounts['banners'] ?? 0 }}</span>
                    </a>
                    <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'btn-lavender' : 'btn-glass' }} justify-between text-sm">
                        <span>Pesanan Pelanggan</span>
                        @if (($adminNavCounts['pending_orders'] ?? 0) > 0)
                            <span class="tabular-nums rounded-md bg-[#9a3412] px-1.5 py-0.5 text-xs text-white">{{ $adminNavCounts['pending_orders'] }}</span>
                        @endif
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'btn-lavender' : 'btn-glass' }} justify-between text-sm">
                        <span>Kelola Pengguna</span>
                        <span class="tabular-nums rounded-md bg-black/10 px-1.5 py-0.5 text-xs">{{ $adminNavCounts['users'] ?? 0 }}</span>
                    </a>
                </nav>

                <div class="mt-5 space-y-2 border-t border-[var(--divider)] pt-4">
                    <a href="{{ route('home') }}" class="btn-glass w-full justify-start text-sm">
                        Lihat Etalase Toko
                    </a>
                    <button
                        type="button"
                        data-theme-toggle
                        aria-pressed="false"
                        aria-label="Aktifkan mode gelap"
                        class="btn-glass hidden w-full justify-start text-sm lg:inline-flex"
                    >
                        <svg data-icon-moon aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z" />
                        </svg>
                        <svg data-icon-sun aria-hidden="true" class="hidden h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="4" />
                            <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41" />
                        </svg>
                        <span data-theme-label>Gelap</span>
                    </button>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-danger-soft w-full text-sm">Keluar dari Admin</button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- Admin Main Workspace --}}
        <div class="flex min-w-0 flex-1 flex-col">
            <main id="admin-main" class="flex-1 px-4 pt-5 pb-10 sm:px-6 lg:px-8">
                @yield('content')
            </main>

            <footer class="border-t border-[var(--divider)] px-4 py-4 text-xs text-[var(--ink-muted)] sm:px-6 lg:px-8">
                Panel Administrasi simakomputer.
            </footer>
        </div>
    </div>
    </div>
</body>
</html>
