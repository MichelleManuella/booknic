<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku - MyApp</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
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

        * { margin: 0; padding: 0; box-sizing: border-box; }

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
            top: 0; left: 0;
        }

        .sidebar-logo {
            padding: 28px 24px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-icon {
            width: 40px; height: 40px;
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
            color: rgba(232,245,189,0.3);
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
            color: rgba(232,245,189,0.6);
            transition: all 0.2s;
            margin-bottom: 2px;
        }

        .nav-item:hover {
            background: rgba(255,255,255,0.07);
            color: var(--cream);
        }

        .nav-item.active {
            background: var(--forest);
            color: var(--cream);
        }

        .nav-item svg {
            width: 18px; height: 18px;
        }

        .sidebar-user {
            padding: 16px;
            border-top: 1px solid rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
            gap: 12px;
            position: absolute;
            bottom: 0;
            width: 100%;
        }

        .user-avatar {
            width: 38px; height: 38px;
            border-radius: 50%;
            background: var(--forest);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            font-weight: 600;
            color: var(--cream);
        }

        .user-info { flex: 1; }
        .user-name {
            font-size: 13px;
            font-weight: 500;
            color: var(--cream);
        }
        .user-role {
            font-size: 11px;
            color: rgba(232,245,189,0.4);
        }

        .logout-btn {
            background: none;
            border: none;
            cursor: pointer;
            color: rgba(232,245,189,0.4);
        }
        .logout-btn:hover { color: var(--red); }
        .logout-btn svg { width: 16px; height: 16px; }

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
            background: rgba(91,126,60,0.1);
            border: 1px solid var(--forest);
            color: var(--forest);
        }

        .alert-danger {
            background: rgba(196,69,69,0.1);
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
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 24px;
        }

        .buku-card {
            background: white;
            border-radius: 14px;
            border: 1px solid var(--border);
            overflow: hidden;
            transition: all 0.2s;
        }

        .buku-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(91,126,60,0.12);
        }

        .buku-card-body {
            padding: 20px;
        }

        .buku-judul {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            color: var(--dark);
            margin-bottom: 12px;
        }

        .buku-info {
            font-size: 13px;
            color: var(--muted);
            margin-bottom: 8px;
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
            margin-top: 12px;
        }

        .stok-tersedia {
            background: rgba(91,126,60,0.1);
            color: var(--forest);
        }

        .stok-habis {
            background: rgba(196,69,69,0.1);
            color: var(--red);
        }

        .buku-card-footer {
            padding: 16px 20px;
            border-top: 1px solid var(--border);
            background: var(--light);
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

        /* PAGINATION */
        .pagination {
            display: flex;
            gap: 5px;
            list-style: none;
            justify-content: center;
            margin-top: 24px;
        }
        .pagination li a, .pagination li span {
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
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-logo">
        <div class="logo-icon">📚</div>
        <span class="logo-text">MyApp</span>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-section">
            <div class="nav-label">Menu Utama</div>
            <a href="/dashboard" class="nav-item">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Dashboard
            </a>
            <a href="{{ route('buku.index') }}" class="nav-item active">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                Data Buku
            </a>
            <a href="{{ route('peminjaman.saya') }}" class="nav-item">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                Peminjaman Saya
            </a>
            <a href="{{ route('buku.histori') }}" class="nav-item">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                Histori Saya
            </a>
        </div>
        <div class="nav-section">
            <div class="nav-label">Pengaturan</div>
            <a href="#" class="nav-item">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Pengaturan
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
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" width="16" height="16"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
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
        @if(session('success'))
            <div class="alert alert-success">
                <span class="close-alert" onclick="this.parentElement.style.display='none'">&times;</span>
                {{ session('success') }}
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-danger">
                <span class="close-alert" onclick="this.parentElement.style.display='none'">&times;</span>
                {{ session('error') }}
            </div>
        @endif

        <!-- FILTER & SEARCH -->
        <div style="background: white; border-radius: 14px; border: 1px solid #cdddb8; padding: 16px; margin-bottom: 24px;">
            <form method="GET" action="{{ route('buku.index') }}" style="display: flex; gap: 12px; flex-wrap: wrap;">
                <div style="flex: 2;">
                    <input type="text" name="search" placeholder="🔍 Cari judul atau penulis..." 
                           value="{{ request()->get('search') }}"
                           style="width: 100%; padding: 10px; border: 1px solid #cdddb8; border-radius: 8px;">
                </div>
                <div style="width: 200px;">
                    <select name="kategori" style="width: 100%; padding: 10px; border: 1px solid #cdddb8; border-radius: 8px;">
                        <option value="">-- Semua Kategori --</option>
                        @foreach($kategoris as $kategori)
                        <option value="{{ $kategori->id }}" {{ request()->get('kategori') == $kategori->id ? 'selected' : '' }}>
                            {{ $kategori->nama }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <button type="submit" style="background: #5B7E3C; color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer;">🔍 Cari</button>
                    <a href="{{ route('buku.index') }}" style="background: #6c757d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 8px; display: inline-block;">Reset</a>
                </div>
            </form>
        </div>

        <div class="buku-grid">
            @forelse($bukus as $buku)
            <div class="buku-card">
                <!-- COVER BUKU -->
                @if($buku->cover)
                    <img src="{{ asset('storage/' . $buku->cover) }}" style="width: 100%; height: 180px; object-fit: cover;">
                @else
                    <div style="width: 100%; height: 180px; background: #f0f0f0; display: flex; align-items: center; justify-content: center; font-size: 48px;">📖</div>
                @endif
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
                        <span class="stok-badge {{ $buku->stok_tersedia > 0 ? 'stok-tersedia' : 'stok-habis' }}">
                            Stok: {{ $buku->stok_tersedia }}/{{ $buku->stok }}
                        </span>
                    </div>
                </div>
                <div class="buku-card-footer">
                    <button type="button" class="btn-pinjam" 
                        onclick="openModal({{ $buku->id }}, '{{ addslashes($buku->judul) }}', {{ $buku->stok_tersedia }})"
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

<script>
    const d = new Date();
    const opts = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    const dateChip = document.getElementById('dateChip');
    if(dateChip) dateChip.textContent = d.toLocaleDateString('id-ID', opts);
    
    document.querySelectorAll('.close-alert').forEach(btn => {
        btn.onclick = function() { this.parentElement.style.display = 'none'; }
    });
</script>

</body>
</html>