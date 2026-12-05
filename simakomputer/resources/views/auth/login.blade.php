@extends('layouts.app')

@section('title', 'Masuk | simakomputer.')

@section('content')
    <div class="mx-auto flex max-w-5xl items-center justify-center px-4 py-12 sm:px-6 lg:px-8">
        <div class="glass-panel grid w-full overflow-hidden lg:grid-cols-12">
            <div class="flex flex-col justify-between bg-[var(--lavender-soft)]/70 p-8 lg:col-span-5">
                <div class="space-y-3">
                    <a href="{{ route('home') }}" class="inline-flex items-baseline text-2xl font-bold tracking-tight text-[var(--ink-primary)]">
                        <span>simakomputer</span><span class="text-[var(--lavender-solid)]">.</span>
                    </a>
                    <h1 class="text-2xl font-bold leading-snug text-[var(--ink-primary)]">
                        Masuk ke Akun Admin atau Pelanggan
                    </h1>
                    <p class="text-sm leading-relaxed text-[var(--ink-secondary)]">
                        Satu pintu autentikasi untuk mengelola katalog, banner promo, dan pesanan toko atau melacak transaksi belanja Anda.
                    </p>
                </div>

                <div class="mt-8 space-y-2.5 rounded-xl border border-[var(--divider)] bg-[var(--glass-bg-strong)] p-4">
                    <p class="text-xs font-bold text-[var(--ink-primary)]">Akun Demo Tersedia (Database MySQL)</p>
                    <div class="space-y-2 text-xs text-[var(--ink-secondary)]">
                        <div class="flex items-center justify-between gap-2">
                            <span><strong>Admin:</strong> admin@simakomputer.test</span>
                            <button
                                type="button"
                                data-fill-login
                                data-email="admin@simakomputer.test"
                                data-password="password"
                                class="btn-glass min-h-8 px-2.5 py-1 text-xs"
                            >
                                Isi Admin
                            </button>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span><strong>Pelanggan:</strong> pelanggan@simakomputer.test</span>
                            <button
                                type="button"
                                data-fill-login
                                data-email="pelanggan@simakomputer.test"
                                data-password="password"
                                class="btn-glass min-h-8 px-2.5 py-1 text-xs"
                            >
                                Isi Pelanggan
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-8 sm:p-10 lg:col-span-7">
                <form method="POST" action="{{ route('login.attempt') }}" data-loading-form class="space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-semibold text-[var(--ink-primary)]">Email</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="email"
                            placeholder="nama@email.com"
                            class="field-glass"
                        >
                        @error('email')
                            <p role="alert" class="mt-1.5 text-xs font-medium text-[var(--danger-text)]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="mb-1.5 block text-sm font-semibold text-[var(--ink-primary)]">Password</label>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan password Anda"
                            class="field-glass"
                        >
                        @error('password')
                            <p role="alert" class="mt-1.5 text-xs font-medium text-[var(--danger-text)]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between text-sm">
                        <label for="remember" class="inline-flex items-center gap-2 text-[var(--ink-secondary)]">
                            <input id="remember" type="checkbox" name="remember" value="1" @checked(old('remember'))>
                            <span>Ingat sesi saya</span>
                        </label>
                    </div>

                    <button type="submit" data-loading-text="Memeriksa akun..." class="btn-lavender w-full">
                        Masuk ke Akun
                    </button>
                </form>

                <p class="mt-6 text-center text-sm text-[var(--ink-secondary)]">
                    Belum memiliki akun pelanggan?
                    <a href="{{ route('register') }}" class="font-semibold text-[var(--lavender-solid)] underline">Daftar di sini</a>
                </p>
            </div>
        </div>
    </div>
@endsection
