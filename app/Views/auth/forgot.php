<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($judul) ?> | GIS Bengkel</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
            font-family: 'Segoe UI', system-ui, sans-serif;
            color: #f5f3ff;
            background:
                radial-gradient(circle at 50% 0%, rgba(139,92,246,.30), transparent 55%),
                radial-gradient(circle at 10% 90%, rgba(168,85,247,.18), transparent 45%),
                radial-gradient(circle at 90% 80%, rgba(59,130,246,.18), transparent 45%),
                #0f0c1f;
        }
        .card {
            width: 100%;
            max-width: 460px;
            padding: 40px;
            border-radius: 16px;
            background: rgba(21,17,39,.85);
            border: 1px solid rgba(196,181,253,.16);
            box-shadow: 0 30px 70px rgba(0,0,0,.45);
            animation: muncul .5s ease-out;
        }
        .brand { display: flex; align-items: center; gap: 14px; margin-bottom: 36px; }
        .logo, .ikon {
            display: grid;
            place-items: center;
            color: #d8b4fe;
            background: rgba(139,92,246,.14);
            border: 1px solid rgba(196,181,253,.22);
        }
        .logo { width: 52px; height: 52px; border-radius: 14px; }
        .brand strong { display: block; font-size: 16px; }
        .brand span { font-size: 13px; color: #9d96b8; }
        .ikon {
            width: 72px;
            height: 72px;
            margin: 0 auto 24px;
            border-radius: 50%;
            box-shadow: 0 0 40px rgba(168,85,247,.40);
        }
        .isi { text-align: center; }
        h1 { font-size: 28px; margin-bottom: 10px; }
        p { color: #aaa3c4; line-height: 1.7; margin-bottom: 30px; }
        .tombol {
            display: block;
            padding: 16px;
            border-radius: 8px;
            font-weight: 600;
            color: #1e1b35;
            background: #ede5ff;
            text-decoration: none;
            transition: .2s;
        }
        .tombol:hover, .tombol:focus-visible {
            background: #c4b5fd;
            transform: translateY(-2px);
            box-shadow: 0 10px 28px rgba(139,92,246,.45);
        }
        @keyframes muncul {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <main class="card">
        <div class="brand">
            <div class="logo">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round">
                    <path d="M3 6l6-3 6 3 6-3v15l-6 3-6-3-6 3zM9 3v15M15 6v15"/>
                </svg>
            </div>
            <div>
                <strong>GIS Bengkel</strong>
                <span>Sistem Informasi Geografis</span>
            </div>
        </div>

        <div class="isi">
            <div class="ikon">
                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <rect x="4" y="11" width="16" height="10" rx="2"/>
                    <path d="M8 11V7a4 4 0 0 1 8 0v4"/>
                </svg>
            </div>
            <h1>Lupa Password?</h1>
            <p>Silakan hubungi admin untuk mereset password akun Anda.</p>
            <a class="tombol" href="<?= base_url('auth/login') ?>">Kembali ke Login</a>
        </div>
    </main>
</body>
</html>