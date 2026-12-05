@extends('admin.layouts.admin')

@section('title', 'Kelola Pengguna | Admin simakomputer.')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <span class="chip-lavender">Manajemen Akun</span>
                <h1 class="mt-2 text-2xl font-bold tracking-tight text-[var(--ink-primary)] sm:text-3xl">
                    Kelola Pengguna
                </h1>
                <p class="mt-1 text-sm text-[var(--ink-secondary)]">
                    Tambah akun pengelola baru, ubah peran antara admin dan pelanggan, serta pantau jumlah pesanan tiap akun.
                </p>
            </div>
        </div>

        <div class="grid gap-6 xl:grid-cols-12">
            {{-- Form Tambah Akun Baru --}}
            <section aria-labelledby="tambah-pengguna-heading" class="glass-panel h-fit p-6 xl:col-span-4">
                <h2 id="tambah-pengguna-heading" class="text-base font-bold text-[var(--ink-primary)]">
                    Tambah Akun Baru
                </h2>
                <p class="mt-1 text-xs text-[var(--ink-secondary)]">
                    Buat akun admin tambahan atau akun pelanggan baru secara langsung.
                </p>

                <form method="POST" action="{{ route('admin.users.store') }}" data-loading-form class="mt-4 space-y-3.5">
                    @csrf

                    <div>
                        <label for="new-user-name" class="mb-1 block text-xs font-semibold text-[var(--ink-primary)]">Nama Lengkap</label>
                        <input id="new-user-name" type="text" name="name" value="{{ old('name') }}" required class="field-glass text-sm">
                        @error('name')<p class="mt-1 text-xs text-[var(--danger-text)]">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="new-user-email" class="mb-1 block text-xs font-semibold text-[var(--ink-primary)]">Email</label>
                        <input id="new-user-email" type="email" name="email" value="{{ old('email') }}" required class="field-glass text-sm">
                        @error('email')<p class="mt-1 text-xs text-[var(--danger-text)]">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="new-user-password" class="mb-1 block text-xs font-semibold text-[var(--ink-primary)]">Password</label>
                        <input id="new-user-password" type="password" name="password" required placeholder="Minimal 8 karakter" class="field-glass text-sm">
                        @error('password')<p class="mt-1 text-xs text-[var(--danger-text)]">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="new-user-role" class="mb-1 block text-xs font-semibold text-[var(--ink-primary)]">Peran Akun</label>
                        <select id="new-user-role" name="role" required class="field-glass text-sm">
                            <option value="pelanggan" @selected(old('role') === 'pelanggan')>Pelanggan</option>
                            <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                        </select>
                    </div>

                    <button type="submit" data-loading-text="Menyimpan..." class="btn-lavender w-full text-sm">
                        Buat Akun
                    </button>
                </form>
            </section>

            {{-- Daftar Akun --}}
            <section aria-labelledby="daftar-pengguna-heading" class="glass-panel p-6 xl:col-span-8">
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <h2 id="daftar-pengguna-heading" class="text-base font-bold text-[var(--ink-primary)]">
                        Daftar Akun Terdaftar ({{ $users->count() }})
                    </h2>

                    <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap items-end gap-2">
                        <div>
                            <label for="user-search" class="sr-only">Cari nama atau email</label>
                            <input id="user-search" type="search" name="q" value="{{ $filters['q'] }}" placeholder="Cari nama / email" class="field-glass w-44 text-xs">
                        </div>
                        <div>
                            <label for="user-role-filter" class="sr-only">Filter peran</label>
                            <select id="user-role-filter" name="role" class="field-glass w-32 text-xs">
                                <option value="">Semua Peran</option>
                                <option value="admin" @selected($filters['role'] === 'admin')>Admin</option>
                                <option value="pelanggan" @selected($filters['role'] === 'pelanggan')>Pelanggan</option>
                            </select>
                        </div>
                        <button type="submit" class="btn-glass px-3 text-xs">Saring</button>
                    </form>
                </div>

                @if ($users->isEmpty())
                    <p class="mt-6 rounded-xl border border-dashed border-[var(--divider)] p-8 text-center text-sm text-[var(--ink-secondary)]">
                        Tidak ada pengguna yang cocok dengan pencarian Anda.
                    </p>
                @else
                    <div class="mt-4 overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="border-b border-[var(--divider)] text-xs text-[var(--ink-muted)]">
                                    <th class="py-2.5 pr-3 font-semibold">Pengguna</th>
                                    <th class="py-2.5 pr-3 font-semibold">Pesanan</th>
                                    <th class="py-2.5 pr-3 font-semibold">Peran</th>
                                    <th class="py-2.5 text-right font-semibold">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[var(--divider)]">
                                @foreach ($users as $account)
                                    <tr>
                                        <td class="py-3 pr-3">
                                            <p class="font-semibold text-[var(--ink-primary)]">
                                                {{ $account->name }}
                                                @if ($account->id === auth()->id())
                                                    <span class="chip-lavender ml-1 text-[11px]">Anda</span>
                                                @endif
                                            </p>
                                            <p class="text-xs text-[var(--ink-muted)]">{{ $account->email }}</p>
                                        </td>
                                        <td class="tabular-nums py-3 pr-3 font-semibold text-[var(--ink-secondary)]">
                                            {{ $account->orders_count }}
                                        </td>
                                        <td class="py-3 pr-3">
                                            @if ($account->id === auth()->id())
                                                <span class="chip-lavender">{{ $account->role }}</span>
                                            @else
                                                <form method="POST" action="{{ route('admin.users.role', $account) }}" class="flex items-center gap-2">
                                                    @csrf
                                                    @method('PATCH')
                                                    <label for="role-{{ $account->id }}" class="sr-only">Peran {{ $account->name }}</label>
                                                    <select id="role-{{ $account->id }}" name="role" class="field-glass min-h-9 w-28 px-2 py-1 text-xs">
                                                        <option value="pelanggan" @selected($account->role === 'pelanggan')>pelanggan</option>
                                                        <option value="admin" @selected($account->role === 'admin')>admin</option>
                                                    </select>
                                                    <button type="submit" class="btn-glass min-h-9 px-2.5 py-1 text-xs">Simpan</button>
                                                </form>
                                            @endif
                                        </td>
                                        <td class="py-3 text-right">
                                            @if ($account->id === auth()->id())
                                                <span class="text-xs text-[var(--ink-muted)]">Sesi aktif</span>
                                            @else
                                                <form method="POST" action="{{ route('admin.users.destroy', $account) }}" onsubmit="return confirm('Hapus akun {{ addslashes($account->name) }}?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-danger-soft min-h-9 px-3 py-1 text-xs">Hapus</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        </div>
    </div>
@endsection
