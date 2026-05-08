<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Website Laravel' }}</title>
    <style>
        :root {
            --bg: #f4f7fb;
            --card: #ffffff;
            --text: #122031;
            --muted: #5f6f82;
            --line: #dfe7f1;
            --accent: #0077b6;
            --accent-dark: #075985;
            --danger: #dc2626;
            --success: #15803d;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            color: var(--text);
            background: var(--bg);
            min-height: 100vh;
        }
        a { color: inherit; text-decoration: none; }
        .container { width: min(1080px, 94%); margin: 34px auto; }
        .nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 20px;
        }
        .brand { font-weight: 800; font-size: 1.15rem; color: var(--accent-dark); }
        .nav-links { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .btn, button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 38px;
            padding: 8px 14px;
            border-radius: 8px;
            border: 1px solid var(--line);
            background: #fff;
            color: var(--text);
            font-weight: 700;
            cursor: pointer;
        }
        .btn-primary { background: var(--accent); border-color: var(--accent); color: #fff; }
        .btn-danger { background: var(--danger); border-color: var(--danger); color: #fff; }
        .btn-muted { color: var(--muted); }
        .panel {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 14px;
            box-shadow: 0 14px 34px rgba(7, 30, 64, 0.07);
            overflow: hidden;
        }
        .panel-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 22px 24px;
            border-bottom: 1px solid var(--line);
        }
        h1 { margin: 0; font-size: 1.5rem; }
        .muted { color: var(--muted); }
        .content { padding: 24px; }
        .alert { margin-bottom: 16px; padding: 12px 14px; border-radius: 8px; }
        .alert-success { background: #dcfce7; color: var(--success); }
        .alert-error { background: #fee2e2; color: #991b1b; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 13px 12px; border-bottom: 1px solid var(--line); text-align: left; vertical-align: top; }
        th { color: var(--muted); font-size: 0.82rem; text-transform: uppercase; letter-spacing: 0.04em; }
        .actions { display: flex; gap: 8px; flex-wrap: wrap; }
        form { margin: 0; }
        .form-grid { display: grid; gap: 16px; max-width: 720px; }
        label { display: grid; gap: 7px; font-weight: 700; }
        input, textarea {
            width: 100%;
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 10px 12px;
            color: var(--text);
            background: #fff;
        }
        textarea { min-height: 120px; resize: vertical; }
        .form-actions { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }
        .pagination { margin-top: 16px; }
        @media (max-width: 720px) {
            .nav, .panel-head { align-items: flex-start; flex-direction: column; }
            table { min-width: 720px; }
            .table-wrap { overflow-x: auto; }
        }
    </style>
</head>
<body>
    <main class="container">
        <nav class="nav">
            <a class="brand" href="{{ route('weather.index') }}">Monitoring Jawa Timur</a>
            <div class="nav-links">
                <a class="btn btn-muted" href="{{ route('weather.index') }}">Beranda</a>
                <a class="btn btn-primary" href="{{ route('produk.index') }}">CRUD Produk</a>
                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-muted">Logout {{ auth()->user()->name }}</button>
                    </form>
                @endauth
            </div>
        </nav>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
