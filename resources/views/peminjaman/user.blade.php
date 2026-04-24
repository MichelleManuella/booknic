<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman Saya - Booknic</title>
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
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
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

        .alert {
            padding: 14px 20px;
            border-radius: 10px;
            margin-bottom: 24px;
        }

        .alert-success {
            background: rgba(91, 126, 60, 0.1);
            border: 1px solid var(--forest);
            color: var(--forest);
        }

        .alert-danger {
            background: rgba(196, 69, 69, 0.1);
            border: 1px solid var(--red);
            color: var(--red);
        }

        .close-alert {
            float: right;
            cursor: pointer;
            font-weight: bold;
        }

        .table-container {
            background: white;
            border-radius: 14px;
            border: 1px solid var(--border);
            overflow-x: auto;
        }

        .filter-panel {
            background: white;
            border-radius: 14px;
            border: 1px solid var(--border);
            padding: 16px;
            margin-bottom: 20px;
        }

        .filter-form {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            align-items: center;
        }

        .filter-input,
        .filter-select {
            padding: 10px 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: white;
            color: var(--dark);
            font-size: 14px;
        }

        .filter-input {
            flex: 2;
            min-width: 240px;
        }

        .filter-select {
            width: 220px;
        }

        .filter-actions {
            display: flex;
            gap: 10px;
        }

        .filter-btn,
        .filter-reset {
            border: none;
            border-radius: 8px;
            padding: 10px 16px;
            font-size: 14px;
            text-decoration: none;
            cursor: pointer;
        }

        .filter-btn {
            background: var(--forest);
            color: white;
        }

        .filter-reset {
            background: #6c757d;
            color: white;
            display: inline-flex;
            align-items: center;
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
        }

        th {
            background: var(--light);
            font-weight: 600;
            color: var(--dark);
        }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        .status-menunggu {
            background: #fff3cd;
            color: #856404;
        }

        .status-disetujui {
            background: #d4edda;
            color: #155724;
        }

        .status-pengembalian_diajukan {
            background: #cce5ff;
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

        .btn-batal {
            background: var(--red);
            color: white;
            border: none;
            padding: 6px 14px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
        }

        .btn-batal:hover {
            opacity: 0.8;
        }

        .btn-pengembalian {
            background: var(--forest);
            color: white;
            border: none;
            padding: 6px 14px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            text-decoration: none;
            display: inline-block;
        }

        .btn-pengembalian:hover {
            opacity: 0.8;
        }

        .btn-edit {
            background: #eef4db;
            color: var(--forest);
            border: 1px solid var(--border);
            padding: 6px 14px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            text-decoration: none;
            display: inline-block;
        }

        .btn-edit:hover {
            background: #e2ebcb;
        }

        .action-group {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
        }

        .page-actions {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .page-actions h3 {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            color: var(--dark);
            margin-bottom: 4px;
        }

        .page-actions p {
            font-size: 13px;
            color: var(--muted);
        }

        .action-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 18px;
            border-radius: 12px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            border: 1px solid transparent;
            transition: all 0.2s ease;
        }

        .action-link.primary {
            background: linear-gradient(135deg, var(--forest), #46612c);
            color: white;
            box-shadow: 0 10px 24px rgba(91, 126, 60, 0.18);
        }

        .action-link.primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 14px 28px rgba(91, 126, 60, 0.22);
        }

        .empty-state {
            text-align: center;
            padding: 60px;
            color: var(--muted);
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
                <a href="{{ route('buku.index') }}" class="nav-item">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        width="18" height="18">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                    Data Buku
                </a>
                <a href="{{ route('peminjaman.saya') }}" class="nav-item active">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        width="18" height="18">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    Peminjaman Saya
                </a>
                <a href="{{ route('peminjaman.pengembalian-saya') }}" class="nav-item">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        width="18" height="18">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 7h16M4 12h10M4 17h16" />
                    </svg>
                    Pengembalian Saya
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
        <div class="content">
            @if (session('success'))
                <div class="alert alert-success">
                    <span class="close-alert" onclick="this.parentElement.style.display='none'">&times;</span>
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">
                    <span class="close-alert" onclick="this.parentElement.style.display='none'">&times;</span>
                    {{ session('error') }}
                </div>
            @endif

            <div class="page-actions">
                <div>
                    <h3>📚 Peminjaman Saya</h3>
                    <p>Ajukan peminjaman baru atau perpanjang tanggal kembali untuk pinjaman yang masih aktif.</p>
                </div>
                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <a href="{{ route('peminjaman.create') }}" class="action-link primary">+ Ajukan Peminjaman
                        Baru</a>
                    <a href="{{ route('peminjaman.pengembalian-saya') }}" class="action-link"
                        style="background: white; color: var(--forest); border-color: var(--border); border: 1px solid var(--border);">
                        Pengembalian Saya
                    </a>
                </div>
            </div>

            <div class="filter-panel">
                <form method="GET" action="{{ route('peminjaman.saya') }}" class="filter-form">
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
                        <option value="terlambat" {{ request('status') == 'terlambat' ? 'selected' : '' }}>Terlambat
                            Dikembalikan</option>
                    </select>
                    <select name="kondisi_buku" class="filter-select">
                        <option value="">-- Semua Kondisi --</option>
                        <option value="baik" {{ request('kondisi_buku') == 'baik' ? 'selected' : '' }}>Baik</option>
                        <option value="rusak_ringan"
                            {{ request('kondisi_buku') == 'rusak_ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                        <option value="rusak_berat" {{ request('kondisi_buku') == 'rusak_berat' ? 'selected' : '' }}>
                            Rusak Berat</option>
                        <option value="hilang" {{ request('kondisi_buku') == 'hilang' ? 'selected' : '' }}>Hilang
                        </option>
                    </select>
                    <div class="filter-actions">
                        <button type="submit" class="filter-btn">🔍 Cari</button>
                        <a href="{{ route('peminjaman.saya') }}" class="filter-reset">Reset</a>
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
                            <th>Keperluan</th>
                            <th>Kondisi</th>
                            <th>Status</th>
                            <th>Aksi</th>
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
                                <td>{{ $p->keperluan ?? '-' }}</td>
                                <td>{{ $p->kondisi_buku ? ucwords(str_replace('_', ' ', $p->kondisi_buku)) : '-' }}
                                </td>
                                <td>
                                    @php
                                        $isTerlambat =
                                            in_array($p->status, ['disetujui', 'dipinjam']) &&
                                            $p->tanggal_kembali_rencana &&
                                            $p->tanggal_kembali_rencana->lt(today());
                                    @endphp
                                    @if ($isTerlambat)
                                        <span class="status-badge status-terlambat">⏰ Terlambat Dikembalikan</span>
                                    @else
                                        <span class="status-badge status-{{ $p->status }}">
                                            @if ($p->status == 'menunggu')
                                                ⏳ Menunggu
                                            @elseif($p->status == 'disetujui')
                                                ✅ Disetujui
                                            @elseif($p->status == 'pengembalian_diajukan')
                                                📤 Pengembalian Diajukan
                                            @elseif($p->status == 'denda_menunggu')
                                                💰 Menunggu Pembayaran Denda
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
                                <td>
                                    <div class="action-group">
                                        @if (in_array($p->status, ['menunggu', 'disetujui', 'dipinjam'], true))
                                            <a href="{{ route('peminjaman.edit', $p->id) }}"
                                                class="btn-edit">Perpanjang</a>
                                        @endif

                                        @if ($p->status == 'menunggu')
                                            <form action="{{ route('peminjaman.destroy', $p->id) }}" method="POST"
                                                style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-batal"
                                                    data-swal-confirm="Yakin ingin menghapus peminjaman ini?"
                                                    data-swal-title="Hapus Peminjaman" data-swal-icon="warning"
                                                    data-swal-confirm-text="Ya, hapus"
                                                    data-swal-confirm-color="#C44545">Hapus</button>
                                            </form>
                                        @elseif($p->status == 'disetujui' || $p->status == 'dipinjam')
                                            <a href="{{ route('peminjaman.form-pengembalian', $p->id) }}"
                                                class="btn-pengembalian">📤 Ajukan Pengembalian</a>
                                        @else
                                            <span style="color: var(--muted); font-size: 12px;">-</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="empty-state">Tidak ada peminjaman aktif. Yuk pinjam buku
                                    dulu! 📖</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        document.querySelectorAll('.close-alert').forEach(btn => {
            btn.onclick = function() {
                this.parentElement.style.display = 'none';
            }
        });
    </script>

    @include('partials.sweetalert')

</body>

</html>
