<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Perpustakaan Digital</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --teal-dark:  #1B2D2A;
      --teal-mid:   #2E4F48;
      --teal-soft:  #A8DFD2;
      --teal-pale:  #D4EDE7;
      --cream:      #F4F1EB;
      --cream-dark: #DDD8CC;
      --muted:      #7A8C7F;
      --amber:      #FBDCAA;
      --amber-dark: #8B5000;
    }

    body {
      font-family: 'DM Sans', sans-serif;
      background: var(--cream);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      overflow: hidden;
    }

    /* ── Decorative Background ── */
    .bg-circle-1 {
      position: fixed; top: -120px; right: -80px;
      width: 420px; height: 420px; border-radius: 50%;
      background: radial-gradient(circle, rgba(46,79,72,.13), transparent 70%);
      pointer-events: none;
    }
    .bg-circle-2 {
      position: fixed; bottom: -100px; left: -60px;
      width: 320px; height: 320px; border-radius: 50%;
      background: radial-gradient(circle, rgba(168,223,210,.18), transparent 70%);
      pointer-events: none;
    }
    .bg-dots {
      position: fixed; inset: 0; pointer-events: none;
      background-image: radial-gradient(var(--cream-dark) 1px, transparent 1px);
      background-size: 28px 28px;
      opacity: .55;
    }

    /* ── Card ── */
    .card {
      position: relative; z-index: 1;
      background: #fff;
      border: 1.5px solid var(--cream-dark);
      border-radius: 24px;
      width: 100%; max-width: 420px;
      padding: 0;
      overflow: hidden;
      box-shadow: 0 8px 40px rgba(27,45,42,.10);
    }

    /* ── Card Top Banner ── */
    .card-banner {
      background: var(--teal-mid);
      padding: 36px 36px 28px;
      position: relative;
      overflow: hidden;
    }
    .card-banner::before {
      content: '';
      position: absolute; right: -40px; top: -40px;
      width: 180px; height: 180px; border-radius: 50%;
      background: rgba(168,223,210,.15);
    }
    .card-banner::after {
      content: '';
      position: absolute; left: -20px; bottom: -60px;
      width: 140px; height: 140px; border-radius: 50%;
      background: rgba(168,223,210,.08);
    }

    .banner-eyebrow {
      font-size: 10px; letter-spacing: 2px; text-transform: uppercase;
      color: var(--teal-soft); margin-bottom: 10px; font-weight: 500;
      position: relative; z-index: 1;
    }
    .banner-title {
      font-family: 'DM Serif Display', serif;
      font-size: 32px; color: #fff;
      line-height: 1.15; margin-bottom: 6px;
      position: relative; z-index: 1;
    }
    .banner-title em { color: var(--teal-soft); font-style: italic; }
    .banner-sub {
      font-size: 12px; color: rgba(168,223,210,.75);
      position: relative; z-index: 1;
    }

    /* ── Book Spines Deco ── */
    .spines {
      display: flex; gap: 5px; align-items: flex-end;
      position: relative; z-index: 1;
      margin-top: 20px;
    }
    .spine {
      border-radius: 4px 4px 0 0;
      width: 18px;
      animation: spineRise .6s ease both;
    }
    .spine:nth-child(1) { height: 44px; background: #5DCAA5; animation-delay: .0s; }
    .spine:nth-child(2) { height: 60px; background: var(--amber);      animation-delay: .07s; }
    .spine:nth-child(3) { height: 38px; background: #D9E8F5;            animation-delay: .14s; }
    .spine:nth-child(4) { height: 52px; background: #C5E8E0;            animation-delay: .21s; }
    .spine:nth-child(5) { height: 32px; background: #FBDCAA;            animation-delay: .28s; }
    .spine:nth-child(6) { height: 56px; background: #A8DFD2;            animation-delay: .35s; }
    .spine:nth-child(7) { height: 42px; background: #D9E8F5;            animation-delay: .42s; }
    .spine:nth-child(8) { height: 64px; background: #5DCAA5;            animation-delay: .49s; }

    @keyframes spineRise {
      from { transform: translateY(20px); opacity: 0; }
      to   { transform: translateY(0);    opacity: 1; }
    }

    /* ── Card Body ── */
    .card-body { padding: 28px 32px 32px; }

    .welcome-msg {
      font-size: 13px; color: var(--muted); margin-bottom: 24px; line-height: 1.6;
    }

    /* ── Feature Pills ── */
    .features {
      display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 28px;
    }
    .feat-pill {
      display: inline-flex; align-items: center; gap: 6px;
      background: var(--cream); border: 1.5px solid var(--cream-dark);
      border-radius: 20px; padding: 5px 12px;
      font-size: 11px; font-weight: 500; color: var(--teal-dark);
    }
    .feat-dot { width: 6px; height: 6px; border-radius: 50%; background: #5DCAA5; }

    /* ── CTA Button ── */
    .btn-cta {
      display: flex; align-items: center; justify-content: center; gap: 10px;
      background: var(--teal-mid); color: var(--teal-pale);
      border: none; border-radius: 12px;
      padding: 14px 28px; width: 100%;
      font-size: 14px; font-weight: 700;
      text-decoration: none; cursor: pointer;
      transition: background .15s, transform .1s;
      font-family: 'DM Sans', sans-serif;
    }
    .btn-cta:hover { background: var(--teal-dark); transform: translateY(-1px); color: var(--teal-pale); }
    .btn-cta .arrow {
      width: 26px; height: 26px; border-radius: 50%;
      background: rgba(255,255,255,.15);
      display: inline-flex; align-items: center; justify-content: center;
      font-size: 13px;
    }

    /* ── Footer note ── */
    .card-footer-note {
      text-align: center; margin-top: 16px;
      font-size: 11px; color: var(--muted);
    }

    @media (max-width: 480px) {
      .card { margin: 16px; border-radius: 18px; }
      .card-banner { padding: 28px 24px 20px; }
      .banner-title { font-size: 26px; }
      .card-body { padding: 22px 22px 26px; }
    }
  </style>
</head>
<body>

  <div class="bg-dots"></div>
  <div class="bg-circle-1"></div>
  <div class="bg-circle-2"></div>

  <div class="card">

    {{-- Banner --}}
    <div class="card-banner">
      <div class="banner-eyebrow">Selamat Datang</div>
      <h1 class="banner-title">Perpustakaan<br><em>Digital</em></h1>
      <p class="banner-sub">Sistem Manajemen Peminjaman Buku</p>
      <div class="spines">
        <div class="spine"></div>
        <div class="spine"></div>
        <div class="spine"></div>
        <div class="spine"></div>
        <div class="spine"></div>
        <div class="spine"></div>
        <div class="spine"></div>
        <div class="spine"></div>
      </div>
    </div>

    {{-- Body --}}
    <div class="card-body">

      <p class="welcome-msg">
        Kelola koleksi buku, data anggota, dan transaksi peminjaman dengan mudah dalam satu sistem.
      </p>

      <div class="features">
        <span class="feat-pill"><span class="feat-dot"></span>Katalog Buku</span>
        <span class="feat-pill"><span class="feat-dot"></span>Data Anggota</span>
        <span class="feat-pill"><span class="feat-dot"></span>Peminjaman</span>
        <span class="feat-pill"><span class="feat-dot"></span>Laporan</span>
      </div>

      @auth
        <a href="/redirect-role" class="btn-cta">
          Masuk ke Dashboard
          <span class="arrow">→</span>
        </a>
      @else
        <a href="{{ route('login') }}" class="btn-cta">
          Login ke Sistem
          <span class="arrow">→</span>
        </a>
      @endauth

      <p class="card-footer-note">Akses sesuai peran — Admin & Anggota</p>

    </div>
  </div>

</body>
</html>