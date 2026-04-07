<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpus App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #F4F1EB;
            min-height: 100vh;
        }

        .perpus-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 220px;
            min-height: 100vh;
            background: #1B2D2A;
            display: flex;
            flex-direction: column;
            padding: 24px 16px;
            flex-shrink: 0;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 100;
        }

        .sidebar-brand {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            color: #D4C9A8;
            text-align: center;
            margin-bottom: 6px;
            letter-spacing: 0.5px;
        }

        .sidebar-sub {
            font-size: 10px;
            color: #6B8C84;
            text-align: center;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 28px;
            padding-bottom: 20px;
            border-bottom: 0.5px solid #2E4740;
        }

        .nav-label {
            font-size: 10px;
            color: #4A6B63;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 8px;
            padding: 0 8px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 10px;
            border-radius: 8px;
            color: #A8C5BD;
            font-size: 13px;
            font-weight: 400;
            margin-bottom: 2px;
            text-decoration: none;
            transition: background 0.15s, color 0.15s;
        }

        .nav-item:hover {
            background: #2A3E3A;
            color: #D4C9A8;
        }

        .nav-item.active {
            background: #2E4F48;
            color: #D4C9A8;
            font-weight: 500;
        }

        .nav-item svg {
            width: 16px;
            height: 16px;
            opacity: 0.7;
            flex-shrink: 0;
        }

        .nav-item.active svg { opacity: 1; }

        .sidebar-divider {
            border: none;
            border-top: 0.5px solid #2E4740;
            margin: 16px 0;
        }

        .sidebar-footer { margin-top: auto; }

        .logout-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 10px;
            border-radius: 8px;
            color: #C87C6A;
            font-size: 13px;
            background: none;
            border: 0.5px solid #4A2E28;
            width: 100%;
            cursor: pointer;
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: background 0.15s;
        }

        .logout-btn:hover { background: #2E1E1A; }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            margin-left: 220px;
            flex: 1;
            padding: 32px 28px;
            min-height: 100vh;
        }

        /* ===== PAGE HEADER ===== */
        .page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .page-eyebrow {
            font-size: 11px;
            color: #7A8C7F;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            color: #1B2D2A;
            line-height: 1.1;
        }

        .page-date {
            font-size: 12px;
            color: #7A8C7F;
        }

        /* ===== ALERT ===== */
        .alert {
            border-radius: 10px;
            font-size: 13px;
        }
    </style>
</head>
<body>

<div class="perpus-wrapper">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="sidebar-brand">📚 Perpus</div>
        <div class="sidebar-sub">Admin Panel</div>

        <div class="nav-label">Menu</div>

        @if(auth()->user()->role == 'admin')

            <a href="/admin/dashboard" class="nav-item {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 16 16">
                    <rect x="1" y="1" width="6" height="6" rx="1.5" fill="currentColor"/>
                    <rect x="9" y="1" width="6" height="6" rx="1.5" fill="currentColor"/>
                    <rect x="1" y="9" width="6" height="6" rx="1.5" fill="currentColor" opacity=".5"/>
                    <rect x="9" y="9" width="6" height="6" rx="1.5" fill="currentColor" opacity=".5"/>
                </svg>
                Dashboard
            </a>

            <a href="/admin/buku" class="nav-item {{ request()->is('admin/buku*') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 16 16">
                    <rect x="2" y="1" width="10" height="14" rx="1.5" stroke="currentColor" stroke-width="1.2"/>
                    <path d="M5 5h6M5 8h6M5 11h4" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/>
                </svg>
                Buku
            </a>

            <a href="/admin/anggota" class="nav-item {{ request()->is('admin/anggota*') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 16 16">
                    <circle cx="8" cy="5" r="3" stroke="currentColor" stroke-width="1.2"/>
                    <path d="M2 14c0-3.314 2.686-5 6-5s6 1.686 6 5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/>
                </svg>
                Anggota
            </a>

            <a href="/admin/peminjaman" class="nav-item {{ request()->is('admin/peminjaman*') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 16 16">
                    <rect x="1" y="3" width="14" height="10" rx="1.5" stroke="currentColor" stroke-width="1.2"/>
                    <path d="M5 7h6M5 9.5h4" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/>
                </svg>
                Transaksi
            </a>

        @endif

        @if(auth()->user()->role == 'anggota')

            <a href="/user/dashboard" class="nav-item {{ request()->is('user/dashboard') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 16 16">
                    <rect x="1" y="1" width="6" height="6" rx="1.5" fill="currentColor"/>
                    <rect x="9" y="1" width="6" height="6" rx="1.5" fill="currentColor"/>
                    <rect x="1" y="9" width="6" height="6" rx="1.5" fill="currentColor" opacity=".5"/>
                    <rect x="9" y="9" width="6" height="6" rx="1.5" fill="currentColor" opacity=".5"/>
                </svg>
                Dashboard
            </a>

            <a href="/peminjaman" class="nav-item {{ request()->is('peminjaman*') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 16 16">
                    <rect x="2" y="1" width="10" height="14" rx="1.5" stroke="currentColor" stroke-width="1.2"/>
                    <path d="M5 5h6M5 8h6M5 11h4" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/>
                </svg>
                Pinjam Buku
            </a>

        @endif

        <hr class="sidebar-divider">

        <div class="sidebar-footer">
            <form action="/logout" method="POST">
                @csrf
                <button type="submit" class="logout-btn">
                    <svg width="14" height="14" fill="none" viewBox="0 0 16 16">
                        <path d="M6 2H3a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h3M11 11l3-3-3-3M14 8H6"
                              stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Logout
                </button>
            </form>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">

        <!-- Flash Messages -->
        @if(session('success'))
            <div class="alert alert-success mb-4">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger mb-4">{{ session('error') }}</div>
        @endif

        @yield('content')
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>