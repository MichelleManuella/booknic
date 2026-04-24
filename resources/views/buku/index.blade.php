<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku - Booknic</title>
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

        .buku-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            align-items: stretch;
        }

        .buku-card {
            background: white;
            border-radius: 16px;
            border: 1px solid var(--border);
            overflow: hidden;
            transition: all 0.2s;
            scroll-margin-top: 24px;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .buku-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(91, 126, 60, 0.12);
        }

        .buku-cover {
            width: 100%;
            height: 200px;
            background: linear-gradient(180deg, #edf4db 0%, #fafcf4 100%);
            overflow: hidden;
            position: relative;
        }

        .buku-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            display: block;
            transition: transform 0.35s ease;
        }

        .buku-card:hover .buku-cover img {
            transform: scale(1.03);
        }

        .buku-cover-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 52px;
            color: var(--forest);
            background: radial-gradient(circle at top, #f6fbe8, #e9f1d0);
        }

        .buku-card-body {
            padding: 18px 18px 16px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .buku-judul {
            font-family: 'Playfair Display', serif;
            font-size: 17px;
            color: var(--dark);
            margin-bottom: 10px;
        }

        .buku-info {
            font-size: 12px;
            color: var(--muted);
            margin-bottom: 6px;
        }

        .buku-info strong {
            color: var(--dark);
            width: 70px;
            display: inline-block;
        }

        .stok-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            margin-top: 10px;
        }

        .stok-tersedia {
            background: rgba(91, 126, 60, 0.1);
            color: var(--forest);
        }

        .stok-habis {
            background: rgba(196, 69, 69, 0.1);
            color: var(--red);
        }

        .buku-sinopsis {
            margin-top: 10px;
            padding: 12px 14px;
            background: #fafcf4;
            border: 1px solid var(--border);
            border-radius: 12px;
            font-size: 12px;
            line-height: 1.65;
            color: var(--muted);
            min-height: 96px;
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 4;
            overflow: hidden;
        }

        .buku-sinopsis strong {
            display: block;
            margin-bottom: 6px;
            color: var(--dark);
            font-size: 12px;
        }

        .buku-sinopsis.placeholder {
            color: var(--muted);
            font-style: italic;
        }

        .buku-sinopsis.placeholder strong {
            font-style: normal;
        }

        .buku-card-footer {
            padding: 14px 18px 18px;
            border-top: 1px solid var(--border);
            background: var(--light);
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-top: auto;
        }

        .btn-detail {
            display: block;
            width: 100%;
            background: transparent;
            color: var(--forest);
            border: 1px solid rgba(91, 126, 60, 0.35);
            padding: 10px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            transition: all 0.2s;
        }

        .btn-detail:hover {
            background: rgba(91, 126, 60, 0.08);
        }

        .btn-pinjam {
            width: 100%;
            background: var(--forest);
            color: white;
            border: none;
            padding: 10px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
        }

        .btn-pinjam:hover {
            background: #4a6b2f;
        }

        .btn-pinjam:disabled {
            background: var(--muted);
            cursor: not-allowed;
        }

        .pinjam-modal {
            position: fixed;
            inset: 0;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 24px;
            z-index: 100;
        }

        .pinjam-modal.is-open {
            display: flex;
        }

        .pinjam-modal-backdrop {
            position: absolute;
            inset: 0;
            background: rgba(42, 61, 30, 0.52);
            backdrop-filter: blur(3px);
        }

        .pinjam-modal-card {
            position: relative;
            z-index: 1;
            width: min(560px, 100%);
            max-height: calc(100vh - 48px);
            overflow-y: auto;
            background: white;
            border: 1px solid var(--border);
            border-radius: 20px;
            box-shadow: 0 24px 60px rgba(42, 61, 30, 0.24);
            padding: 22px;
        }

        .pinjam-modal-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            margin-bottom: 16px;
        }

        .pinjam-modal-title {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            color: var(--dark);
            line-height: 1.25;
        }

        .pinjam-modal-close {
            border: none;
            background: rgba(91, 126, 60, 0.1);
            color: var(--forest);
            width: 36px;
            height: 36px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 20px;
            line-height: 1;
            flex-shrink: 0;
        }

        .pinjam-modal-close:hover {
            background: rgba(91, 126, 60, 0.18);
        }

        .pinjam-modal-meta {
            margin-bottom: 18px;
            padding: 14px 16px;
            border-radius: 14px;
            background: var(--light);
            border: 1px solid var(--border);
            color: var(--muted);
            font-size: 14px;
            line-height: 1.65;
        }

        .pinjam-form {
            display: grid;
            gap: 14px;
        }

        .pinjam-field {
            display: grid;
            gap: 7px;
        }

        .pinjam-field label {
            font-size: 14px;
            font-weight: 600;
            color: var(--dark);
        }

        .pinjam-field input,
        .pinjam-field textarea {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid var(--border);
            border-radius: 10px;
            font: inherit;
            background: white;
            color: var(--dark);
        }

        .pinjam-field textarea {
            min-height: 110px;
            resize: vertical;
        }

        .pinjam-stock {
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

        .pinjam-form-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            flex-wrap: wrap;
            margin-top: 4px;
        }

        .pinjam-submit,
        .pinjam-cancel {
            border: none;
            border-radius: 10px;
            padding: 11px 16px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .pinjam-submit {
            background: var(--forest);
            color: white;
        }

        .pinjam-submit:hover {
            background: #4a6b2f;
        }

        .pinjam-cancel {
            background: #6c757d;
            color: white;
            display: inline-flex;
            align-items: center;
        }

        /* PAGINATION */
        .pagination {
            display: flex;
            gap: 5px;
            list-style: none;
            justify-content: center;
            margin-top: 24px;
        }

        .pagination li a,
        .pagination li span {
            display: block;
            padding: 8px 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            text-decoration: none;
            color: var(--dark);
        }

        .pagination li.active span {
            background: var(--forest);
            color: white;
            border-color: var(--forest);
        }

        .pagination li a:hover {
            background: var(--light);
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
                <h2>Data Buku</h2>
                <p>Kelola peminjaman buku di perpustakaan</p>
            </div>
            <div class="topbar-right">
                <div class="date-chip" id="dateChip"></div>
            </div>
        </div>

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

            <!-- FILTER & SEARCH -->
            <div
                style="background: white; border-radius: 14px; border: 1px solid #cdddb8; padding: 16px; margin-bottom: 24px;">
                <form method="GET" action="{{ route('buku.index') }}"
                    style="display: flex; gap: 12px; flex-wrap: wrap;">
                    <div style="flex: 2;">
                        <input type="text" name="search" placeholder="🔍 Cari judul atau penulis..."
                            value="{{ request()->get('search') }}"
                            style="width: 100%; padding: 10px; border: 1px solid #cdddb8; border-radius: 8px;">
                    </div>
                    <div style="width: 200px;">
                        <select name="kategori"
                            style="width: 100%; padding: 10px; border: 1px solid #cdddb8; border-radius: 8px;">
                            <option value="">-- Semua Kategori --</option>
                            @foreach ($kategoris as $kategori)
                                <option value="{{ $kategori->id }}"
                                    {{ request()->get('kategori') == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <button type="submit"
                            style="background: #5B7E3C; color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer;">🔍
                            Cari</button>
                        <a href="{{ route('buku.index') }}"
                            style="background: #6c757d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 8px; display: inline-block;">Reset</a>
                    </div>
                </form>
            </div>

            <div class="buku-grid">
                @forelse($bukus as $buku)
                    <div class="buku-card" id="buku-{{ $buku->id }}">
                        <div class="buku-cover">
                            @if ($coverUrl = $buku->cover_url)
                                <img src="{{ $coverUrl }}" alt="Cover {{ $buku->judul }}" loading="lazy"
                                    decoding="async">
                            @else
                                <div class="buku-cover-placeholder">📖</div>
                            @endif
                        </div>
                        <div class="buku-card-body">
                            <h3 class="buku-judul">{{ $buku->judul }}</h3>
                            <div class="buku-info">
                                <strong>Penulis:</strong> {{ $buku->penulis }}
                            </div>
                            <div class="buku-info">
                                <strong>Penerbit:</strong> {{ $buku->penerbit ?? '-' }}
                            </div>
                            <div class="buku-info">
                                <strong>Kategori:</strong> {{ $buku->kategori->nama ?? 'Umum' }}
                            </div>
                            <div>
                                <span
                                    class="stok-badge {{ $buku->stok_tersedia > 0 ? 'stok-tersedia' : 'stok-habis' }}">
                                    Stok: {{ $buku->stok_tersedia }}/{{ $buku->stok }}
                                </span>
                            </div>
                            <div class="buku-sinopsis {{ $buku->deskripsi ? '' : 'placeholder' }}">
                                <strong>Sinopsis</strong>
                                {{ $buku->deskripsi ? \Illuminate\Support\Str::limit($buku->deskripsi, 140) : 'Belum ada sinopsis' }}
                            </div>
                        </div>
                        <div class="buku-card-footer">
                            <a href="{{ route('buku.show', $buku->id) }}" class="btn-detail">📘 Lihat Detail</a>
                            <button type="button" class="btn-pinjam"
                                onclick='openModal({{ $buku->id }}, @json($buku->judul), {{ $buku->stok_tersedia }})'
                                {{ $buku->stok_tersedia < 1 ? 'disabled' : '' }}>
                                {{ $buku->stok_tersedia > 0 ? '📖 Ajukan Peminjaman' : '❌ Stok Habis' }}
                            </button>
                        </div>
                    </div>
                @empty
                    <div style="grid-column: 1/-1; text-align: center; padding: 60px; color: var(--muted);">
                        <p>📭 Belum ada data buku.</p>
                    </div>
                @endforelse
            </div>

            <!-- PAGINATION -->
            {{ $bukus->appends(request()->query())->links() }}
        </div>
    </main>

    <div class="pinjam-modal" id="pinjamModal" aria-hidden="true">
        <div class="pinjam-modal-backdrop" onclick="closeModal()"></div>
        <div class="pinjam-modal-card" role="dialog" aria-modal="true" aria-labelledby="pinjamModalTitle">
            <div class="pinjam-modal-header">
                <div>
                    <div class="pinjam-modal-title" id="pinjamModalTitle">Ajukan Peminjaman</div>
                    <div style="margin-top: 6px; color: var(--muted); font-size: 14px; line-height: 1.6;">
                        Lengkapi data peminjaman untuk buku yang dipilih.
                    </div>
                </div>
                <button type="button" class="pinjam-modal-close" aria-label="Tutup"
                    onclick="closeModal()">&times;</button>
            </div>

            <div class="pinjam-modal-meta">
                <div id="pinjamModalBookTitle" style="font-weight: 600; color: var(--dark); margin-bottom: 6px;">
                </div>
                <div>Stok tersedia: <span id="pinjamModalStok"></span></div>
            </div>

            <form method="POST" action="" class="pinjam-form" id="pinjamForm">
                @csrf
                <div class="pinjam-field">
                    <label for="pinjamTanggal">Tanggal Pinjam</label>
                    <input type="date" id="pinjamTanggal" name="tanggal_pinjam" required>
                </div>

                <div class="pinjam-field">
                    <label for="pinjamKembali">Rencana Tanggal Kembali</label>
                    <input type="date" id="pinjamKembali" name="tanggal_kembali_rencana" required>
                </div>

                <div class="pinjam-field">
                    <label for="pinjamJumlah">Jumlah</label>
                    <input type="number" id="pinjamJumlah" name="jumlah" min="1" value="1" required>
                </div>

                <div class="pinjam-field">
                    <label for="pinjamKeperluan">Keperluan</label>
                    <textarea id="pinjamKeperluan" name="keperluan"
                        placeholder="Contoh: tugas sekolah, penelitian, atau bacaan pribadi."></textarea>
                </div>

                <div class="pinjam-form-actions">
                    <button type="button" class="pinjam-cancel" onclick="closeModal()">Batal</button>
                    <button type="submit" class="pinjam-submit">Ajukan Peminjaman</button>
                </div>
            </form>
        </div>
    </div>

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

        document.querySelectorAll('.close-alert').forEach(btn => {
            btn.onclick = function() {
                this.parentElement.style.display = 'none';
            }
        });

        const pinjamBaseAction = @json(url('/buku/pinjam'));
        const pinjamModal = document.getElementById('pinjamModal');
        const pinjamForm = document.getElementById('pinjamForm');
        const pinjamModalTitle = document.getElementById('pinjamModalTitle');
        const pinjamModalBookTitle = document.getElementById('pinjamModalBookTitle');
        const pinjamModalStok = document.getElementById('pinjamModalStok');
        const pinjamTanggal = document.getElementById('pinjamTanggal');
        const pinjamKembali = document.getElementById('pinjamKembali');
        const pinjamJumlah = document.getElementById('pinjamJumlah');

        function toDateInputValue(date) {
            const offset = date.getTimezoneOffset();
            const localDate = new Date(date.getTime() - offset * 60 * 1000);
            return localDate.toISOString().split('T')[0];
        }

        window.openModal = function(bukuId, judul, stokTersedia) {
            if (!pinjamModal || !pinjamForm) {
                return;
            }

            pinjamForm.action = `${pinjamBaseAction}/${bukuId}`;
            pinjamModalTitle.textContent = 'Ajukan Peminjaman';
            pinjamModalBookTitle.textContent = judul;
            pinjamModalStok.textContent = stokTersedia;
            pinjamJumlah.max = stokTersedia;
            pinjamJumlah.value = 1;

            const today = new Date();
            const tomorrow = new Date();
            tomorrow.setDate(today.getDate() + 1);

            pinjamTanggal.value = toDateInputValue(today);
            pinjamKembali.value = toDateInputValue(tomorrow);
            pinjamKembali.min = pinjamTanggal.value;

            pinjamModal.classList.add('is-open');
            pinjamModal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            pinjamJumlah.focus();
        };

        window.closeModal = function() {
            if (!pinjamModal) {
                return;
            }

            pinjamModal.classList.remove('is-open');
            pinjamModal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
            if (pinjamForm) {
                pinjamForm.reset();
            }
        };

        pinjamTanggal?.addEventListener('change', function() {
            if (pinjamKembali) {
                pinjamKembali.min = this.value;
                if (pinjamKembali.value && pinjamKembali.value < this.value) {
                    pinjamKembali.value = this.value;
                }
            }
        });

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeModal();
            }
        });
    </script>

</body>

</html>
