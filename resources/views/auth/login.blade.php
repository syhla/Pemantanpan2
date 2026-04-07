<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login — Perpustakaan Digital</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --teal-dark:   #1B2D2A;
      --teal-mid:    #2E4F48;
      --teal-soft:   #A8DFD2;
      --teal-pale:   #D4EDE7;
      --cream:       #F4F1EB;
      --cream-dark:  #DDD8CC;
      --cream-border:#C5DDD8;
      --muted:       #7A8C7F;
      --amber:       #FBDCAA;
      --amber-dark:  #8B5000;
      --amber-pale:  #FEF0D9;
      --red-pale:    #FEF0EE;
      --red-border:  #F0997B;
      --red-dark:    #993C1D;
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

    /* ── Background ── */
    .bg-dots {
      position: fixed; inset: 0; pointer-events: none;
      background-image: radial-gradient(var(--cream-dark) 1px, transparent 1px);
      background-size: 28px 28px;
      opacity: .55;
    }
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

    /* ── Card ── */
    .card {
      position: relative; z-index: 1;
      background: #fff;
      border: 1.5px solid var(--cream-dark);
      border-radius: 24px;
      width: 100%; max-width: 420px;
      overflow: hidden;
      box-shadow: 0 8px 40px rgba(27,45,42,.10);
    }

    /* ── Card Banner ── */
    .card-banner {
      background: var(--teal-mid);
      padding: 28px 32px 22px;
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
    .banner-top {
      display: flex; align-items: center; justify-content: space-between;
      position: relative; z-index: 1;
    }
    .banner-brand {
      display: flex; align-items: center; gap: 10px;
    }
    .brand-icon {
      width: 36px; height: 36px; border-radius: 10px;
      background: rgba(168,223,210,.2);
      display: flex; align-items: center; justify-content: center;
      font-size: 18px;
    }
    .brand-name {
      font-family: 'DM Serif Display', serif;
      font-size: 15px; color: #fff; line-height: 1.1;
    }
    .brand-sub { font-size: 10px; color: var(--teal-soft); }
    .banner-badge {
      background: rgba(168,223,210,.2); color: var(--teal-soft);
      font-size: 10px; padding: 4px 11px; border-radius: 20px; font-weight: 500;
      border: 1px solid rgba(168,223,210,.3);
    }

    .banner-title-wrap { position: relative; z-index: 1; margin-top: 20px; }
    .banner-eyebrow { font-size: 10px; letter-spacing: 2px; text-transform: uppercase; color: var(--teal-soft); margin-bottom: 4px; font-weight: 500; }
    .banner-title { font-family: 'DM Serif Display', serif; font-size: 26px; color: #fff; line-height: 1.2; }
    .banner-title em { color: var(--teal-soft); font-style: italic; }

    /* Book spines */
    .spines {
      display: flex; gap: 4px; align-items: flex-end;
      position: relative; z-index: 1;
      margin-top: 16px;
    }
    .spine { border-radius: 3px 3px 0 0; width: 14px; animation: spineRise .5s ease both; }
    .spine:nth-child(1) { height: 30px; background: #5DCAA5;         animation-delay: .00s; }
    .spine:nth-child(2) { height: 42px; background: var(--amber);    animation-delay: .06s; }
    .spine:nth-child(3) { height: 26px; background: #D9E8F5;         animation-delay: .12s; }
    .spine:nth-child(4) { height: 36px; background: #C5E8E0;         animation-delay: .18s; }
    .spine:nth-child(5) { height: 22px; background: var(--amber);    animation-delay: .24s; }
    .spine:nth-child(6) { height: 38px; background: var(--teal-soft);animation-delay: .30s; }

    @keyframes spineRise {
      from { transform: translateY(14px); opacity: 0; }
      to   { transform: translateY(0);    opacity: 1; }
    }

    /* ── Card Body ── */
    .card-body { padding: 28px 32px 32px; }

    /* ── Session Status ── */
    .session-status {
      background: var(--teal-pale); color: var(--teal-dark);
      border: 1.5px solid var(--teal-soft); border-radius: 10px;
      padding: 10px 14px; font-size: 12px; margin-bottom: 18px;
    }

    /* ── Error Box ── */
    .err-box {
      background: var(--red-pale); border: 1.5px solid var(--red-border);
      border-radius: 10px; padding: 11px 14px; margin-bottom: 18px;
      display: flex; gap: 10px; align-items: flex-start;
    }
    .err-icon {
      width: 20px; height: 20px; border-radius: 50%;
      background: #D85A30; color: #fff;
      display: flex; align-items: center; justify-content: center;
      font-size: 11px; font-weight: 700; flex-shrink: 0; margin-top: 1px;
    }
    .err-list { font-size: 12px; color: var(--red-dark); }
    .err-list ul { margin: 0 0 0 12px; padding: 0; }
    .err-list li { margin-bottom: 2px; }

    /* ── Form ── */
    .form-group { display: flex; flex-direction: column; gap: 5px; margin-bottom: 16px; }
    label { font-size: 12px; font-weight: 600; color: var(--teal-dark); }
    .form-input {
      border: 1.5px solid var(--cream-border); border-radius: 9px;
      padding: 10px 13px; font-size: 13px; color: var(--teal-dark);
      background: #fff; outline: none; width: 100%;
      transition: border-color .15s, box-shadow .15s;
      font-family: 'DM Sans', sans-serif;
    }
    .form-input:focus { border-color: var(--teal-mid); box-shadow: 0 0 0 3px rgba(46,79,72,.1); }
    .form-input::placeholder { color: #A8B8B4; }
    .form-input.is-error { border-color: #D85A30; background: #FEF8F6; }
    .field-error { font-size: 11px; color: var(--red-dark); margin-top: 2px; }

    /* ── Remember + Forgot ── */
    .form-footer {
      display: flex; align-items: center; justify-content: space-between;
      margin-bottom: 20px; margin-top: 4px;
    }
    .remember-label {
      display: flex; align-items: center; gap: 7px;
      font-size: 12px; color: var(--muted); cursor: pointer;
    }
    .remember-label input[type="checkbox"] {
      width: 15px; height: 15px;
      accent-color: var(--teal-mid);
      border-radius: 4px; cursor: pointer;
    }
    .forgot-link {
      font-size: 12px; color: var(--muted); text-decoration: none;
      transition: color .15s;
    }
    .forgot-link:hover { color: var(--teal-mid); }

    /* ── CTA Button ── */
    .btn-cta {
      display: flex; align-items: center; justify-content: center; gap: 10px;
      background: var(--teal-mid); color: var(--teal-pale);
      border: none; border-radius: 12px;
      padding: 13px 28px; width: 100%;
      font-size: 14px; font-weight: 700;
      text-decoration: none; cursor: pointer;
      transition: background .15s, transform .1s;
      font-family: 'DM Sans', sans-serif;
    }
    .btn-cta:hover { background: var(--teal-dark); transform: translateY(-1px); }
    .btn-cta .arrow {
      width: 24px; height: 24px; border-radius: 50%;
      background: rgba(255,255,255,.15);
      display: inline-flex; align-items: center; justify-content: center;
      font-size: 12px;
    }

    /* ── Back link ── */
    .back-wrap { text-align: center; margin-top: 18px; }
    .back-link {
      font-size: 12px; color: var(--muted); text-decoration: none;
      display: inline-flex; align-items: center; gap: 5px;
      transition: color .15s;
    }
    .back-link:hover { color: var(--teal-mid); }

    @media (max-width: 480px) {
      .card { margin: 16px; border-radius: 18px; }
      .card-banner { padding: 22px 22px 18px; }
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
      <div class="banner-top">
        <div class="banner-brand">
          <div class="brand-icon">📚</div>
          <div>
            <div class="brand-name">Perpustakaan</div>
            <div class="brand-sub">Digital Library System</div>
          </div>
        </div>
        <span class="banner-badge">v1.0</span>
      </div>
      <div class="banner-title-wrap">
        <div class="banner-eyebrow">Portal Akses</div>
        <div class="banner-title">Masuk ke<br><em>Sistem</em></div>
      </div>
      <div class="spines">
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

      {{-- Session Status --}}
      @if(session('status'))
        <div class="session-status">{{ session('status') }}</div>
      @endif

      {{-- Errors --}}
      @if($errors->any())
        <div class="err-box">
          <div class="err-icon">!</div>
          <div class="err-list">
            <ul>
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        </div>
      @endif

      <form method="POST" action="{{ route('login') }}">
        @csrf

        {{-- Email --}}
        <div class="form-group">
          <label for="email">Email</label>
          <input id="email" class="form-input {{ $errors->has('email') ? 'is-error' : '' }}"
                 type="email" name="email"
                 value="{{ old('email') }}"
                 placeholder="contoh: andi@sekolah.sch.id"
                 required autofocus autocomplete="username">
          @error('email')
            <span class="field-error">{{ $message }}</span>
          @enderror
        </div>

        {{-- Password --}}
        <div class="form-group">
          <label for="password">Password</label>
          <input id="password" class="form-input {{ $errors->has('password') ? 'is-error' : '' }}"
                 type="password" name="password"
                 placeholder="Masukkan password kamu"
                 required autocomplete="current-password">
          @error('password')
            <span class="field-error">{{ $message }}</span>
          @enderror
        </div>

        {{-- Submit --}}
        <button type="submit" class="btn-cta">
          Masuk ke Sistem
          <span class="arrow">→</span>
        </button>

      </form>

      {{-- Back --}}
      <div class="back-wrap">
        <a href="{{ url('/') }}" class="back-link">← Kembali ke Beranda</a>
      </div>

    </div>
  </div>

</body>
</html>