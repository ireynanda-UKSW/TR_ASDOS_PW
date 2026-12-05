@extends('layouts.app')

@section('title', 'Daftar Pelanggan | simakomputer.')

@section('content')
    <div class="mx-auto flex max-w-5xl items-center justify-center px-4 py-12 sm:px-6 lg:px-8">
        <div class="glass-panel grid w-full overflow-hidden lg:grid-cols-12">
            <div class="flex flex-col justify-between bg-[var(--lavender-soft)]/70 p-8 lg:col-span-5">
                <div class="space-y-3">
                    <a href="{{ route('home') }}" class="inline-flex items-baseline text-2xl font-bold tracking-tight text-[var(--ink-primary)]">
                        <span>simakomputer</span><span class="text-[var(--lavender-solid)]">.</span>
                    </a>
                    <h1 class="text-2xl font-bold leading-snug text-[var(--ink-primary)]">
                        Buat Akun Pelanggan Baru
                    </h1>
                    <p class="text-sm leading-relaxed text-[var(--ink-secondary)]">
                        Daftar untuk menyimpan riwayat transaksi laptop dan PC rakitan, menyelesaikan checkout, serta memantau status pengiriman secara langsung.
                    </p>
                </div>

                <p class="mt-8 text-xs text-[var(--ink-muted)]">
                    Pendaftaran publik selalu dibuat dengan peran pelanggan untuk menjaga keamanan akses admin.
                </p>
            </div>

            <div class="p-8 sm:p-10 lg:col-span-7">
                <form method="POST" action="{{ route('register.store') }}" data-loading-form class="space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="mb-1.5 block text-sm font-semibold text-[var(--ink-primary)]">Nama Lengkap</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Nama lengkap Anda" class="field-glass">
                        @error('name')
                            <p role="alert" class="mt-1 text-xs font-medium text-[var(--danger-text)]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-semibold text-[var(--ink-primary)]">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="nama@email.com" class="field-glass">
                        @error('email')
                            <p role="alert" class="mt-1 text-xs font-medium text-[var(--danger-text)]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="mb-1.5 block text-sm font-semibold text-[var(--ink-primary)]">Password</label>
                        <input id="password" type="password" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter" class="field-glass">
                        @error('password')
                            <p role="alert" class="mt-1 text-xs font-medium text-[var(--danger-text)]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-1.5 block text-sm font-semibold text-[var(--ink-primary)]">Konfirmasi Password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi password" class="field-glass">
                    </div>

                    <button type="submit" data-loading-text="Mendaftarkan akun..." class="btn-lavender mt-2 w-full">
                        Daftar Sekarang
                    </button>
                </form>

                <p class="mt-6 text-center text-sm text-[var(--ink-secondary)]">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-semibold text-[var(--lavender-solid)] underline">Masuk di sini</a>
                </p>
            </div>
        </div>
    </div>
@endsection
