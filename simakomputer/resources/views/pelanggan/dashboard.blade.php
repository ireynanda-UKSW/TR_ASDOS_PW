@extends('layouts.app')

@section('title', 'Dashboard Pelanggan - SimaKomputer')

@section('content')
<main class="container">
    <div class="page-header">
        <div>
            <h1>Dashboard Pelanggan</h1>
            <p>Halo, {{ $user->name }}! Selamat datang di area pelanggan SimaKomputer.</p>
        </div>
        <span class="badge badge-pelanggan">Role: Pelanggan</span>
    </div>

    <div class="grid grid-3">
        <div class="card">
            <div class="stat-label">Nama Akun</div>
            <div style="font-size: 1.125rem; font-weight: 700;">{{ $user->name }}</div>
        </div>
        <div class="card">
            <div class="stat-label">Email</div>
            <div style="font-size: 1.05rem; font-weight: 600;">{{ $user->email }}</div>
        </div>
        <div class="card">
            <div class="stat-label">Status Akun</div>
            <div style="font-size: 1.05rem; font-weight: 600; color: var(--pelanggan-text);">Aktif (Pelanggan)</div>
        </div>
    </div>
</main>
@endsection
