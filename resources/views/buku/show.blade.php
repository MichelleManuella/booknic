<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Buku - Booknic</title>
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
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 260px;
            background: var(--dark);
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            display: flex;
            flex-direction: column;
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

        .sidebar-user {
            padding: 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            gap: 12px;
            position: absolute;
            bottom: 0;
            width: 100%;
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
        }

        .user-info {
            flex: 1;
        }

        .user-name {
            font-size: 13px;
            font-weight: 500;
            color: var(--cream);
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
        }

        .logout-btn:hover {
            color: var(--red);
        }

        .logout-btn svg {
            width: 16px;
            height: 16px;
        }

        .main {
            margin-left: 260px;
            flex: 1;
            min-height: 100vh;
        }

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
        }

        .date-chip {
            font-size: 13px;
            color: var(--muted);
            background: var(--light);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 6px 14px;
        }

        .content {
            padding: 32px;
        }

        .detail-toolbar {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 24px;
        }

        .detail-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            border-radius: 10px;
            text-decoration: none;
            border: 1px solid var(--border);
            color: var(--dark);
            background: white;
            font-size: 14px;
            font-weight: 600;
        }

        .detail-link.primary {
            background: var(--forest);
            border-color: var(--forest);
            color: white;
        }

        .detail-shell {
            display: grid;
            grid-template-columns: minmax(280px, 420px) minmax(0, 1fr);
            gap: 24px;
            align-items: start;
        }

        .cover-panel,
        .detail-panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 24px;
            box-shadow: 0 12px 30px rgba(91, 126, 60, 0.08);
        }

        .cover-panel {
            padding: 20px;
            position: sticky;
            top: 96px;
        }

        .cover-frame {
            min-height: 540px;
            border-radius: 18px;
            background: linear-gradient(180deg, #edf4db 0%, #fafcf4 100%);
            border: 1px solid var(--border);
            padding: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .cover-frame img {
            width: 100%;
            height: 100%;
            max-height: 560px;
            object-fit: contain;
            display: block;
            border-radius: 12px;
        }

        .cover-fallback {
            width: 100%;
            height: 100%;
            min-height: 480px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 96px;
            color: var(--forest);
            background: rgba(255, 255, 255, 0.8);
            border-radius: 12px;
        }

        .detail-panel {
            padding: 28px;
        }

        .book-title {
            font-family: 'Playfair Display', serif;
            font-size: 34px;
            line-height: 1.2;
            color: var(--dark);
            margin-bottom: 10px;
        }

        .book-subtitle {
            font-size: 14px;
            color: var(--muted);
            line-height: 1.7;
        }

        .status-row {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 18px;
        }

        .pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 999px;
            background: rgba(91, 126, 60, 0.1);
            color: var(--forest);
            font-size: 13px;
            font-weight: 600;
        }

        .pill.muted {
            background: rgba(122, 140, 110, 0.1);
            color: var(--muted);
        }

        .meta-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            margin: 24px 0;
        }

        .meta-item {
            background: #fafcf4;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 14px 16px;
        }

        .meta-label {
            display: block;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1.4px;
            color: var(--muted);
            margin-bottom: 6px;
        }

        .meta-value {
            font-size: 16px;
            color: var(--dark);
            font-weight: 600;
        }

        .synopsis-box {
            margin-top: 18px;
            background: linear-gradient(180deg, #fafcf4 0%, #ffffff 100%);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 20px;
            line-height: 1.9;
            color: var(--dark);
            white-space: pre-line;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            color: var(--dark);
            margin-bottom: 10px;
        }

        .action-row {
            margin-top: 24px;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        @media (max-width: 1100px) {
            .detail-shell {
                grid-template-columns: 1fr;
            }

            .cover-panel {
                position: static;
            }
        }

        @media (max-width: 900px) {
            body {
                display: block;
            }

            .sidebar {
                width: 100%;
                position: relative;
                min-height: auto;
            }

            .main {
                margin-left: 0;
            }

            .topbar,
            .content {
                padding-left: 20px;
                padding-right: 20px;
            }

            .meta-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
    @include('partials.responsive-shell')
</head>

<body>

    <aside class="sidebar">
        <div class="sidebar-logo">
            <div class="logo-icon">📚</div>
            <span class="logo-text">Booknic</span>
        </div>
        <nav class="sidebar-nav">
            <div class="nav-section">
                <div class="nav-label">Menu Utama</div>
                <a href="/dashboard" class="nav-item">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        width="18" height="18">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    Dashboard
                </a>
                <a href="{{ route('buku.index') }}" class="nav-item active">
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
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        width="16" height="16">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                </button>
            </form>
        </div>
    </aside>

    <main class="main">
        <div class="topbar">
            <div class="page-title">
                <h2>Detail Buku</h2>
                <p>Lihat cover dan sinopsis buku secara lengkap</p>
            </div>
            <div class="date-chip" id="dateChip"></div>
        </div>

        <div class="content">
            <div class="detail-toolbar">
                <div>
                    <h1 class="book-title">{{ $buku->judul }}</h1>
                    <div class="book-subtitle">Kartu detail buku di bawah ini menampilkan cover yang lebih besar agar
                        mudah dibaca.</div>
                </div>
                <a href="{{ route('buku.index') }}#buku-{{ $buku->id }}" class="detail-link primary">← Kembali ke
                    daftar</a>
            </div>

            <div class="detail-shell">
                <div class="cover-panel">
                    <div class="cover-frame">
                        @if ($coverUrl = $buku->cover_url)
                            <img src="{{ $coverUrl }}" alt="Cover {{ $buku->judul }}" loading="lazy"
                                decoding="async">
                        @else
                            <div class="cover-fallback">📖</div>
                        @endif
                    </div>
                </div>

                <div class="detail-panel">
                    <div class="status-row">
                        <span class="pill">{{ $buku->kategori->nama ?? 'Umum' }}</span>
                        <span class="pill muted">Stok: {{ $buku->stok_tersedia }}/{{ $buku->stok }}</span>
                    </div>

                    <div class="meta-grid">
                        <div class="meta-item">
                            <span class="meta-label">Penulis</span>
                            <div class="meta-value">{{ $buku->penulis }}</div>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Penerbit</span>
                            <div class="meta-value">{{ $buku->penerbit ?? '-' }}</div>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Kategori</span>
                            <div class="meta-value">{{ $buku->kategori->nama ?? 'Umum' }}</div>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Status</span>
                            <div class="meta-value">{{ $buku->stok_tersedia > 0 ? 'Tersedia' : 'Habis' }}</div>
                        </div>
                    </div>

                    <div class="section-title">Sinopsis</div>
                    <div class="synopsis-box">
                        {{ $buku->deskripsi ?: 'Belum ada sinopsis untuk buku ini.' }}
                    </div>

                    <div class="action-row">
                        <a href="{{ route('buku.index') }}" class="detail-link">← Kembali</a>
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
        const dateChip = document.getElementById('dateChip');
        if (dateChip) dateChip.textContent = d.toLocaleDateString('id-ID', opts);
    </script>

</body>

</html>
