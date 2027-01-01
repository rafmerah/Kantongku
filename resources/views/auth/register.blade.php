<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — KantongKu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            color-scheme: light dark;
            --bg: #F7F5F0;
            --surface: #FFFFFF;
            --border: #E4E0D6;
            --border-strong: #CFCABC;
            --ink: #1C1B18;
            --ink-muted: #6B675C;
            --accent: #0E5A47;
            --accent-hover: #0A4637;
            --accent-ink: #FFFFFF;
            --danger: #B3261E;
            --danger-soft: #FBE9E7;
            --font: "Geist", system-ui, -apple-system, sans-serif;
        }
        @media (prefers-color-scheme: dark) {
            :root {
                --bg: #141311;
                --surface: #1B1A17;
                --border: #2E2C27;
                --border-strong: #423F38;
                --ink: #EDEAE2;
                --ink-muted: #A8A396;
                --accent: #5DBB98;
                --accent-hover: #74CBAA;
                --accent-ink: #0A1F17;
                --danger: #F28B82;
                --danger-soft: #3A1F1D;
            }
        }
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px 16px;
            background: var(--bg);
            color: var(--ink);
            font: 400 14px/1.5 var(--font);
        }
        .card {
            width: 100%;
            max-width: 400px;
            padding: 32px 24px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 10px;
        }
        .brand { font-size: 16px; font-weight: 600; letter-spacing: -0.01em; }
        h1 { margin: 16px 0 4px; font-size: 20px; font-weight: 600; }
        .sub { margin: 0 0 24px; font-size: 13px; color: var(--ink-muted); }
        .field { margin-bottom: 16px; }
        label { display: block; margin-bottom: 6px; font-size: 12px; font-weight: 500; color: var(--ink-muted); }
        input {
            width: 100%;
            height: 40px;
            padding: 0 12px;
            border: 1px solid var(--border-strong);
            border-radius: 6px;
            background: var(--surface);
            color: var(--ink);
            font: inherit;
        }
        input:focus-visible { outline: 2px solid var(--accent); outline-offset: 2px; }
        .btn {
            width: 100%;
            height: 40px;
            border: 0;
            border-radius: 6px;
            background: var(--accent);
            color: var(--accent-ink);
            font: 500 14px/1 var(--font);
            cursor: pointer;
        }
        .btn:hover { background: var(--accent-hover); }
        .err {
            margin-bottom: 16px;
            padding: 10px 12px;
            border-radius: 6px;
            background: var(--danger-soft);
            color: var(--danger);
            font-size: 13px;
        }
        .foot { margin-top: 20px; text-align: center; font-size: 13px; color: var(--ink-muted); }
        .foot a { color: var(--accent); font-weight: 500; text-decoration: underline; text-underline-offset: 2px; }
    </style>
</head>
<body>
    <main class="card">
        <div class="brand">KantongKu</div>
        <h1>Buat akun baru</h1>
        <p class="sub">Otomatis disiapkan dompet Tunai dan Rekening Bank.</p>

        @if ($errors->any())
            <div class="err" role="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="field">
                <label for="name">Nama</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="username">
            </div>
            <div class="field">
                <label for="password">Kata sandi</label>
                <input type="password" id="password" name="password" required autocomplete="new-password">
            </div>
            <div class="field">
                <label for="password_confirmation">Ulangi kata sandi</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
            </div>
            <button type="submit" class="btn">Buat akun</button>
        </form>

        <p class="foot">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
    </main>
</body>
</html>