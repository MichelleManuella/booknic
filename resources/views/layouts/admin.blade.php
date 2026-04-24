<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - @yield('title')</title>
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
            display: flex;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            background: var(--dark);
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 60;
        }

        .sidebar-logo {
            padding: 28px 24px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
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
            color: rgba(232, 245, 189, 0.6);
            margin-bottom: 4px;
        }

        .nav-item:hover,
        .nav-item.active {
            background: var(--forest);
            color: var(--cream);
        }

        .nav-item svg {
            width: 18px;
            height: 18px;
        }

        /* MAIN CONTENT */
        .main {
            margin-left: 260px;
            flex: 1;
            min-height: 100vh;
            min-width: 0;
            overflow-x: hidden;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            justify-content: flex-end;
            flex-wrap: wrap;
        }

        .topbar-user {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--dark);
            font-size: 14px;
            white-space: nowrap;
        }

        .topbar-user-name {
            font-weight: 600;
        }

        .menu-toggle {
            display: none;
            width: 44px;
            height: 44px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: white;
            color: var(--dark);
            cursor: pointer;
            font-size: 20px;
            line-height: 1;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .menu-toggle:hover {
            background: var(--light);
        }

        .sidebar-backdrop {
            display: none;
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
            min-width: 0;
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
            background: rgba(91, 126, 60, 0.1);
            border: 1px solid var(--forest);
            color: var(--forest);
        }

        .alert-danger {
            background: rgba(196, 69, 69, 0.1);
            border: 1px solid var(--red);
            color: var(--red);
        }

        @media (max-width: 1024px) {
            .menu-toggle {
                display: inline-flex;
            }

            .sidebar {
                position: fixed;
                top: 76px;
                left: 12px;
                right: 12px;
                width: auto;
                min-height: auto;
                max-height: calc(100vh - 92px);
                overflow-y: auto;
                border-radius: 20px;
                box-shadow: 0 24px 60px rgba(42, 61, 30, 0.24);
                transform: translateY(-12px) scale(0.98);
                opacity: 0;
                pointer-events: none;
                transition: transform 0.25s ease, opacity 0.25s ease;
            }

            body.sidebar-open .sidebar {
                transform: translateY(0) scale(1);
                opacity: 1;
                pointer-events: auto;
            }

            .sidebar-nav {
                display: grid;
                grid-template-columns: 1fr;
                gap: 8px;
                padding: 16px 12px 20px;
            }

            .nav-item {
                margin-bottom: 0;
            }

            .sidebar-logo {
                padding: 20px;
            }

            .main {
                margin-left: 0;
            }

            .topbar {
                position: sticky;
                top: 0;
                z-index: 40;
                gap: 12px;
                padding: 14px 20px;
                align-items: center;
                flex-wrap: nowrap;
            }

            .topbar-left {
                flex: 1;
                min-width: 0;
            }

            .topbar-user-name {
                max-width: 150px;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .sidebar-backdrop {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(18, 24, 16, 0.45);
                backdrop-filter: blur(2px);
                opacity: 0;
                pointer-events: none;
                transition: opacity 0.25s ease;
                z-index: 50;
            }

            body.sidebar-open .sidebar-backdrop {
                opacity: 1;
                pointer-events: auto;
            }

            .content {
                padding: 20px;
            }
        }

        @media (max-width: 640px) {
            .topbar {
                padding: 12px 16px;
            }

            .page-title h2 {
                font-size: 18px;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .topbar-user-name {
                display: none;
            }

            .topbar-actions {
                gap: 12px;
            }

            .sidebar {
                top: 68px;
                left: 10px;
                right: 10px;
                max-height: calc(100vh - 84px);
            }

            .content {
                padding: 20px;
            }
        }
    </style>
    @stack('styles')
</head>

<body>
    <div class="sidebar-backdrop" id="sidebarBackdrop" aria-hidden="true"></div>
    <aside class="sidebar" id="adminSidebar">
        <div class="sidebar-logo">
            <div class="logo-text">📚 Admin Panel</div>
        </div>
        <nav class="sidebar-nav">
            <a href="{{ route('admin.dashboard') }}"
                class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                🏠 Dashboard
            </a>
            <a href="{{ route('admin.kategori.index') }}"
                class="nav-item {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                📂 Kategori Buku
            </a>
            <a href="{{ route('admin.buku.index') }}"
                class="nav-item {{ request()->routeIs('admin.buku.*') ? 'active' : '' }}">
                📖 Data Buku
            </a>
            <a href="{{ route('admin.anggota.index') }}"
                class="nav-item {{ request()->routeIs('admin.anggota.*') ? 'active' : '' }}">
                👥 Kelola Anggota
            </a>
            <a href="{{ route('admin.peminjaman.index') }}"
                class="nav-item {{ request()->routeIs('admin.peminjaman.*') ? 'active' : '' }}">
                📋 Kelola Peminjaman
            </a>
            <a href="{{ route('admin.pengembalian.index') }}"
                class="nav-item {{ request()->routeIs('admin.pengembalian.*') ? 'active' : '' }}">
                🔄 Kelola Pengembalian
            </a>
            <a href="{{ route('admin.riwayat.index') }}"
                class="nav-item {{ request()->routeIs('admin.riwayat.*') ? 'active' : '' }}">
                📊 Riwayat Peminjaman
            </a>

        </nav>
    </aside>

    <main class="main">
        <div class="topbar">
            <div class="topbar-left">
                <button type="button" class="menu-toggle" id="menuToggle" aria-label="Buka menu"
                    aria-controls="adminSidebar" aria-expanded="false">☰</button>
                <div class="page-title">
                    <h2>@yield('title')</h2>
                </div>
            </div>
            <div class="topbar-actions">
                <span class="topbar-user"><span>👑</span><span
                        class="topbar-user-name">{{ auth()->user()->name }}</span></span>
                <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn-logout">Logout</button>
                </form>
            </div>
        </div>

        <div class="content">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @yield('content')
        </div>
    </main>

    @include('partials.sweetalert')
    <script>
        (function() {
            const menuToggle = document.getElementById('menuToggle');
            const sidebar = document.getElementById('adminSidebar');
            const sidebarBackdrop = document.getElementById('sidebarBackdrop');
            const sidebarLinks = document.querySelectorAll('.sidebar .nav-item');

            if (!menuToggle || !sidebar || !sidebarBackdrop) {
                return;
            }

            function setSidebarOpen(isOpen) {
                document.body.classList.toggle('sidebar-open', isOpen);
                menuToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            }

            menuToggle.addEventListener('click', function() {
                const isOpen = document.body.classList.contains('sidebar-open');
                setSidebarOpen(!isOpen);
            });

            sidebarBackdrop.addEventListener('click', function() {
                setSidebarOpen(false);
            });

            sidebarLinks.forEach(function(link) {
                link.addEventListener('click', function() {
                    if (window.innerWidth <= 1024) {
                        setSidebarOpen(false);
                    }
                });
            });

            window.addEventListener('keydown', function(event) {
                if (event.key === 'Escape') {
                    setSidebarOpen(false);
                }
            });

            window.addEventListener('resize', function() {
                if (window.innerWidth > 1024) {
                    setSidebarOpen(false);
                }
            });
        })();
    </script>
    @stack('scripts')
</body>

</html>
