<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Peminjaman Saya - Booknic</title>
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
        }

        .sidebar {
            width: 260px;
            background: var(--dark);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            display: flex;
            flex-direction: column;
            overflow: hidden;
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
            padding: 20px 12px 18px;
            overflow-y: auto;
            min-height: 0;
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
        }

        .sidebar-user {
            padding: 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            gap: 12px;
            position: relative;
            margin-top: auto;
            width: 100%;
            flex-shrink: 0;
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
            background: var(--light);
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

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .date-chip {
            font-size: 13px;
            color: var(--forest);
            background: var(--light);
            border: 1px solid var(--border);
            border-radius: 999px;
            padding: 8px 14px;
            font-weight: 600;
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

        .content {
            padding: 32px;
        }

        .page-hero {
            background: linear-gradient(135deg, #ffffff 0%, #f7fbef 100%);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 24px;
            box-shadow: 0 12px 28px rgba(91, 126, 60, 0.08);
            margin-bottom: 18px;
            display: grid;
            grid-template-columns: minmax(0, 1.5fr) minmax(260px, 360px);
            gap: 20px;
            align-items: stretch;
        }

        .page-hero-kicker {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            border-radius: 999px;
            background: rgba(91, 126, 60, 0.1);
            color: var(--forest);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.6px;
            text-transform: uppercase;
        }

        .page-hero-title {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            line-height: 1.1;
            color: var(--dark);
            margin: 12px 0 10px;
        }

        .page-hero-text {
            color: var(--muted);
            line-height: 1.75;
            max-width: 60ch;
        }

        .page-hero-side {
            display: grid;
            gap: 12px;
            align-content: start;
        }

        .hero-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 16px;
            box-shadow: 0 8px 20px rgba(91, 126, 60, 0.06);
        }

        .hero-card-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1.6px;
            color: var(--muted);
            margin-bottom: 6px;
        }

        .hero-card-value {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            color: var(--dark);
            line-height: 1;
        }

        .hero-card-note {
            font-size: 13px;
            color: var(--muted);
            margin-top: 6px;
            line-height: 1.5;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 18px;
        }

        .stat-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 16px;
            box-shadow: 0 8px 20px rgba(91, 126, 60, 0.06);
        }

        .stat-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1.6px;
            color: var(--muted);
            margin-bottom: 8px;
        }

        .stat-value {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            color: var(--dark);
            line-height: 1;
        }

        .stat-desc {
            font-size: 13px;
            color: var(--muted);
            margin-top: 8px;
            line-height: 1.5;
        }

        .filter-panel {
            background: white;
            border-radius: 20px;
            border: 1px solid var(--border);
            padding: 18px;
            margin-bottom: 18px;
            box-shadow: 0 10px 24px rgba(91, 126, 60, 0.05);
        }

        .filter-form {
            display: grid;
            grid-template-columns: minmax(0, 1.6fr) repeat(2, minmax(0, 1fr)) auto;
            gap: 12px;
            align-items: end;
        }

        .filter-input,
        .filter-select {
            width: 100%;
            height: 44px;
            padding: 10px 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: white;
            color: var(--dark);
            font-size: 14px;
        }

        .filter-input {
            min-width: 0;
        }

        .filter-select {
            min-width: 0;
        }

        .filter-actions {
            display: flex;
            gap: 10px;
            align-self: end;
        }

        .filter-btn,
        .filter-reset {
            border: none;
            border-radius: 8px;
            height: 44px;
            padding: 0 16px;
            font-size: 14px;
            text-decoration: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .filter-btn {
            background: var(--forest);
            color: white;
            box-shadow: 0 10px 18px rgba(91, 126, 60, 0.18);
        }

        .filter-reset {
            background: #6c757d;
            color: white;
        }

        .table-container {
            background: white;
            border-radius: 20px;
            border: 1px solid var(--border);
            overflow: hidden;
            box-shadow: 0 12px 28px rgba(91, 126, 60, 0.07);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 14px 16px;
            text-align: left;
            border-bottom: 1px solid var(--border);
            vertical-align: top;
        }

        th {
            background: linear-gradient(180deg, #fbfdf6 0%, #f3f8e6 100%);
            font-weight: 600;
            color: var(--dark);
            white-space: nowrap;
        }

        tbody tr:hover {
            background: #fcfdf8;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            white-space: nowrap;
        }

        .status-menunggu {
            background: #fff3cd;
            color: #856404;
        }

        .status-disetujui {
            background: #d4edda;
            color: #155724;
        }

        .status-dipinjam {
            background: #cce5ff;
            color: #004085;
        }

        .status-pengembalian_diajukan {
            background: #dceeff;
            color: #004085;
        }

        .status-denda_menunggu {
            background: #fff3cd;
            color: #856404;
        }

        .status-ditolak {
            background: #f8d7da;
            color: #721c24;
        }

        .status-dikembalikan {
            background: #e2e3e5;
            color: #383d41;
        }

        .status-terlambat {
            background: #ffe8d6;
            color: #a35400;
        }

        .empty-state {
            text-align: center;
            padding: 72px 24px;
            color: var(--muted);
            font-style: italic;
        }

        @media (max-width: 1100px) {
            .page-hero {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .filter-form {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 820px) {

            .topbar,
            .content {
                padding-left: 20px;
                padding-right: 20px;
            }

            .page-hero-title {
                font-size: 28px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .filter-form {
                grid-template-columns: 1fr;
            }

            .filter-actions {
                width: 100%;
            }

            .filter-btn,
            .filter-reset {
                flex: 1;
            }
        }
    </style>
    @include('partials.responsive-shell')
</head>

<body>

    <!-- SIDEBAR -->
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
                <a href="{{ route('buku.histori') }}" class="nav-item active">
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
                <h2>Riwayat Peminjaman Saya</h2>
                <p>Tampilan riwayat yang disederhanakan seperti halaman admin, tetapi hanya untuk akun Anda.</p>
            </div>
            <div class="topbar-right">
                <div class="date-chip" id="dateChip"></div>
            </div>
        </div>

        <div class="content">

            <div class="filter-panel">
                <form method="GET" action="{{ route('buku.histori') }}" class="filter-form">
                    <input type="text" name="search" value="{{ request('search') }}" class="filter-input"
                        placeholder="🔍 Cari judul atau penulis buku...">
                    <select name="status" class="filter-select">
                        <option value="">-- Semua Status --</option>
                        <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu
                        </option>
                        <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui
                        </option>
                        <option value="pengembalian_diajukan"
                            {{ request('status') == 'pengembalian_diajukan' ? 'selected' : '' }}>Pengembalian Diajukan
                        </option>
                        <option value="denda_menunggu" {{ request('status') == 'denda_menunggu' ? 'selected' : '' }}>
                            Menunggu Denda</option>
                        <option value="dikembalikan" {{ request('status') == 'dikembalikan' ? 'selected' : '' }}>
                            Dikembalikan</option>
                        <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak
                        </option>
                        <option value="terlambat" {{ request('status') == 'terlambat' ? 'selected' : '' }}>Terlambat
                            Dikembalikan</option>
                    </select>
                    <select name="kondisi_buku" class="filter-select">
                        <option value="">-- Semua Kondisi --</option>
                        <option value="baik" {{ request('kondisi_buku') == 'baik' ? 'selected' : '' }}>Baik</option>
                        <option value="rusak_ringan"
                            {{ request('kondisi_buku') == 'rusak_ringan' ? 'selected' : '' }}>
                            Rusak Ringan</option>
                        <option value="rusak_berat" {{ request('kondisi_buku') == 'rusak_berat' ? 'selected' : '' }}>
                            Rusak Berat</option>
                        <option value="hilang" {{ request('kondisi_buku') == 'hilang' ? 'selected' : '' }}>Hilang
                        </option>
                    </select>
                    <div class="filter-actions">
                        <button type="submit" class="filter-btn">🔍 Cari</button>
                        <a href="{{ route('buku.histori') }}" class="filter-reset">Reset</a>
                    </div>
                </form>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul Buku</th>
                            <th>Jumlah</th>
                            <th>Tanggal Pinjam</th>
                            <th>Rencana Kembali</th>
                            <th>Tanggal Kembali</th>
                            <th>Kondisi</th>
                            <th>Status</th>
                            <th>Denda</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($peminjamans as $index => $p)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $p->buku->judul ?? 'Buku tidak ditemukan' }}</td>
                                <td>{{ $p->jumlah }}</td>
                                <td>{{ $p->tanggal_pinjam ? date('d/m/Y', strtotime($p->tanggal_pinjam)) : '-' }}</td>
                                <td>{{ $p->tanggal_kembali_rencana ? date('d/m/Y', strtotime($p->tanggal_kembali_rencana)) : '-' }}
                                </td>
                                <td>{{ $p->tanggal_kembali ? date('d/m/Y', strtotime($p->tanggal_kembali)) : '-' }}
                                </td>
                                <td>{{ $p->kondisi_buku ? ucwords(str_replace('_', ' ', $p->kondisi_buku)) : '-' }}
                                </td>
                                <td>
                                    @php
                                        $isTerlambat =
                                            ($p->status === 'dikembalikan' &&
                                                $p->tanggal_kembali &&
                                                $p->tanggal_kembali_rencana &&
                                                $p->tanggal_kembali->gt($p->tanggal_kembali_rencana)) ||
                                            (in_array($p->status, ['disetujui', 'dipinjam']) &&
                                                $p->tanggal_kembali_rencana &&
                                                $p->tanggal_kembali_rencana->lt(today()));
                                    @endphp
                                    @if ($isTerlambat)
                                        <span class="status-badge status-terlambat">⏰ Terlambat Dikembalikan</span>
                                    @else
                                        <span class="status-badge status-{{ $p->status }}">
                                            @if ($p->status == 'menunggu')
                                                ⏳ Menunggu
                                            @elseif($p->status == 'disetujui')
                                                ✅ Disetujui
                                            @elseif($p->status == 'dipinjam')
                                                📖 Dipinjam
                                            @elseif($p->status == 'pengembalian_diajukan')
                                                📤 Diajukan
                                            @elseif($p->status == 'denda_menunggu')
                                                💰 Menunggu Denda
                                            @elseif($p->status == 'ditolak')
                                                ❌ Ditolak
                                            @elseif($p->status == 'dikembalikan')
                                                📚 Dikembalikan
                                            @else
                                                {{ $p->status }}
                                            @endif
                                        </span>
                                    @endif
                                </td>
                                @php
                                    $denda = $p->denda_nominal ?? $p->denda;
                                @endphp
                                <td>{{ $denda ? 'Rp ' . number_format($denda, 0, ',', '.') : '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="empty-state">Belum ada riwayat peminjaman. Yuk pinjam buku
                                    dulu! 📖</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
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
