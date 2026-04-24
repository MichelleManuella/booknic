<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard – Booknic</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=DM+Sans:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --forest: #5B7E3C;
            --sage: #A2CB8B;
            --cream: #E8F5BD;
            --red: #C44545;
            --dark: #2a3d1e;
            --light: #f5fbe8;
            --white: #ffffff;
            --muted: #7a8c6e;
            --border: #cdddb8;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--light);
            color: var(--dark);
            min-height: 100vh;
            display: flex;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 260px;
            background: var(--dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
        }

        .sidebar-logo {
            padding: 28px 24px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: var(--forest);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .logo-text {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            color: var(--cream);
        }

        .sidebar-nav {
            flex: 1;
            padding: 20px 12px;
        }

        .nav-section {
            margin-bottom: 28px;
        }

        .nav-label {
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: rgba(232, 245, 189, 0.3);
            padding: 0 12px;
            margin-bottom: 8px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            color: rgba(232, 245, 189, 0.6);
            transition: all 0.2s;
            margin-bottom: 2px;
        }

        .nav-item:hover {
            background: rgba(255, 255, 255, 0.07);
            color: var(--cream);
        }

        .nav-item.active {
            background: var(--forest);
            color: var(--cream);
        }

        .nav-item svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        .nav-badge {
            margin-left: auto;
            background: var(--red);
            color: white;
            font-size: 10px;
            font-weight: 600;
            padding: 2px 7px;
            border-radius: 20px;
        }

        .sidebar-user {
            padding: 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: var(--forest);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            font-weight: 600;
            color: var(--cream);
            flex-shrink: 0;
        }

        .user-info {
            flex: 1;
            min-width: 0;
        }

        .user-name {
            font-size: 13px;
            font-weight: 500;
            color: var(--cream);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .user-role {
            font-size: 11px;
            color: rgba(232, 245, 189, 0.4);
        }

        .logout-btn {
            background: none;
            border: none;
            cursor: pointer;
            color: rgba(232, 245, 189, 0.4);
            padding: 4px;
            transition: color 0.2s;
        }

        .logout-btn:hover {
            color: var(--red);
        }

        .logout-btn svg {
            width: 16px;
            height: 16px;
        }

        /* ===== MAIN ===== */
        .main {
            margin-left: 260px;
            flex: 1;
            min-height: 100vh;
        }

        /* TOPBAR */
        .topbar {
            background: white;
            border-bottom: 1px solid var(--border);
            padding: 16px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .page-title h2 {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            color: var(--dark);
        }

        .page-title p {
            font-size: 13px;
            color: var(--muted);
            font-weight: 300;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .date-chip {
            font-size: 13px;
            color: var(--muted);
            background: var(--light);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 6px 14px;
        }

        .notif-btn {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: var(--light);
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            position: relative;
        }

        .notif-btn:hover {
            background: var(--cream);
        }

        .notif-btn svg {
            width: 18px;
            height: 18px;
            color: var(--forest);
        }

        .notif-dot {
            position: absolute;
            top: 7px;
            right: 7px;
            width: 8px;
            height: 8px;
            background: var(--red);
            border-radius: 50%;
            border: 2px solid white;
        }

        /* CONTENT */
        .content {
            padding: 32px;
        }

        .welcome-banner {
            background: linear-gradient(135deg, var(--forest) 0%, var(--dark) 100%);
            border-radius: 16px;
            padding: 32px 36px;
            margin-bottom: 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .welcome-text h3 {
            font-family: 'Playfair Display', serif;
            font-size: 26px;
            color: var(--cream);
            margin-bottom: 6px;
        }

        .welcome-text p {
            font-size: 14px;
            color: rgba(232, 245, 189, 0.65);
            max-width: 360px;
        }

        .welcome-action {
            background: rgba(232, 245, 189, 0.15);
            border: 1.5px solid rgba(232, 245, 189, 0.3);
            color: var(--cream);
            border-radius: 10px;
            padding: 12px 22px;
            text-decoration: none;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: white;
            border-radius: 14px;
            padding: 22px;
            border: 1px solid var(--border);
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .stat-icon.green {
            background: rgba(91, 126, 60, 0.1);
        }

        .stat-icon.sage {
            background: rgba(162, 203, 139, 0.2);
        }

        .stat-icon.cream {
            background: rgba(232, 245, 189, 0.8);
        }

        .stat-icon.red {
            background: rgba(196, 69, 69, 0.1);
        }

        .stat-value {
            font-family: 'Playfair Display', serif;
            font-size: 30px;
            color: var(--dark);
            margin-bottom: 4px;
        }

        .stat-label {
            font-size: 13px;
            color: var(--muted);
        }

        .stat-desc {
            font-size: 12px;
            color: var(--muted);
            margin-top: 8px;
            line-height: 1.5;
        }

        .stat-icon.amber {
            background: rgba(245, 158, 11, 0.12);
            color: #a35400;
        }

        .history-section {
            margin-bottom: 28px;
        }

        .history-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 16px;
            flex-wrap: wrap;
        }

        .history-title {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            color: var(--dark);
            margin-bottom: 4px;
        }

        .history-subtitle {
            font-size: 13px;
            color: var(--muted);
        }

        .history-link {
            font-size: 12px;
            color: var(--forest);
            text-decoration: none;
            font-weight: 600;
        }

        .history-link:hover {
            text-decoration: underline;
        }

        .history-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 16px;
        }

        .bottom-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .card {
            background: white;
            border-radius: 14px;
            border: 1px solid var(--border);
            overflow: hidden;
        }

        .card-header {
            padding: 20px 22px 0;
            display: flex;
            justify-content: space-between;
            margin-bottom: 18px;
        }

        .card-title {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            color: var(--dark);
        }

        .activity-list {
            padding: 0 22px 22px;
        }

        .activity-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 0;
            border-bottom: 1px solid #f0f7e4;
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-dot {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .activity-dot.green {
            background: rgba(91, 126, 60, 0.1);
        }

        .activity-dot.red {
            background: rgba(196, 69, 69, 0.1);
        }

        .activity-dot.sage {
            background: rgba(162, 203, 139, 0.2);
        }

        .activity-info {
            flex: 1;
        }

        .activity-info h4 {
            font-size: 14px;
            font-weight: 500;
        }

        .activity-info p {
            font-size: 12px;
            color: var(--muted);
            margin-top: 2px;
        }

        .activity-time {
            font-size: 11px;
            color: var(--muted);
        }

        .rekomendasi-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            padding: 0 22px 22px;
        }

        .rekomendasi-card {
            border: 1.5px solid var(--border);
            border-radius: 10px;
            padding: 12px;
            text-decoration: none;
            display: block;
        }

        .rekomendasi-card:hover {
            border-color: var(--sage);
            background: rgba(162, 203, 139, 0.08);
        }

        .rekomendasi-judul {
            font-size: 13px;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 4px;
        }

        .rekomendasi-penulis {
            font-size: 11px;
            color: var(--muted);
        }

        .rekomendasi-badge {
            display: inline-block;
            background: var(--forest);
            color: white;
            font-size: 10px;
            padding: 2px 8px;
            border-radius: 12px;
            margin-top: 8px;
        }
    </style>
    @include('partials.responsive-shell')
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-logo">
            <div class="logo-icon">🌱</div>
            <span class="logo-text">Booknic</span>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-section">
                <div class="nav-label">Menu Utama</div>
                <a href="/dashboard" class="nav-item active">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        width="18" height="18">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    Dashboard
                </a>
                <a href="{{ route('buku.index') }}" class="nav-item">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        width="18" height="18">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                    Data Buku
                </a>
                <a href="{{ route('peminjaman.saya') }}" class="nav-item">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        width="18" height="18">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    Peminjaman Saya
                </a>
                <a href="{{ route('buku.histori') }}" class="nav-item">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        width="18" height="18">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    Histori Saya
                </a>

                {{-- MENU KHUSUS ADMIN --}}
                @if (auth()->user()->isAdmin())
                    <div style="margin-top: 20px;">
                        <div class="nav-label">Admin Panel</div>
                        <a href="{{ route('admin.dashboard') }}" class="nav-item">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" width="18" height="18">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            Dashboard Admin
                        </a>
                        <a href="{{ route('admin.buku.index') }}" class="nav-item">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" width="18" height="18">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                            Kelola Buku
                        </a>
                        <a href="{{ route('admin.anggota.index') }}" class="nav-item">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" width="18" height="18">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            Kelola Anggota
                        </a>
                        <a href="{{ route('admin.peminjaman.index') }}" class="nav-item">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" width="18" height="18">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            Kelola Peminjaman
                        </a>
                        <a href="{{ route('admin.pengembalian.index') }}" class="nav-item">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" width="18" height="18">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            Kelola Pengembalian
                        </a>
                        <a href="{{ route('admin.riwayat.index') }}" class="nav-item">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" width="18" height="18">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            Riwayat Semua
                        </a>
                    </div>
                @endif
            </div>
        </nav>

        <div class="sidebar-user">
            <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div class="user-info">
                <div class="user-name">{{ auth()->user()->name }}</div>
                <div class="user-role">{{ auth()->user()->email }}</div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn" title="Keluar">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN -->
    <main class="main">
        <div class="topbar">
            <div class="page-title">
                <h2>Dashboard</h2>
                <p>Selamat datang kembali, {{ auth()->user()->name }} 👋</p>
            </div>
            <div class="topbar-right">
                <div class="date-chip" id="dateChip"></div>
                <div class="notif-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                    <div class="notif-dot"></div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="welcome-banner">
                <div class="welcome-text">
                    <h3>Halo, {{ auth()->user()->name }}! 🌿</h3>
                    <p>Semua berjalan lancar hari ini. Pantau aktivitas dan kelola data Anda dari sini.</p>
                </div>
                <a href="{{ route('buku.index') }}" class="welcome-action">📖 Pinjam Sekarang →</a>
            </div>

            <!-- STATS GRID -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon green">👥</div>
                    </div>
                    <div class="stat-value">{{ number_format($totalUsers) }}</div>
                    <div class="stat-label">Total Pengguna</div>
                </div>
                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon sage">📖</div>
                    </div>
                    <div class="stat-value">{{ number_format($totalDipinjamHariIni) }}</div>
                    <div class="stat-label">Dipinjam Hari Ini</div>
                </div>
                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon cream">📚</div>
                    </div>
                    <div class="stat-value">{{ number_format($totalSedangDipinjam) }}</div>
                    <div class="stat-label">Sedang Dipinjam</div>
                </div>
                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon red">💰</div>
                    </div>
                    <div class="stat-value">Rp {{ number_format($totalDendaMenunggu, 0, ',', '.') }}</div>
                    <div class="stat-label">Denda Menunggu</div>
                </div>
            </div>

            @php
                $riwayatLink = $isAdmin ? route('admin.riwayat.index') : route('buku.histori');
            @endphp

            <div class="history-section">
                <div class="history-header">
                    <div>
                        <div class="history-title">Ringkasan Riwayat</div>
                        <div class="history-subtitle">Rekap cepat histori peminjaman yang sedang berjalan dan yang
                            sudah selesai.</div>
                    </div>
                    <a href="{{ $riwayatLink }}" class="history-link">Lihat riwayat →</a>
                </div>

                <div class="history-grid">
                    <div class="stat-card">
                        <div class="stat-top">
                            <div class="stat-icon green">📊</div>
                        </div>
                        <div class="stat-value">{{ number_format($totalRiwayat) }}</div>
                        <div class="stat-label">Total Riwayat</div>
                        <div class="stat-desc">Semua catatan peminjaman yang tersimpan.</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-top">
                            <div class="stat-icon sage">⏳</div>
                        </div>
                        <div class="stat-value">{{ number_format($totalSedangDipinjam) }}</div>
                        <div class="stat-label">Sedang Berjalan</div>
                        <div class="stat-desc">Status menunggu, disetujui, dipinjam, atau pengembalian diajukan.</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-top">
                            <div class="stat-icon cream">✅</div>
                        </div>
                        <div class="stat-value">{{ number_format($totalSelesai) }}</div>
                        <div class="stat-label">Selesai</div>
                        <div class="stat-desc">Data yang sudah dikembalikan dan selesai diproses.</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-top">
                            <div class="stat-icon red">❌</div>
                        </div>
                        <div class="stat-value">{{ number_format($totalDitolak) }}</div>
                        <div class="stat-label">Ditolak</div>
                        <div class="stat-desc">Pengajuan yang tidak disetujui oleh admin.</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-top">
                            <div class="stat-icon amber">⏰</div>
                        </div>
                        <div class="stat-value">{{ number_format($totalTerlambat) }}</div>
                        <div class="stat-label">Terlambat</div>
                        <div class="stat-desc">Peminjaman yang melewati tanggal kembali rencana.</div>
                    </div>
                </div>
            </div>

            <!-- BOTTOM GRID -->
            <div class="bottom-grid">
                <!-- AKTIVITAS TERBARU -->
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Aktivitas Terbaru</div>
                        <a href="#" class="card-action">Lihat semua →</a>
                    </div>
                    <div class="activity-list">
                        @forelse($aktivitas as $item)
                            <div class="activity-item">
                                <div
                                    class="activity-dot 
                            @if ($item->icon == '✅' || $item->icon == '📚') green
                            @elseif($item->icon == '💰') red
                            @else sage @endif
                        ">
                                    {{ $item->icon ?? '📝' }}
                                </div>
                                <div class="activity-info">
                                    <h4>{{ $item->action }}</h4>
                                    <p>{{ $item->description }}</p>
                                </div>
                                <div class="activity-time">{{ $item->created_at->diffForHumans() }}</div>
                            </div>
                        @empty
                            <div class="activity-item">
                                <div class="activity-info">
                                    <p>Belum ada aktivitas</p>
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- REKOMENDASI BUKU -->
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Rekomendasi Buku</div>
                        <a href="{{ route('buku.index') }}" class="card-action">Lihat semua →</a>
                    </div>
                    <div class="rekomendasi-grid">
                        @foreach ($rekomendasiBuku as $buku)
                            <a href="{{ route('buku.index') }}" class="rekomendasi-card">
                                <div class="rekomendasi-judul">{{ Str::limit($buku->judul, 30) }}</div>
                                <div class="rekomendasi-penulis">{{ $buku->penulis }}</div>
                                <span class="rekomendasi-badge">
                                    @if ($loop->index < 2 && $rekomendasiBuku->count() >= 4)
                                        🔥 Populer
                                    @else
                                        🆕 Baru
                                    @endif
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        const d = new Date();
        const opts = {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        };
        document.getElementById('dateChip').textContent = d.toLocaleDateString('id-ID', opts);
    </script>

</body>

</html>
