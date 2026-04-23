<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - @yield('title')</title>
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
            display: flex;
        }
        /* SIDEBAR */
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
        }
        .logo-text {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            color: var(--cream);
        }
        .sidebar-nav {
            padding: 20px 12px;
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
            margin-bottom: 4px;
        }
        .nav-item:hover, .nav-item.active {
            background: var(--forest);
            color: var(--cream);
        }
        .nav-item svg {
            width: 18px; height: 18px;
        }
        /* MAIN CONTENT */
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
            justify-content: space-between;
            align-items: center;
        }
        .page-title h2 {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            color: var(--dark);
        }
        .content {
            padding: 32px;
        }
        .btn-logout {
            background: var(--red);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
        }
        .alert {
            padding: 14px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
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
    </style>
    @stack('styles')
</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-logo">
            <div class="logo-text">📚 Admin Panel</div>
        </div>
        <nav class="sidebar-nav">
            <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                🏠 Dashboard
            </a>
            <a href="{{ route('admin.kategori.index') }}" class="nav-item {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                📂 Kategori Buku
            </a>
            <a href="{{ route('admin.buku.index') }}" class="nav-item {{ request()->routeIs('admin.buku.*') ? 'active' : '' }}">
                📖 Data Buku
            </a>
           <a href="{{ route('admin.anggota.index') }}" class="nav-item {{ request()->routeIs('admin.anggota.*') ? 'active' : '' }}">
                👥 Kelola Anggota
            </a>
            </a>
            <a href="{{ route('admin.peminjaman.index') }}" class="nav-item {{ request()->routeIs('admin.peminjaman.*') ? 'active' : '' }}">
                📋 Kelola Peminjaman
            </a>
            <a href="{{ route('admin.pengembalian.index') }}" class="nav-item {{ request()->routeIs('admin.pengembalian.*') ? 'active' : '' }}">
                🔄 Kelola Pengembalian
            </a>
            <a href="{{ route('admin.riwayat.index') }}" class="nav-item {{ request()->routeIs('admin.riwayat.*') ? 'active' : '' }}">
                📊 Riwayat Peminjaman
            </a>
            
        </nav>
    </aside>

    <main class="main">
        <div class="topbar">
            <div class="page-title">
                <h2>@yield('title')</h2>
            </div>
            <div>
                <span style="margin-right: 16px;">👑 {{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn-logout">Logout</button>
                </form>
            </div>
        </div>

        <div class="content">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @yield('content')
        </div>
    </main>

    @stack('scripts')
</body>
</html>