<?php
  $pesan = session()->getFlashdata('pesan');
  $error = session()->getFlashdata('error');
  $errors = session()->getFlashdata('errors');
  $loginError = $pesan ?: $error;
  $validationErrors = is_array($errors) ? implode(' ', $errors) : $errors;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#0a0818">
  <title>Masuk | GIS Bengkel</title>
  <link rel="stylesheet" href="<?= base_url('AdminLTE/plugins/fontawesome-free/css/all.min.css') ?>">
  <style>
    :root {
      color-scheme: dark;
      font-family: "Segoe UI", Arial, sans-serif;
      color: #f4f0ff;
      background: #0b0818;
      font-synthesis: none;
      text-rendering: optimizeLegibility;
      --blue: #b59aff;
      --blue-dark: #d2c2ff;
    }

    *, *::before, *::after { box-sizing: border-box; }
    body {
      display: grid;
      min-width: 320px;
      min-height: 100vh;
      margin: 0;
      padding: 24px;
      background:
        radial-gradient(ellipse at 50% 0%, rgba(92, 49, 159, .28), transparent 55%),
        linear-gradient(145deg, #15102b, #080714 72%);
    }
    button, input { font: inherit; }
    .login-layout {
      display: grid;
      grid-template-columns: 60% 40%;
      width: min(1540px, 100%);
      min-height: min(850px, calc(100vh - 48px));
      margin: auto;
      overflow: hidden;
      border: 1px solid rgba(197, 172, 255, .16);
      border-radius: 12px;
      background: #0b0918;
      box-shadow: 0 28px 90px rgba(0, 0, 0, .48), 0 0 80px rgba(122, 72, 194, .12);
    }

    .gis-panel {
      position: relative;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      min-height: min(850px, calc(100vh - 48px));
      padding: clamp(28px, 4.5vw, 68px);
      overflow: hidden;
      color: #fff;
      background:
        radial-gradient(ellipse at 72% 54%, rgba(80, 44, 138, .43), transparent 45%),
        radial-gradient(ellipse at 4% 100%, rgba(77, 28, 110, .28), transparent 42%),
        linear-gradient(135deg, #0a0918 0%, #120e27 60%, #100b22 100%);
      isolation: isolate;
    }

    .gis-panel::before,
    .gis-panel::after {
      position: absolute;
      z-index: -1;
      content: "";
      border: 1px solid rgba(255, 255, 255, .09);
      border-radius: 50%;
      pointer-events: none;
    }
    .gis-panel::before { width: 620px; height: 620px; right: -230px; top: -250px; border-color: rgba(201, 155, 255, .12); }
    .gis-panel::after { width: 440px; height: 440px; right: -135px; top: -160px; border-color: rgba(201, 155, 255, .1); }
    .gis-grid {
      position: absolute;
      z-index: 0;
      inset: -56px;
      background-image:
        linear-gradient(rgba(190, 158, 255, .045) 1px, transparent 1px),
        linear-gradient(90deg, rgba(190, 158, 255, .045) 1px, transparent 1px);
      background-size: 56px 56px;
      mask-image: radial-gradient(ellipse at 72% 55%, #000 8%, transparent 74%);
      animation: map-pan 28s linear infinite;
      pointer-events: none;
    }
    @keyframes map-pan {
      to { transform: translate3d(-56px, -56px, 0); }
    }
    .gis-panel::before { animation: ring-drift 34s ease-in-out infinite alternate; }
    .gis-panel::after { animation: ring-drift 27s ease-in-out infinite alternate-reverse; }
    @keyframes ring-drift {
      to { transform: translate(-16px, 18px) scale(1.025); }
    }
    .floating-tools {
      position: absolute;
      z-index: 1;
      inset: 0;
      overflow: hidden;
      pointer-events: none;
    }
    .floating-tool {
      position: absolute;
      display: grid;
      width: 54px;
      height: 54px;
      place-items: center;
      border: 1px solid rgba(221, 190, 255, .19);
      border-radius: 16px;
      background: linear-gradient(145deg, rgba(192, 145, 245, .13), rgba(34, 20, 57, .23));
      box-shadow: 0 8px 32px rgba(3, 2, 10, .18), inset 0 1px rgba(255, 255, 255, .1);
      color: #ead8ff;
      filter: drop-shadow(0 0 14px rgba(174, 112, 242, .25));
      opacity: .78;
      animation: tool-drift 7s ease-in-out infinite;
    }
    .floating-tool svg { width: 34px; height: 34px; overflow: visible; }
    .floating-tool--tire { top: 23%; left: 82%; width: 66px; height: 66px; border-radius: 50%; animation-delay: -2.5s; }
    .floating-tool--tire svg { width: 43px; height: 43px; }
    .floating-tool--screwdriver { top: 68%; left: 65%; transform: rotate(-35deg); animation-delay: -4s; }
    .floating-tool--wrench { top: 70%; left: 89%; width: 48px; height: 48px; animation-delay: -1.2s; }
    .floating-tool--wrench svg { width: 30px; height: 30px; }
    @keyframes tool-drift {
      0%, 100% { translate: 0 0; rotate: -7deg; }
      50% { translate: 5px -17px; rotate: 9deg; }
    }
    .gis-content, .panel-footer { position: relative; z-index: 2; }
    .gis-content { max-width: 640px; }
    .institution { display: flex; align-items: center; gap: 13px; }
    .institution-mark {
      display: grid;
      width: 48px;
      height: 48px;
      place-items: center;
      border: 1px solid rgba(205, 182, 255, .2);
      border-radius: 13px;
      background: rgba(177, 137, 255, .1);
      color: #fff;
    }
    .institution-mark svg { width: 27px; height: 27px; }
    .institution-name { font-size: 15px; font-weight: 700; letter-spacing: .02em; }
    .institution-caption { margin-top: 3px; color: rgba(222, 211, 247, .62); font-size: 12px; }

    .map-visual {
      position: absolute;
      top: 50%;
      left: 43%;
      width: min(57%, 580px);
      transform: translateY(-46%);
      opacity: 1;
      z-index: 1;
    }
    .map-visual svg { display: block; width: 100%; height: auto; }
    .liquid-core {
      transform-box: fill-box;
      transform-origin: center;
      animation: liquid-float 7s ease-in-out infinite;
    }
    @keyframes liquid-float {
      0%, 100% { transform: translateY(0) rotate(-2deg) scale(1); }
      50% { transform: translateY(-12px) rotate(2deg) scale(1.025); }
    }
    .liquid-shimmer { animation: shimmer 5s ease-in-out infinite alternate; }
    @keyframes shimmer {
      from { opacity: .2; transform: translateX(-8px); }
      to { opacity: .72; transform: translateX(8px); }
    }
    .map-route {
      animation: route-flow 8s linear infinite;
    }
    @keyframes route-flow {
      to { stroke-dashoffset: -56; }
    }
    .map-point { transform-box: fill-box; transform-origin: center; animation: point-pulse 2.8s ease-in-out infinite; }
    @keyframes point-pulse {
      50% { opacity: .55; transform: scale(1.3); }
    }
    .intro { max-width: 380px; margin-top: clamp(90px, 18vh, 180px); }
    .eyebrow {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 17px;
      color: #c8adff;
      font-size: 12px;
      font-weight: 700;
      letter-spacing: .13em;
      text-transform: uppercase;
    }
    .eyebrow::before { width: 22px; height: 2px; background: #b59aff; content: ""; }
    .intro h1 {
      max-width: 380px;
      margin: 0;
      font-size: clamp(38px, 3.5vw, 50px);
      font-weight: 700;
      letter-spacing: -.045em;
      line-height: 1.08;
    }
    .intro p {
      max-width: 410px;
      margin: 20px 0 0;
      color: rgba(231, 223, 247, .68);
      font-size: 16px;
      line-height: 1.7;
    }
    .feature-list {
      display: flex;
      flex-wrap: wrap;
      gap: 22px 28px;
      margin: 36px 0 0;
      padding: 0;
      list-style: none;
    }
    .feature-list li { display: flex; align-items: center; gap: 10px; color: rgba(235, 227, 250, .88); font-size: 13px; }
    .feature-icon {
      display: grid;
      width: 34px;
      height: 34px;
      place-items: center;
      border: 1px solid rgba(205, 182, 255, .17);
      border-radius: 10px;
      background: rgba(178, 140, 255, .09);
      color: #d1baff;
    }
    .panel-footer { position: relative; z-index: 2; color: rgba(219, 207, 240, .42); font-size: 12px; }

    .form-panel {
      display: grid;
      min-height: min(850px, calc(100vh - 48px));
      place-items: center;
      padding: 44px clamp(24px, 3vw, 48px);
      border-left: 1px solid rgba(197, 172, 255, .1);
      background:
        radial-gradient(ellipse at 100% 0%, rgba(91, 56, 143, .12), transparent 48%),
        linear-gradient(160deg, #0d0b1c, #090815);
    }
    .login-card {
      width: min(100%, 430px);
      padding: clamp(28px, 4vw, 44px);
      border: 1px solid rgba(200, 177, 250, .16);
      border-radius: 10px;
      background: rgba(20, 16, 38, .76);
      box-shadow: 0 20px 58px rgba(0, 0, 0, .3), inset 0 1px rgba(255, 255, 255, .025);
      backdrop-filter: blur(16px);
      animation: slide-in .4s ease both;
    }
    @keyframes slide-in {
      from { opacity: 0; transform: translateX(28px); }
      to { opacity: 1; transform: translateX(0); }
    }
    .card-brand { display: flex; align-items: center; gap: 12px; margin-bottom: 34px; }
    .card-brand-mark {
      display: grid;
      width: 46px;
      height: 46px;
      place-items: center;
      border-radius: 12px;
      border: 1px solid rgba(192, 162, 255, .16);
      background: rgba(159, 118, 230, .13);
      color: #d1baff;
    }
    .card-brand-mark svg { width: 25px; height: 25px; }
    .card-brand-name { color: #f3edff; font-size: 15px; font-weight: 700; }
    .card-brand-sub { margin-top: 3px; color: #a79bbd; font-size: 12px; }
    .login-heading { margin-bottom: 25px; }
    .login-heading h2 { margin: 0; color: #f7f2ff; font-size: 25px; letter-spacing: -.025em; }
    .login-heading p { margin: 8px 0 0; color: #a79bbd; font-size: 14px; line-height: 1.5; }

    .alert { position: relative; margin-bottom: 20px; padding: 12px 14px; border: 1px solid transparent; border-radius: 6px; font-size: 13px; line-height: 1.5; }
    .alert-danger { border-color: rgba(255, 121, 149, .25); background: rgba(117, 36, 65, .22); color: #ffc5d1; }
    .alert i { margin-right: 7px; }

    .form-group { margin-bottom: 18px; }
    .form-group label { display: block; margin-bottom: 8px; color: #e6dff2; font-size: 13px; font-weight: 600; }
    .input-group { display: flex; width: 100%; }
    .input-group-prepend, .input-group-append { display: flex; }
    .input-group-text {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 46px;
      border: 1px solid rgba(196, 177, 223, .2);
      background: rgba(10, 8, 22, .58);
      color: #aa9bbb;
    }
    .input-group-prepend .input-group-text { border-radius: 6px 0 0 6px; }
    .input-group-append .input-group-text { border-radius: 0 6px 6px 0; }
    .form-control {
      display: block;
      width: 100%;
      min-width: 0;
      height: 46px;
      padding: 10px 12px;
      border: 1px solid rgba(196, 177, 223, .2);
      border-radius: 0;
      background: rgba(10, 8, 22, .44);
      color: #f2ecfc;
      outline: none;
      transition: border-color .18s ease, box-shadow .18s ease;
    }
    .form-control::placeholder { color: #81758f; }
    .input-group > .form-control { flex: 1; }
    .input-group > .form-control:only-child { border-radius: 6px; }
    .input-group-prepend + .form-control { border-left: 0; }
    .form-control:focus {
      position: relative;
      z-index: 1;
      border-color: var(--blue);
      box-shadow: 0 0 0 3px rgba(181, 154, 255, .17);
    }
    .password-toggle {
      width: 46px;
      border: 1px solid rgba(196, 177, 223, .2);
      border-left: 0;
      border-radius: 0 6px 6px 0;
      background: rgba(10, 8, 22, .58);
      color: #aa9bbb;
      cursor: pointer;
    }
    .password-toggle:hover { color: var(--blue); }
    .form-options { display: flex; align-items: center; justify-content: space-between; margin-top: 2px; }
    .remember-option { display: inline-flex; align-items: center; gap: 8px; color: #a79bbd; cursor: pointer; font-size: 12px; }
    .remember-option input { width: 15px; height: 15px; margin: 0; accent-color: var(--blue); }
    .password-toggle:focus-visible, .login-button:focus-visible, .forgot-link:focus-visible {
      outline: 3px solid rgba(181, 154, 255, .35);
      outline-offset: 2px;
    }
    .login-button {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 100%;
      min-height: 48px;
      margin-top: 24px;
      border: 0;
      border-radius: 6px;
      background: #eee7ff;
      color: #251442;
      cursor: pointer;
      font-size: 14px;
      font-weight: 600;
      letter-spacing: .3px;
      transition: background .18s ease, box-shadow .18s ease;
    }
    .login-button:hover { background: #d8c8ff; }
    .login-button:disabled { cursor: wait; opacity: .82; }
    .login-button .spinner { display: none; margin-right: 9px; }
    .login-button.is-loading .spinner { display: inline-block; }
    .login-button.is-loading .login-label { display: none; }
    .forgot-row { margin-top: 17px; text-align: center; }
    .forgot-link { color: #c7adff; font-size: 13px; font-weight: 600; text-decoration: none; }
    .forgot-link:hover { color: #e0d1ff; text-decoration: underline; }
    .secure-note { margin: 27px 0 0; color: #766b86; font-size: 11px; text-align: center; }
    .secure-note i { margin-right: 5px; color: #a092b5; }

    /* Tombol kembali ke tampilan publik */
    .public-button {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 9px;
      min-height: 48px;
      margin-top: 20px;
      border: 1px solid rgba(196, 177, 223, .28);
      border-radius: 6px;
      color: #eee7ff;
      font-size: 14px;
      font-weight: 600;
      text-decoration: none;
      transition: background .18s ease, border-color .18s ease;
    }
    .public-button:hover {
      border-color: var(--blue);
      background: rgba(181, 154, 255, .12);
    }
    .public-button:focus-visible {
      outline: 3px solid rgba(181, 154, 255, .35);
      outline-offset: 2px;
    }

    @media (max-width: 900px) {
      .login-layout { grid-template-columns: 55% 45%; }
      .map-visual { left: 40%; width: 64%; opacity: .8; }
      .gis-panel { padding: 36px; }
      .feature-list { gap: 14px; }
    }
    @media (max-width: 700px) {
      body { display: block; padding: 0; }
      .login-layout { grid-template-columns: 1fr; width: 100%; min-height: 100vh; border: 0; border-radius: 0; }
      .gis-panel { min-height: auto; padding: 28px 24px 32px; }
      .map-visual { top: 12px; left: 43%; width: 57%; transform: none; opacity: .35; }
      .floating-tool { scale: .76; opacity: .48; }
      .floating-tool--tire { top: 15%; left: 78%; }
      .floating-tool--screwdriver { top: 56%; left: 69%; }
      .floating-tool--wrench { top: 69%; left: 87%; }
      .intro { position: relative; z-index: 2; max-width: 380px; margin-top: 66px; }
      .intro h1 { max-width: 370px; font-size: clamp(34px, 9vw, 46px); }
      .intro p { max-width: 360px; font-size: 14px; }
      .feature-list { gap: 12px 16px; margin-top: 24px; }
      .feature-list li { font-size: 12px; }
      .panel-footer { margin-top: 28px; }
      .form-panel { min-height: auto; padding: 32px 20px; border-top: 1px solid rgba(197, 172, 255, .1); border-left: 0; }
      .login-card { max-width: 480px; padding: 30px 24px; }
    }
    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after { scroll-behavior: auto !important; animation-duration: .01ms !important; animation-iteration-count: 1 !important; transition-duration: .01ms !important; }
    }
  </style>
</head>
<body>
  <main class="login-layout">
    <section class="gis-panel" aria-labelledby="gis-title">
      <div class="gis-grid" aria-hidden="true"></div>
      <div class="floating-tools" aria-hidden="true">
        <span class="floating-tool floating-tool--tire">
          <svg viewBox="0 0 64 64" fill="none">
            <circle cx="32" cy="32" r="23" stroke="currentColor" stroke-width="7"/>
            <circle cx="32" cy="32" r="12" stroke="currentColor" stroke-width="2.5" stroke-dasharray="3 3"/>
            <circle cx="32" cy="32" r="5" fill="currentColor" fill-opacity=".72"/>
            <path d="M20 12l4 7m16-7-4 7M52 20l-7 4m7 20-7-4M44 52l-4-7m-16 7 4-7M12 44l7-4m-7-16 7 4" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
          </svg>
        </span>
        <span class="floating-tool floating-tool--screwdriver">
          <svg viewBox="0 0 64 64" fill="none">
            <path d="m38 25 8-8 4 4-8 8" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"/>
            <path d="m35 28 5 5-20 20a5 5 0 0 1-7-7l20-20 2 2Z" fill="currentColor" fill-opacity=".19" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"/>
            <path d="m40 20 5 5M19 47l-3-3" stroke="#fff" stroke-opacity=".65" stroke-width="2" stroke-linecap="round"/>
            <path d="m47 15 4-4m2 9 5-1" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
          </svg>
        </span>
        <span class="floating-tool floating-tool--wrench">
          <svg viewBox="0 0 64 64" fill="none">
            <path d="M39 10a17 17 0 0 0-19 22L9 43a7 7 0 0 0 10 10l11-11a17 17 0 0 0 22-19l-10 10-9-2-2-9 10-10-2-2Z" fill="currentColor" fill-opacity=".18" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
            <circle cx="16" cy="47" r="2.5" fill="currentColor"/>
          </svg>
        </span>
      </div>
      <div class="gis-content">
        <div class="institution">
          <span class="institution-mark" aria-hidden="true">
            <svg viewBox="0 0 32 32" fill="none">
              <path d="M4 8.5 12 5l8 3.5L28 5v18.5L20 27l-8-3.5L4 27V8.5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
              <path d="M12 5v18.5M20 8.5V27M7.5 13l2.5-1 2 1 2.5-1.3M20 14l2.5-1 2 .8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
              <circle cx="19.5" cy="15" r="2.2" fill="#69c7f1"/>
            </svg>
          </span>
          <div>
            <div class="institution-name">GIS Bengkel</div>
            <div class="institution-caption">Sistem Informasi Geografis Bumiayu</div>
          </div>
        </div>

        <div class="intro">
          <div class="eyebrow">Geographic information system</div>
          <h1 id="gis-title">Sistem Informasi Geografis</h1>
          <p>Platform pemetaan bengkel yang membantu Anda memahami sebaran lokasi dan mengambil keputusan dengan lebih baik.</p>
          <ul class="feature-list" aria-label="Fitur utama">
            <li><span class="feature-icon"><i class="fas fa-map-marked-alt" aria-hidden="true"></i></span>Peta Interaktif</li>
            <li><span class="feature-icon"><i class="fas fa-layer-group" aria-hidden="true"></i></span>Analisis Spasial</li>
            <li><span class="feature-icon"><i class="fas fa-satellite-dish" aria-hidden="true"></i></span>Data Real-time</li>
          </ul>
        </div>
      </div>

      <div class="map-visual" aria-hidden="true">
        <svg viewBox="0 0 560 520" fill="none" xmlns="http://www.w3.org/2000/svg">
          <defs>
            <linearGradient id="liquidFill" x1="160" y1="70" x2="415" y2="430" gradientUnits="userSpaceOnUse">
              <stop stop-color="#F5D2FF" stop-opacity=".9"/>
              <stop offset=".22" stop-color="#B778EE"/>
              <stop offset=".48" stop-color="#543678"/>
              <stop offset=".72" stop-color="#211A3E"/>
              <stop offset="1" stop-color="#A34CBA"/>
            </linearGradient>
            <radialGradient id="liquidGlow" cx="0" cy="0" r="1" gradientTransform="matrix(78 186 -175 73 214 133)" gradientUnits="userSpaceOnUse">
              <stop stop-color="#F8DFFF" stop-opacity=".9"/>
              <stop offset="1" stop-color="#BC66ED" stop-opacity="0"/>
            </radialGradient>
            <linearGradient id="routeGlow" x1="143" y1="365" x2="446" y2="144" gradientUnits="userSpaceOnUse">
              <stop stop-color="#9C87FF"/>
              <stop offset="1" stop-color="#F7B8FF"/>
            </linearGradient>
            <filter id="liquidBlur" x="55" y="28" width="450" height="464" color-interpolation-filters="sRGB" filterUnits="userSpaceOnUse">
              <feGaussianBlur stdDeviation="22"/>
            </filter>
            <clipPath id="liquidClip">
              <path d="M288 66c27 5 34 26 54 42 21 17 49 19 61 44 11 23-3 45 4 70 7 26 35 44 28 72-6 25-35 37-47 59-13 24-13 53-35 68-24 16-48-2-72 3-25 5-46 31-72 23-24-7-30-38-48-57-18-18-46-28-54-54-8-25 13-47 13-73 1-27-18-53-7-78 11-24 42-29 63-45 22-17 34-44 61-51 17-4 33 2 51-4Z"/>
            </clipPath>
          </defs>
          <ellipse cx="280" cy="267" rx="165" ry="185" fill="#B34DE9" fill-opacity=".33" filter="url(#liquidBlur)"/>
          <g class="liquid-core">
            <path d="M288 66c27 5 34 26 54 42 21 17 49 19 61 44 11 23-3 45 4 70 7 26 35 44 28 72-6 25-35 37-47 59-13 24-13 53-35 68-24 16-48-2-72 3-25 5-46 31-72 23-24-7-30-38-48-57-18-18-46-28-54-54-8-25 13-47 13-73 1-27-18-53-7-78 11-24 42-29 63-45 22-17 34-44 61-51 17-4 33 2 51-4Z" fill="url(#liquidFill)" stroke="#F3D9FF" stroke-opacity=".86" stroke-width="2"/>
            <g clip-path="url(#liquidClip)">
              <path d="M178 100c43 47 18 87 63 116 29 18 68 7 81 39 15 36-12 80 12 123 11 20 29 33 53 45l-79 36-142-69-49-155 61-135Z" fill="#140F29" fill-opacity=".64"/>
              <path d="M196 72c-29 40-25 73-5 104 16 25 14 52-6 76-20 25-17 53 4 74 20 20 26 44 18 76" stroke="#FFF0FF" stroke-opacity=".77" stroke-width="4" stroke-linecap="round"/>
              <path d="M272 59c-22 35-16 66 12 92 28 26 34 50 13 77-22 28-18 56 6 81 22 23 24 54 6 95" stroke="#EFC4FF" stroke-opacity=".68" stroke-width="3" stroke-linecap="round"/>
              <path d="M350 84c-31 24-39 49-24 76 14 25 13 48-5 68-23 24-24 54-4 80 17 23 20 48 8 77" stroke="#F8D7FF" stroke-opacity=".58" stroke-width="3" stroke-linecap="round"/>
              <path d="M145 208c32 19 55 20 75 3 23-20 45-20 67 1 23 22 46 23 68 2 21-20 44-22 69-8M125 307c29-17 52-16 70 4 21 23 44 26 68 8 26-19 51-17 75 6 17 16 38 19 66 8" stroke="#C8A9F4" stroke-opacity=".45" stroke-width="2"/>
              <ellipse class="liquid-shimmer" cx="224" cy="153" rx="31" ry="78" fill="url(#liquidGlow)" transform="rotate(23 224 153)"/>
              <path d="M317 100c29 3 51 22 56 47 4 21-6 39-25 53 4-27-2-47-19-60-15-12-19-25-12-40Z" fill="#FFC6FF" fill-opacity=".63"/>
            </g>
            <path d="M288 66c27 5 34 26 54 42 21 17 49 19 61 44 11 23-3 45 4 70 7 26 35 44 28 72-6 25-35 37-47 59-13 24-13 53-35 68-24 16-48-2-72 3-25 5-46 31-72 23-24-7-30-38-48-57-18-18-46-28-54-54-8-25 13-47 13-73 1-27-18-53-7-78 11-24 42-29 63-45 22-17 34-44 61-51 17-4 33 2 51-4Z" stroke="#FFF0FF" stroke-opacity=".3" stroke-width="1.5"/>
          </g>
          <ellipse cx="285" cy="260" rx="208" ry="201" stroke="#CAAAFF" stroke-opacity=".17" stroke-dasharray="2 9"/>
          <path class="map-route" d="M108 344c44-97 91-130 161-119 77 12 102-68 179-76" stroke="url(#routeGlow)" stroke-width="2" stroke-dasharray="5 9"/>
          <circle class="map-point" cx="108" cy="344" r="7" fill="#E6C9FF" stroke="#fff" stroke-width="2"/>
          <circle class="map-point" cx="448" cy="149" r="7" fill="#E6C9FF" stroke="#fff" stroke-width="2" style="animation-delay: 1.4s"/>
          <g transform="translate(338 299)">
            <circle r="20" fill="#B76BEB" fill-opacity=".2"/>
            <circle r="10" fill="#E8C5FF"/>
            <circle r="4" fill="#37214F"/>
          </g>
          <g transform="translate(67 364)">
            <rect width="145" height="54" rx="9" fill="#100D20" fill-opacity=".9" stroke="#C9ACF7" stroke-opacity=".25"/>
            <circle cx="24" cy="27" r="12" fill="#BA83F3" fill-opacity=".22"/>
            <path d="M24 19v16m-8-8h16" stroke="#E3C8FF" stroke-width="1.5" stroke-linecap="round"/>
            <path d="M46 22h79M46 31h53" stroke="#E9DDF8" stroke-opacity=".5" stroke-width="3" stroke-linecap="round"/>
          </g>
          <g transform="translate(385 81)">
            <rect width="116" height="48" rx="9" fill="#100D20" fill-opacity=".9" stroke="#C9ACF7" stroke-opacity=".25"/>
            <circle cx="21" cy="24" r="5" fill="#8BE5C1"/>
            <path d="M36 20h62M36 28h41" stroke="#E9DDF8" stroke-opacity=".5" stroke-width="3" stroke-linecap="round"/>
          </g>
        </svg>
      </div>
      <div class="panel-footer">GIS Bengkel Bumiayu &copy; <?= date('Y') ?></div>
    </section>

    <section class="form-panel" aria-labelledby="login-title">
      <div class="login-card">
        <div class="card-brand">
          <span class="card-brand-mark" aria-hidden="true">
            <svg viewBox="0 0 32 32" fill="none">
              <path d="M4 8.5 12 5l8 3.5L28 5v18.5L20 27l-8-3.5L4 27V8.5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
              <path d="M12 5v18.5M20 8.5V27" stroke="currentColor" stroke-width="1.6"/>
              <circle cx="19.5" cy="15" r="2.2" fill="currentColor"/>
            </svg>
          </span>
          <div>
            <div class="card-brand-name">GIS Bengkel</div>
            <div class="card-brand-sub">Sistem Informasi Geografis</div>
          </div>
        </div>

        <div class="login-heading">
          <h2 id="login-title">Masuk ke Dashboard</h2>
          <p>Gunakan akun Anda untuk melanjutkan.</p>
        </div>

        <?php if ($loginError || $validationErrors): ?>
          <div class="alert alert-danger" role="alert">
            <i class="fas fa-exclamation-circle" aria-hidden="true"></i>
            <?= esc($loginError ?: $validationErrors) ?>
          </div>
        <?php endif; ?>

        <form action="<?= base_url('auth/cek_login_user') ?>" method="post" id="loginForm">
          <?= csrf_field() ?>
          <div class="form-group">
            <label for="email">Username / Email</label>
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text"><i class="fas fa-user" aria-hidden="true"></i></span>
              </div>
              <input class="form-control" id="email" type="text" name="email"
                     placeholder="Masukkan email Anda"
                     autocomplete="username" required>
            </div>
          </div>

          <div class="form-group">
            <label for="password">Password</label>
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text"><i class="fas fa-lock" aria-hidden="true"></i></span>
              </div>
              <input class="form-control" id="password" type="password" name="password"
                     placeholder="Masukkan password" autocomplete="current-password" required>
              <div class="input-group-append">
                <button class="password-toggle" type="button" id="togglePassword"
                        aria-label="Tampilkan password" aria-pressed="false">
                  <i class="fas fa-eye" aria-hidden="true"></i>
                </button>
              </div>
            </div>
          </div>

          <div class="form-options">
            <label class="remember-option" for="rememberMe">
              <input type="checkbox" id="rememberMe">
              Ingat email saya
            </label>
          </div>

          <button class="login-button" type="submit" id="loginButton">
            <i class="fas fa-circle-notch fa-spin spinner" aria-hidden="true"></i>
            <span class="login-label">LOGIN</span>
            <span class="loading-label" hidden>Memproses...</span>
          </button>
        </form>

        <div class="forgot-row">
          <a class="forgot-link" href="<?= base_url('auth/forgot') ?>">Lupa Password?</a>
        </div>

        <a class="public-button" href="<?= base_url('/') ?>">
          <i class="fas fa-arrow-left" aria-hidden="true"></i>
          Kembali ke tampilan publik
        </a>

        <p class="secure-note"><i class="fas fa-shield-alt" aria-hidden="true"></i>Koneksi aman dan terlindungi</p>
      </div>
    </section>
  </main>

  <script>
    (function () {
      const form = document.getElementById('loginForm');
      const button = document.getElementById('loginButton');
      const password = document.getElementById('password');
      const toggle = document.getElementById('togglePassword');
      const email = document.getElementById('email');
      const remember = document.getElementById('rememberMe');

      try {
        const rememberedEmail = localStorage.getItem('bengkel_email');
        if (rememberedEmail) {
          email.value = rememberedEmail;
          remember.checked = true;
        }
      } catch (error) {
        console.warn('Preferensi username tidak dapat dimuat.', error);
      }

      toggle.addEventListener('click', function () {
        const showingPassword = password.type === 'password';
        password.type = showingPassword ? 'text' : 'password';
        toggle.setAttribute('aria-label', showingPassword ? 'Sembunyikan password' : 'Tampilkan password');
        toggle.setAttribute('aria-pressed', String(showingPassword));
        toggle.innerHTML = '<i class="fas ' + (showingPassword ? 'fa-eye-slash' : 'fa-eye') + '" aria-hidden="true"></i>';
      });

      form.addEventListener('submit', function () {
        try {
          if (remember.checked) localStorage.setItem('bengkel_email', email.value.trim());
          else localStorage.removeItem('bengkel_email');
        } catch (error) {
          console.warn('Preferensi username tidak dapat disimpan.', error);
        }
        button.disabled = true;
        button.classList.add('is-loading');
        button.setAttribute('aria-busy', 'true');
        button.querySelector('.loading-label').hidden = false;
      });
    }());
  </script>
</body>
</html>