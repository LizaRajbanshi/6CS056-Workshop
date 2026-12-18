<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Training Institute')</title>
    <style>
        :root {
            --green-900: #1f3a1f;
            --green-700: #3f6b3a;
            --green-100: #e8f0e4;
            --bg: #f6f6f1;
            --card: #ffffff;
            --text: #1f2937;
            --muted: #6b7280;
            --border: #e5e7eb;
            --danger: #dc2626;
            --danger-bg: #fef2f2;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.5;
        }
        body.with-sidebar { display: flex; min-height: 100vh; }

        /* ---------- Sidebar (logged in) ---------- */
        .sidebar {
            width: 240px;
            background: var(--green-900);
            color: #fff;
            padding: 24px 16px;
            display: flex;
            flex-direction: column;
            position: sticky;
            top: 0;
            height: 100vh;
        }
        .sidebar .brand { font-size: 1.2rem; font-weight: 700; margin: 0 8px 28px; }
        .sidebar .brand small { display: block; font-weight: 400; font-size: .75rem; opacity: .7; }
        .sidebar .links { display: flex; flex-direction: column; gap: 6px; }
        .sidebar .links a {
            color: #d7e5d2;
            text-decoration: none;
            padding: 10px 12px;
            border-radius: 8px;
        }
        .sidebar .links a:hover { background: rgba(255,255,255,.08); }
        .sidebar .links a.active { background: var(--green-700); color: #fff; }
        .sidebar .user {
            margin-top: auto;
            padding: 12px;
            border-top: 1px solid rgba(255,255,255,.15);
            font-size: .85rem;
        }
        .sidebar .user span { display: block; opacity: .7; font-size: .75rem; text-transform: capitalize; }
        .sidebar .user button {
            margin-top: 10px;
            width: 100%;
            background: transparent;
            color: #fff;
            border: 1px solid rgba(255,255,255,.4);
        }
        .sidebar .user button:hover { background: rgba(255,255,255,.12); }

        /* ---------- Top bar (guest) ---------- */
        .topbar {
            background: var(--green-900);
            padding: 14px 32px;
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .topbar .brand { color: #fff; font-weight: 700; margin-right: auto; }
        .topbar a { color: #d7e5d2; text-decoration: none; }
        .topbar a:hover { color: #fff; }

        /* ---------- Main content ---------- */
        main { flex: 1; padding: 32px; min-width: 0; }
        body.guest main {
            max-width: 420px;
            margin: 48px auto;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 32px;
            box-shadow: 0 4px 18px rgba(0,0,0,.06);
        }
        h1 { margin: 0 0 20px; font-size: 1.8rem; color: var(--green-900); }
        h3 { margin: 0 0 6px; }
        a { color: var(--green-700); }

        /* ---------- Buttons ---------- */
        button, h1 + a {
            font: inherit;
            cursor: pointer;
            background: var(--green-700);
            color: #fff;
            border: 1px solid var(--green-700);
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-block;
        }
        button:hover, h1 + a:hover { background: var(--green-900); border-color: var(--green-900); }
        button:disabled { opacity: .5; cursor: not-allowed; }
        form button[type=submit] { margin-top: 4px; }

        /* ---------- Flash + errors ---------- */
        .flash {
            background: var(--green-100);
            border: 1px solid #c5d9bf;
            color: var(--green-900);
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .errors {
            background: var(--danger-bg);
            border: 1px solid #fecaca;
            color: #991b1b;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .errors ul { margin: 0; padding-left: 20px; }

        /* ---------- Forms ---------- */
        label { display: block; font-weight: 600; font-size: .9rem; margin-bottom: 4px; }
        input[type=text], input[type=email], input[type=password], input[type=search],
        input[type=number], input[type=date], select, textarea {
            width: 100%;
            font: inherit;
            padding: 9px 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: #fff;
            margin-top: 4px;
        }
        input:focus, select:focus, textarea:focus {
            outline: 2px solid var(--green-700);
            border-color: transparent;
        }
        input[type=checkbox] { width: auto; margin-right: 6px; }
        main > form, main > div > form { max-width: 520px; }
        body.guest main form p { margin: 0 0 16px; }
        body.guest main form button { width: 100%; }

        /* ---------- Tables ---------- */
        table {
            width: 100%;
            margin-top: 20px;
            background: var(--card);
            border: 1px solid var(--border);
            border-collapse: separate;
            border-spacing: 0;
            border-radius: 12px;
            overflow: hidden;
        }
        th {
            background: var(--green-100);
            color: var(--green-900);
            text-align: left;
            font-size: .8rem;
            text-transform: uppercase;
            letter-spacing: .04em;
        }
        th, td { padding: 12px 16px; border: 0; border-bottom: 1px solid var(--border); }
        tr:last-child td { border-bottom: 0; }
        tbody tr:hover { background: #fafaf7; }
        td a { margin-right: 8px; text-decoration: none; font-weight: 600; }
        td form { display: inline; }
        td form button {
            background: var(--danger-bg);
            color: var(--danger);
            border: 1px solid #fecaca;
            padding: 4px 12px;
            font-size: .85rem;
        }
        td form button:hover { background: var(--danger); color: #fff; }

        /* ---------- Detail pages ---------- */
        main > p { background: var(--card); border: 1px solid var(--border); border-radius: 8px; padding: 10px 16px; margin: 0 0 8px; max-width: 520px; }

        @media (max-width: 760px) {
            body.with-sidebar { flex-direction: column; }
            .sidebar { width: 100%; height: auto; position: static; }
            main { padding: 20px; }
        }
    </style>
</head>
<body class="{{ auth()->check() ? 'with-sidebar' : 'guest' }}">
    <x-navbar />

    <main>
        @if(session('success'))
            <div class="flash">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>