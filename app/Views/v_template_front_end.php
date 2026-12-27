<?php
  $assetBase = (isset($_SERVER['HTTP_HOST']) && str_contains(strtolower((string) $_SERVER['HTTP_HOST']), 'gis_bengkel.test'))
      ? '/'
      : rtrim(base_url(), '/') . '/';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Sistem Informasi Geografis pemetaan lokasi bengkel motor dan mobil di Kecamatan Bumiayu dan wilayah Brebes Selatan.">
  <meta name="theme-color" content="#F4F3EE">
  <title><?= esc($web['nama_web'] ?? 'GIS BENGKEL BUMIAYU') ?> — <?= esc($judul ?? 'Peta & Direktori') ?></title>

  <link rel="icon" type="image/png" href="<?= $assetBase ?>AdminLTE/dist/img/favicon.png">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="<?= $assetBase ?>AdminLTE/plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

  <style>
    :root {
      --paper: #F4F3EE;
      --surface: #FFFFFF;
      --surface-subtle: #F9F8F5;
      --surface-hover: #F1EFE9;
      --border: #DFDDD4;
      --border-strong: #C8C5B8;

      --ink: #17191C;
      --ink-secondary: #4E5561;
      --ink-muted: #767D89;

      --navy: #173753;
      --navy-hover: #10283D;
      --navy-tint: #EBF1F6;

      --cat-motor: #C92A2A;
      --cat-motor-bg: #FDF2F2;
      --cat-motor-border: #F5C6C6;

      --cat-mobil: #185ADB;
      --cat-mobil-bg: #EFF5FF;
      --cat-mobil-border: #C3D9FF;

      --status-open: #166534;
      --status-open-bg: #ECFDF3;
      --status-closed: #7C2D12;
      --status-closed-bg: #FFF7ED;

      --font-sans: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
      --font-mono: 'JetBrains Mono', ui-monospace, SFMono-Regular, Consolas, monospace;

      --header-h: 58px;
    }

    *, *::before, *::after {
      box-sizing: border-box;
    }

    html, body {
      margin: 0;
      padding: 0;
      height: 100%;
      background: var(--paper);
      color: var(--ink);
      font-family: var(--font-sans);
      font-size: 15px;
      line-height: 1.5;
      -webkit-font-smoothing: antialiased;
      text-rendering: optimizeLegibility;
    }

    a {
      color: inherit;
      text-decoration: none;
    }

    button, input, select {
      font: inherit;
      color: inherit;
    }

    :focus-visible {
      outline: 2px solid var(--navy);
      outline-offset: 2px;
    }

    /* Top Masthead */
    .gis-topbar {
      height: var(--header-h);
      background: var(--surface);
      border-bottom: 1px solid var(--border);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 20px;
      gap: 16px;
      position: sticky;
      top: 0;
      z-index: 1100;
    }

    .gis-brand {
      display: flex;
      align-items: center;
      gap: 11px;
      min-width: 0;
    }

    .gis-brand-mark {
      width: 34px;
      height: 34px;
      border-radius: 7px;
      background: var(--navy);
      color: #FFFFFF;
      display: grid;
      place-items: center;
      flex-shrink: 0;
    }

    .gis-brand-mark svg {
      width: 19px;
      height: 19px;
    }

    .gis-brand-copy {
      display: flex;
      flex-direction: column;
      min-width: 0;
    }

    .gis-brand-title {
      font-size: 0.95rem;
      font-weight: 700;
      letter-spacing: -0.015em;
      color: var(--ink);
      line-height: 1.2;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .gis-brand-sub {
      font-size: 0.73rem;
      color: var(--ink-muted);
      line-height: 1.2;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .gis-nav-group {
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .gis-status-pill {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 5px 11px;
      border: 1px solid var(--border);
      border-radius: 6px;
      background: var(--surface-subtle);
      font-family: var(--font-mono);
      font-size: 0.73rem;
      color: var(--ink-secondary);
      font-variant-numeric: tabular-nums;
      margin-right: 8px;
    }

    .gis-status-dot {
      width: 7px;
      height: 7px;
      border-radius: 50%;
      background: #16A34A;
      flex-shrink: 0;
    }

    .gis-nav-link {
      padding: 7px 11px;
      border-radius: 6px;
      font-size: 0.84rem;
      font-weight: 600;
      color: var(--ink-secondary);
      transition: background-color 0.15s ease, color 0.15s ease;
    }

    .gis-nav-link:hover {
      background: var(--surface-hover);
      color: var(--ink);
    }

    .gis-nav-link.is-active {
      background: var(--navy-tint);
      color: var(--navy);
    }

    .gis-auth-btn {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      padding: 7px 13px;
      border-radius: 6px;
      background: var(--navy);
      color: #FFFFFF;
      font-size: 0.83rem;
      font-weight: 600;
      border: 1px solid var(--navy);
      margin-left: 4px;
      transition: background-color 0.15s ease;
      white-space: nowrap;
    }

    .gis-auth-btn:hover {
      background: var(--navy-hover);
      color: #FFFFFF;
    }

    @media (max-width: 900px) {
      .gis-status-pill {
        display: none;
      }
    }

    @media (max-width: 640px) {
      .gis-topbar {
        padding: 0 12px;
      }
      .gis-brand-sub {
        display: none;
      }
      .gis-nav-link.hide-xs {
        display: none;
      }
      .gis-auth-btn span {
        display: inline;
      }
    }
  </style>
</head>
<body>
  <header class="gis-topbar">
    <a href="<?= base_url() ?>" class="gis-brand" aria-label="Beranda GIS BENGKEL BUMIAYU">
      <span class="gis-brand-mark" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <polygon points="3 6 9 3 15 6 21 3 21 18 15 21 9 18 3 21"></polygon>
          <line x1="9" y1="3" x2="9" y2="18"></line>
          <line x1="15" y1="6" x2="15" y2="21"></line>
        </svg>
      </span>
      <span class="gis-brand-copy">
        <span class="gis-brand-title">GIS BENGKEL BUMIAYU</span>
        <span class="gis-brand-sub">Pemetaan Layanan Servis Kendaraan · Kabupaten Brebes</span>
      </span>
    </a>

    <nav class="gis-nav-group" aria-label="Navigasi utama">
      <div class="gis-status-pill" title="Ringkasan data spasial aktif">
        <span class="gis-status-dot" aria-hidden="true"></span>
        <span><?= (int) ($stats['total_bengkel'] ?? count($Bengkel ?? [])) ?> titik · <?= (int) ($stats['total_wilayah'] ?? count($Wilayah ?? [])) ?> kecamatan</span>
      </div>

      <a href="<?= base_url() ?>" class="gis-nav-link is-active">Peta &amp; Direktori</a>
      <a href="<?= base_url('tentang') ?>" class="gis-nav-link hide-xs">Tentang</a>
      <a href="<?= base_url('kontak') ?>" class="gis-nav-link hide-xs">Kontak</a>

      <?php if (session()->get('login') == 1): ?>
        <a href="<?= base_url('Admin') ?>" class="gis-auth-btn">
          <i class="fas fa-sliders-h" aria-hidden="true"></i>
          <span>Panel Admin</span>
        </a>
      <?php else: ?>
        <a href="<?= base_url('auth/login') ?>" class="gis-auth-btn">
          <i class="fas fa-sign-in-alt" aria-hidden="true"></i>
          <span>Masuk</span>
        </a>
      <?php endif; ?>
    </nav>
  </header>

  <?php if (! empty($page)): ?>
    <?= view($page) ?>
  <?php endif; ?>
</body>
</html>
