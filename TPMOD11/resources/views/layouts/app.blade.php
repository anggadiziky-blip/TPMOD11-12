<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') · TP Modul 11 Laravel</title>
    <style>
        :root {
            --bg: #f3f5f9;
            --card: #ffffff;
            --text: #1d2433;
            --muted: #6b7385;
            --line: #e3e7ef;
            --primary: #b3122e;
            --primary-dark: #8d0e24;
            --ok-bg: #e7f6ec;
            --ok-text: #1d6b3a;
            --err: #c0262d;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Segoe UI", system-ui, -apple-system, sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        header {
            background: var(--primary);
            color: #fff;
        }
        .nav {
            max-width: 880px;
            margin: 0 auto;
            padding: 14px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .brand { font-weight: 700; letter-spacing: .3px; }
        .nav a {
            color: #fff;
            text-decoration: none;
            margin-left: 18px;
            opacity: .85;
            font-size: 15px;
        }
        .nav a:hover, .nav a.active { opacity: 1; text-decoration: underline; }
        main {
            flex: 1;
            width: 100%;
            max-width: 560px;
            margin: 48px auto;
            padding: 0 20px;
        }
        .card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(20, 30, 60, .06);
            overflow: hidden;
        }
        .card-head { padding: 22px 26px 6px; }
        .card-head h1 { margin: 0 0 6px; font-size: 22px; }
        .card-head p { margin: 0; color: var(--muted); font-size: 14px; }
        .card-body { padding: 20px 26px 26px; }
        label { display: block; font-weight: 600; font-size: 14px; margin-bottom: 6px; }
        input[type=text] {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid var(--line);
            border-radius: 8px;
            font-size: 15px;
            outline: none;
        }
        input[type=text]:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(179, 18, 46, .12); }
        input.invalid { border-color: var(--err); }
        .field { margin-bottom: 18px; }
        .error { color: var(--err); font-size: 13px; margin-top: 5px; }
        .actions { display: flex; gap: 10px; justify-content: flex-end; margin-top: 8px; }
        .btn {
            display: inline-block;
            border: none;
            border-radius: 8px;
            padding: 10px 18px;
            font-size: 15px;
            cursor: pointer;
            text-decoration: none;
            font-family: inherit;
        }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-light { background: #eef0f5; color: var(--text); }
        .btn-light:hover { background: #e2e5ed; }
        .alert {
            background: var(--ok-bg);
            color: var(--ok-text);
            border-radius: 8px;
            padding: 12px 16px;
            margin-bottom: 18px;
            font-size: 14px;
        }
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
        table.data th, table.data td { text-align: left; padding: 12px 4px; border-bottom: 1px solid var(--line); }
        table.data th { width: 110px; color: var(--muted); font-weight: 600; font-size: 14px; }
        table.data td { font-size: 17px; font-weight: 600; }
        .empty { text-align: center; color: var(--muted); padding: 10px 0 20px; }
        .meta { font-size: 12px; color: var(--muted); margin-top: 14px; word-break: break-all; }
        footer { text-align: center; color: var(--muted); font-size: 13px; padding: 18px; }
    </style>
</head>
<body>
    <header>
        <div class="nav">
            <span class="brand">Data Mahasiswa</span>
            <nav>
                <a href="{{ route('mahasiswa.form') }}" class="{{ request()->routeIs('mahasiswa.form') ? 'active' : '' }}">Form Input</a>
                <a href="{{ route('mahasiswa.tampil') }}" class="{{ request()->routeIs('mahasiswa.tampil') ? 'active' : '' }}">Tampil Data</a>
            </nav>
        </div>
    </header>

    <main>
        @if (session('status'))
            <div class="alert">{{ session('status') }}</div>
        @endif

        @yield('content')
    </main>

    <footer>TP Modul 11 Pemrograman Web · Laravel MVC &amp; Session</footer>
</body>
</html>
