<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Portal E-Perpustakaan</title>
    <style>
        :root {
            --bg: #eef3f9;
            --surface: #ffffff;
            --ink: #0f2a47;
            --muted: #5a6f87;
            --line: #d3dde9;
            --accent: #1d5fa8;
            --accent-dark: #174a85;
            --ok-bg: #e3f3ea;
            --ok-ink: #17603a;
            --err-bg: #fbe9e7;
            --err-ink: #a3261b;
        }

        * { box-sizing: border-box; }

        html, body { height: 100%; }

        body {
            margin: 0;
            font-family: "Segoe UI", system-ui, -apple-system, Roboto, Arial, sans-serif;
            font-size: 15px;
            line-height: 1.5;
            color: var(--ink);
            background: var(--bg);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }

        .card {
            width: 100%;
            max-width: 400px;
            background: var(--surface);
            border: 1px solid var(--line);
            border-top: 5px solid var(--accent);
            border-radius: 10px;
            padding: 32px 30px 28px;
            box-shadow: 0 12px 32px rgba(15, 42, 71, 0.08);
        }

        h2 {
            margin: 0 0 6px;
            font-family: Georgia, "Times New Roman", serif;
            font-size: 26px;
            font-weight: 700;
            line-height: 1.2;
        }

        .subtitle {
            margin: 0 0 22px;
            color: var(--muted);
            font-size: 14px;
        }

        .alert-sukses,
        .alert-error {
            padding: 10px 14px;
            border-radius: 6px;
            font-size: 14px;
            margin-bottom: 16px;
        }

        .alert-sukses { background: var(--ok-bg); color: var(--ok-ink); border-left: 4px solid var(--ok-ink); }
        .alert-error  { background: var(--err-bg); color: var(--err-ink); border-left: 4px solid var(--err-ink); }

        label {
            display: block;
            margin-top: 16px;
            font-weight: 600;
            font-size: 14px;
        }

        input {
            width: 100%;
            margin-top: 6px;
            padding: 11px 12px;
            font: inherit;
            color: var(--ink);
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 6px;
            transition: border-color .15s, box-shadow .15s;
        }

        input:hover { border-color: #b3c4d8; }

        input:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(29, 95, 168, 0.2);
        }

        button {
            width: 100%;
            margin-top: 24px;
            padding: 12px;
            font: inherit;
            font-weight: 600;
            color: #fff;
            background: var(--accent);
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background .15s;
        }

        button:hover { background: var(--accent-dark); }

        button:focus-visible {
            outline: 3px solid rgba(29, 95, 168, 0.35);
            outline-offset: 2px;
        }

        .link {
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid var(--line);
            text-align: center;
            font-size: 14px;
            color: var(--muted);
        }

        .link a {
            color: var(--accent);
            font-weight: 600;
            text-decoration: none;
        }

        .link a:hover { text-decoration: underline; }

        @media (max-width: 420px) {
            .card { padding: 26px 20px 22px; }
            h2 { font-size: 23px; }
        }
    </style>
</head>
<body>
<div class="card">
    <h2>Login E-Perpustakaan</h2>
    <p class="subtitle">Masuk dengan email dan password akunmu.</p>

    @if (session('sukses'))
        <div class="alert-sukses">{{ session('sukses') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ url('/perpus/login') }}">
        @csrf
        <label for="email">Alamat Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" autocomplete="current-password" required>

        <button type="submit">Masuk (Login)</button>
    </form>

    <div class="link">Belum punya akun? <a href="{{ url('/perpus/register') }}">Daftar Akun Baru</a></div>
</div>
</body>
</html>