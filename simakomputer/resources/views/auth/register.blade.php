@extends('layouts.app')

@section('title', 'Daftar Pelanggan - SimaKomputer')

@section('content')
<main class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-header">
            <h1>Daftar Akun Pelanggan</h1>
            <p>Buat akun baru untuk mengakses layanan pelanggan</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                Periksa kembali data yang Anda masukkan.
            </div>
        @endif

        <form method="POST" action="{{ route('register.store') }}">
            @csrf

            <div class="form-group">
                <label for="name" class="form-label">Nama Lengkap</label>
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    autofocus
                    autocomplete="name"
                    placeholder="Masukkan nama lengkap"
                    class="form-control @error('name') is-invalid @enderror"
                >
                @error('name')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autocomplete="email"
                    placeholder="nama@email.com"
                    class="form-control @error('email') is-invalid @enderror"
                >
                @error('email')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="new-password"
                    placeholder="Minimal 8 karakter"
                    class="form-control @error('password') is-invalid @enderror"
                >
                @error('password')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                    placeholder="Ulangi password"
                    class="form-control"
                >
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                Daftar sebagai Pelanggan
            </button>
        </form>

        <div class="auth-footer">
            Sudah punya akun?
            <a href="{{ route('login') }}">Masuk di sini</a>
        </div>
    </div>
</main>
@endsection
