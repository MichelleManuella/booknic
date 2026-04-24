<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pengembalian - Booknic</title>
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
            padding: 20px 12px 18px;
            overflow-y: auto;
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
            background: linear-gradient(180deg, #f7fbef 0%, #eef6df 100%);
        }

        .topbar {
            background: rgba(255, 255, 255, 0.95);
            border-bottom: 1px solid var(--border);
            padding: 18px 32px;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 50;
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 24px rgba(42, 61, 30, 0.06);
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
            padding: 28px 32px 40px;
        }

        .card {
            background: white;
            border-radius: 14px;
            border: 1px solid var(--border);
            padding: 32px;
            max-width: 760px;
            width: 100%;
        }

        .card h3 {
            margin-bottom: 20px;
            color: var(--dark);
            font-family: 'Playfair Display', serif;
        }

        .info-box {
            background: var(--light);
            padding: 16px;
            border-radius: 10px;
            margin-bottom: 24px;
            line-height: 1.7;
        }

        .alert {
            padding: 14px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
        }

        .alert-danger {
            background: rgba(196, 69, 69, 0.08);
            border: 1px solid rgba(196, 69, 69, 0.3);
            color: var(--red);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .form-group select,
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-family: inherit;
            color: var(--dark);
            background: white;
        }

        .form-group textarea {
            min-height: 110px;
            resize: vertical;
        }

        .btn-group {
            display: flex;
            gap: 12px;
            margin-top: 24px;
            flex-wrap: wrap;
        }

        .btn-submit {
            background: var(--forest);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-submit:hover {
            opacity: 0.9;
        }

        .btn-back {
            background: #6c757d;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-back:hover {
            opacity: 0.9;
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
                <a href="{{ route('peminjaman.saya') }}" class="nav-item">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        width="18" height="18">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    Peminjaman Saya
                </a>
                <a href="{{ route('peminjaman.pengembalian-saya') }}" class="nav-item active">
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
        <div class="topbar">
            <div class="page-title">
                <h2>Edit Pengembalian</h2>
                <p>Ubah kondisi buku atau keterangan pengembalian sebelum admin memprosesnya.</p>
            </div>
        </div>

        <div class="content">
            <div class="card">
                <h3>✏️ Edit Pengajuan Pengembalian</h3>

                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Periksa input:</strong>
                        <ul style="margin: 8px 0 0 18px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="info-box">
                    <p><strong>📖 Judul Buku:</strong> {{ $peminjaman->buku->judul }}</p>
                    <p><strong>📅 Tanggal Pinjam:</strong> {{ $peminjaman->tanggal_pinjam?->format('d/m/Y') }}</p>
                    <p><strong>📅 Rencana Kembali:</strong>
                        {{ $peminjaman->tanggal_kembali_rencana?->format('d/m/Y') }}</p>
                </div>

                <form method="POST" action="{{ route('peminjaman.pengembalian-update', $peminjaman->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label>Kondisi Buku *</label>
                        <select name="kondisi_buku" required>
                            <option value="">Pilih kondisi buku</option>
                            <option value="baik"
                                {{ old('kondisi_buku', $peminjaman->kondisi_buku) === 'baik' ? 'selected' : '' }}>✅
                                Baik</option>
                            <option value="rusak_ringan"
                                {{ old('kondisi_buku', $peminjaman->kondisi_buku) === 'rusak_ringan' ? 'selected' : '' }}>
                                ⚠️ Rusak Ringan</option>
                            <option value="rusak_berat"
                                {{ old('kondisi_buku', $peminjaman->kondisi_buku) === 'rusak_berat' ? 'selected' : '' }}>
                                ❌ Rusak Berat</option>
                            <option value="hilang"
                                {{ old('kondisi_buku', $peminjaman->kondisi_buku) === 'hilang' ? 'selected' : '' }}>🚫
                                Hilang</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Keterangan (opsional)</label>
                        <textarea name="keterangan" rows="3" placeholder="Jika ada informasi tambahan tentang kondisi buku...">{{ old('keterangan', $peminjaman->keterangan_pengembalian) }}</textarea>
                    </div>

                    <div class="btn-group">
                        <button type="submit" class="btn-submit">Simpan Perubahan</button>
                        <a href="{{ route('peminjaman.pengembalian-saya') }}" class="btn-back">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </main>

</body>

</html>
