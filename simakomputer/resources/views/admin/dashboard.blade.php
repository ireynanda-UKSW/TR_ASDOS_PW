@extends('layouts.app')

@section('title', 'Dashboard Admin - SimaKomputer')

@section('content')
<main class="container">
    <div class="page-header">
        <div>
            <h1>Dashboard Admin</h1>
            <p>Selamat datang kembali, {{ $user->name }}. Anda login sebagai administrator.</p>
        </div>
        <span class="badge badge-admin">Role: Admin</span>
    </div>

    <div class="grid grid-3" style="margin-bottom: 1.5rem;">
        <div class="card">
            <div class="stat-label">Total Pengguna</div>
            <div class="stat-value">{{ $stats['total_users'] }}</div>
        </div>
        <div class="card">
            <div class="stat-label">Total Admin</div>
            <div class="stat-value">{{ $stats['total_admins'] }}</div>
        </div>
        <div class="card">
            <div class="stat-label">Total Pelanggan</div>
            <div class="stat-value">{{ $stats['total_pelanggan'] }}</div>
        </div>
    </div>

    <div class="card">
        <h2 style="font-size: 1.125rem; font-weight: 700; margin-bottom: 1rem;">Daftar Pengguna Terbaru</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Terdaftar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $listedUser)
                        <tr>
                            <td>{{ $listedUser->name }}</td>
                            <td>{{ $listedUser->email }}</td>
                            <td>
                                <span class="badge {{ $listedUser->isAdmin() ? 'badge-admin' : 'badge-pelanggan' }}">
                                    {{ $listedUser->role }}
                                </span>
                            </td>
                            <td>{{ $listedUser->created_at?->format('d M Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center; color: var(--text-muted);">
                                Belum ada pengguna terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</main>
@endsection
