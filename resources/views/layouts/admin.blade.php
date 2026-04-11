<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') — WashGo Admin</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Fredoka One', sans-serif; background: #f0f4f8; display: flex; min-height: 100vh; }
        .sidebar { width: 180px; min-height: 100vh; background: #1A56A0; color: #ffffff; position: fixed; top: 0; left: 0; }
        .sidebar-logo { padding: 34px 20px; font-size: 30px; font-weight: 700; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-logo span { font-size: 13px; font-weight: 400; display: block; opacity: 0.7; margin-top: 2px; }
        .sidebar-menu { padding: 12px 0; }
        .menu-item { display: flex; align-items: center; gap: 10px; padding: 12px 20px; font-size: 14px; color: rgba(255,255,255,0.8); text-decoration: none; transition: background 0.2s; }
        .menu-item:hover, .menu-item.active { background: rgba(255, 255, 255, 0.15); color: #fff; }
        .menu-item.active { border-left: 3px solid #ffffff; }
        .menu-section { font-size: 15px; font-weight: 600; letter-spacing: 1px; text-align: center; text-transform: uppercase; color: rgba(255, 255, 255, 0.8); padding: 16px 20px 6px; }
        .logout-form { margin-top: auto; padding: 16px 20px; border-top: 1px solid rgba(255,255,255,0.1); position: absolute; bottom: 0; width: 100%; }
        .btn-logout { width: 100%; padding: 10px; background: rgba(255,255,255,0.1); color: #fff; border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; font-size: 13px; cursor: pointer; }
        .main { margin-left: 180px; flex: 1; padding: 30px; }
        .topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
        .topbar h1 { font-size: 30px; font-weight: 800; color: #072645; }
        .topbar-right { display: flex; align-items: center; gap: 12px; font-size: 13px; color: #666; }
        .admin-profile, .notification-bell { background: #fff; color: #072645; padding: 10px 15px; font-size: 20px; border-radius: 50%; cursor: pointer; box-shadow: 0 2px 8px rgba(0,0,0,0.05);}
        @stack('styles')
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-logo">
            WashGo
            <span>Panel Admin</span>
        </div>
        <nav class="sidebar-menu">
            <div class="menu-section">Menu</div>
            <a href="{{ route('admin.dashboard') }}" class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-line"></i> Dashboard
            </a>
            <a href="{{ route('admin.pelanggan.index') }}" class="menu-item {{ request()->routeIs('admin.pelanggan.*') ? 'active' : '' }}">
                <i class="fa-solid fa-users"></i> Pelanggan
            </a>
            <a href="{{ route('admin.karyawan.index') }}" class="menu-item {{ request()->routeIs('admin.karyawan.*') ? 'active' : '' }}">
                <i class="fa-solid fa-user-tie"></i> Karyawan
            </a>
            <a href="{{ route('admin.paket.index') }}" class="menu-item {{ request()->routeIs('admin.paket.*') ? 'active' : '' }}">
                <i class="fa-solid fa-inbox"></i> Paket
            </a>
            <a href="{{ route('admin.pesanan.index') }}" class="menu-item {{ request()->routeIs('admin.pesanan.*') ? 'active' : '' }}">
                <i class="fa-solid fa-receipt"></i> Pesanan
            </a>
            <a href="{{ route('admin.peta.index') }}" class="menu-item {{ request()->routeIs('admin.peta.index') ? 'active' : '' }}">
                <i class="fa-solid fa-map-marker-alt"></i> Peta Lokasi
            </a>
        </nav>
        <div class="logout-form">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">Keluar</button>
            </form>
        </div>
    </div>

    <div class="main">
        <div class="topbar">
            <h1>@yield('header', 'Dashboard')</h1>
            <div class="topbar-right">
                <span>{{ now()->translatedFormat('l, d F Y') }}</span>
                <span class="notification-bell"><i class="fa-solid fa-bell"></i></span>
                <span class="admin-profile"><i class="fa-solid fa-user"></i></span>
            </div>
        </div>
        @yield('content')
    </div>
    @stack('scripts')
</body>
</html>