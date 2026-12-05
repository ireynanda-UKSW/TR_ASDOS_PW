@extends('layouts.app')

@section('title', 'Login - SimaKomputer')

@section('content')
<main class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-header">
            <h1>Masuk ke SimaKomputer</h1>
            <p>Login untuk akun Admin dan Pelanggan</p>
        </div>

        @if (session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}">
            @csrf

            <div class="form-group">
                <label for="email" class="form-label">Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="email"
                    placeholder="nama@simakomputer.test"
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
                    autocomplete="current-password"
                    placeholder="Masukkan password"
                    class="form-control @error('password') is-invalid @enderror"
                >
                @error('password')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="checkbox-row">
                <label class="checkbox-label">
                    <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                    <span>Ingat saya</span>
                </label>
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                Masuk
            </button>
        </form>

        <div class="auth-footer">
            Belum punya akun pelanggan?
            <a href="{{ route('register') }}">Daftar di sini</a>
        </div>

        @if (app()->isLocal())
            <div class="demo-box">
                <div><strong>Akun Demo (Seeder):</strong></div>
                <div>Admin: <code>admin@simakomputer.test</code> / <code>password</code></div>
                <div>Pelanggan: <code>pelanggan@simakomputer.test</code> / <code>password</code></div>
            </div>
        @endif
    </div>
</main>
@endsection
