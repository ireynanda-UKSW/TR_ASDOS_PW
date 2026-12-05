<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SimaKomputer')</title>
    <style>
        :root {
            --bg: #f4f6fb;
            --surface: #ffffff;
            --surface-muted: #f8fafc;
            --border: #e2e8f0;
            --text: #0f172a;
            --text-muted: #64748b;
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --admin-bg: #eef2ff;
            --admin-text: #3730a3;
            --pelanggan-bg: #ecfdf5;
            --pelanggan-text: #065f46;
            --danger-bg: #fef2f2;
            --danger-border: #fecaca;
            --danger-text: #b91c1c;
            --success-bg: #f0fdf4;
            --success-border: #bbf7d0;
            --success-text: #15803d;
            --shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.08), 0 8px 10px -6px rgba(15, 23, 42, 0.04);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, BlinkMacSystemFont, Roboto, sans-serif;
            background-color: var(--bg);
            color: var(--text);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        a {
            color: var(--primary);
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        .navbar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 0.875rem 1.5rem;
        }

        .navbar-inner {
            max-width: 1120px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .brand {
            font-size: 1.125rem;
            font-weight: 700;
            color: var(--text);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .brand:hover {
            text-decoration: none;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 0.875rem;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            padding: 0.2rem 0.65rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.02em;
            text-transform: uppercase;
        }

        .badge-admin {
            background: var(--admin-bg);
            color: var(--admin-text);
        }

        .badge-pelanggan {
            background: var(--pelanggan-bg);
            color: var(--pelanggan-text);
        }

        .container {
            width: 100%;
            max-width: 1120px;
            margin: 0 auto;
            padding: 2rem 1.5rem;
            flex: 1;
        }

        .auth-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }

        .auth-card {
            width: 100%;
            max-width: 440px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 1rem;
            box-shadow: var(--shadow);
            padding: 2rem;
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 0.875rem;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06);
            padding: 1.5rem;
        }

        .auth-header {
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .auth-header h1 {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }

        .auth-header p {
            color: var(--text-muted);
            font-size: 0.925rem;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-label {
            display: block;
            font-size: 0.875rem;
            font-weight: 600;
            margin-bottom: 0.375rem;
            color: var(--text);
        }

        .form-control {
            width: 100%;
            padding: 0.65rem 0.85rem;
            font-size: 0.95rem;
            border: 1px solid var(--border);
            border-radius: 0.5rem;
            background: var(--surface);
            color: var(--text);
            transition: border-color 0.15s, box-shadow 0.15s;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }

        .form-control.is-invalid {
            border-color: #ef4444;
        }

        .error-text {
            color: var(--danger-text);
            font-size: 0.8rem;
            margin-top: 0.3rem;
        }

        .checkbox-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.25rem;
            font-size: 0.875rem;
        }

        .checkbox-label {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            color: var(--text-muted);
            cursor: pointer;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            padding: 0.65rem 1.15rem;
            border-radius: 0.5rem;
            font-size: 0.925rem;
            font-weight: 600;
            border: 1px solid transparent;
            cursor: pointer;
            transition: background-color 0.15s, border-color 0.15s;
        }

        .btn-primary {
            background: var(--primary);
            color: #ffffff;
        }

        .btn-primary:hover {
            background: var(--primary-hover);
            text-decoration: none;
        }

        .btn-outline {
            background: var(--surface);
            color: var(--text);
            border-color: var(--border);
        }

        .btn-outline:hover {
            background: var(--surface-muted);
            text-decoration: none;
        }

        .btn-block {
            width: 100%;
        }

        .alert {
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            margin-bottom: 1.25rem;
            border: 1px solid transparent;
        }

        .alert-danger {
            background: var(--danger-bg);
            border-color: var(--danger-border);
            color: var(--danger-text);
        }

        .alert-success {
            background: var(--success-bg);
            border-color: var(--success-border);
            color: var(--success-text);
        }

        .auth-footer {
            margin-top: 1.25rem;
            text-align: center;
            font-size: 0.875rem;
            color: var(--text-muted);
        }

        .demo-box {
            margin-top: 1.25rem;
            padding: 0.85rem 1rem;
            background: var(--surface-muted);
            border: 1px dashed var(--border);
            border-radius: 0.5rem;
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        .demo-box strong {
            color: var(--text);
        }

        .grid {
            display: grid;
            gap: 1.25rem;
        }

        .grid-3 {
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        }

        .stat-label {
            font-size: 0.85rem;
            color: var(--text-muted);
            margin-bottom: 0.25rem;
        }

        .stat-value {
            font-size: 1.875rem;
            font-weight: 700;
            color: var(--text);
        }

        .page-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .page-header h1 {
            font-size: 1.625rem;
            font-weight: 700;
        }

        .page-header p {
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
        }

        th, td {
            text-align: left;
            padding: 0.75rem 0.875rem;
            border-bottom: 1px solid var(--border);
        }

        th {
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--text-muted);
            background: var(--surface-muted);
        }

        tr:last-child td {
            border-bottom: none;
        }
    </style>
</head>
<body>
    @auth
        <header class="navbar">
            <div class="navbar-inner">
                <a href="{{ route(auth()->user()->dashboardRoute()) }}" class="brand">
                    SimaKomputer
                </a>
                <div class="nav-actions">
                    <span class="badge {{ auth()->user()->isAdmin() ? 'badge-admin' : 'badge-pelanggan' }}">
                        {{ auth()->user()->role }}
                    </span>
                    <span style="font-size: 0.9rem; color: var(--text-muted);">
                        {{ auth()->user()->name }}
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline" style="padding: 0.45rem 0.9rem; font-size: 0.85rem;">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </header>
    @endauth

    @yield('content')
</body>
</html>
