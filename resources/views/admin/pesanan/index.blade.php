<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitor Pesanan — WashGo Admin</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        /* body { font-family: 'Segoe UI', sans-serif; background: #f0f4f8; display: flex; min-height: 100vh; }
        .sidebar { width: 240px; min-height: 100vh; background: #1A56A0; color: #fff; position: fixed; top: 0; left: 0; }
        .sidebar-logo { padding: 24px 20px; font-size: 22px; font-weight: 700; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-logo span { font-size: 13px; font-weight: 400; display: block; opacity: 0.7; margin-top: 2px; }
        .sidebar-menu { padding: 16px 0; }
        .menu-item { display: flex; align-items: center; gap: 10px; padding: 12px 20px; font-size: 14px; color: rgba(255,255,255,0.8); text-decoration: none; transition: background 0.2s; }
        .menu-item:hover, .menu-item.active { background: rgba(255,255,255,0.15); color: #fff; }
        .menu-item.active { border-left: 3px solid #fff; }
        .menu-section { font-size: 10px; font-weight: 600; letter-spacing: 1px; text-transform: uppercase; color: rgba(255,255,255,0.4); padding: 16px 20px 6px; }
        .logout-form { padding: 16px 20px; border-top: 1px solid rgba(255,255,255,0.1); position: absolute; bottom: 0; width: 100%; }
        .btn-logout { width: 100%; padding: 10px; background: rgba(255,255,255,0.1); color: #fff; border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; font-size: 13px; cursor: pointer; }

        .main { margin-left: 240px; flex: 1; padding: 28px; }
        .topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
        .topbar h1 { font-size: 20px; font-weight: 600; color: #1a2a3a; }
        .admin-badge { background: #1A56A0; color: #fff; padding: 6px 14px; border-radius: 20px; font-size: 12px; } */

        body { font-family: 'Fredoka One', sans-serif; background: #f0f4f8; display: flex; min-height: 100vh; }

        /* Sidebar */
        .sidebar { width: 180px; min-height: 100vh; background: #1A56A0; color: #ffffff; position: fixed; top: 0; left: 0; }
        .sidebar-logo { cursor: pointer; padding: 34px 20px; font-size: 30px; font-weight: 700; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-logo span { font-size: 13px; font-weight: 400; display: block; opacity: 0.7; margin-top: 2px; }
        .sidebar-menu { padding: 12px 0; }
        .menu-item { display: flex; align-items: center; gap: 10px; padding: 12px 20px; font-size: 14px; color: rgba(255,255,255,0.8); text-decoration: none; transition: background 0.2s; }
        .menu-item:hover, .menu-item.active { background: rgba(255, 255, 255, 0.15); color: #fff; }
        .menu-item.active { border-left: 3px solid #ffffff; }
        .menu-section { font-size: 15px; font-weight: 600; letter-spacing: 1px; text-align: center; text-transform: uppercase; color: rgba(255, 255, 255, 0.8); padding: 16px 20px 6px; }
        .menu-dashboard { background: rgba(255, 255, 255, 0); color: #ffffff; padding: 5px 15px; font-size: 18px; display: flex; margin: auto;}
        .menu-pelanggan { background: rgba(255, 255, 255, 0); color: #ffffff; padding: 5px 15px; font-size: 18px; display: flex; margin: auto;}
        .menu-karyawan { background: rgba(255, 255, 255, 0); color: #ffffff; padding: 5px 15px; font-size: 18px; display: flex; margin: auto; } 
        .menu-paket { background: rgba(255, 255, 255, 0); color: #ffffff; padding: 5px 15px; font-size: 18px; display: flex; margin: auto;}
        .menu-pesanan { background: rgba(255, 255, 255, 0); color: #ffffff; padding: 5px 15px; font-size: 18px; display: flex; margin: auto; }  
        .menu-peta { background: rgba(255, 255, 255, 0); color: #ffffff; padding: 5px 15px; font-size: 18px; display: flex; margin: auto; }

        /* Logout */
        .logout-form { margin-top: auto; padding: 16px 20px; border-top: 1px solid rgba(255,255,255,0.1); position: absolute; bottom: 0; width: 100%; }
        .btn-logout { width: 100%; padding: 10px; background: rgba(255,255,255,0.1); color: #fff; border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; font-size: 13px; cursor: pointer; transition: background 0.2s; }
        .btn-logout:hover { background: rgba(255,255,255,0.2); }

        /* Main */
        .main { margin-left: 180px; flex: 1; padding: 30px; }

        /* Topbar */
        .topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
        .topbar h1 { font-size: 30px; font-weight: 800; color: #072645; }
        .topbar-right { display: flex; align-items: center; gap: 12px; font-size: 13px; color: #666; }
        /* admin profile */
        .admin-profile { background: rgb(255, 255, 255); color: #072645; padding: 10px 15px; font-size: 20px; border-radius: 50%; cursor: pointer; box-shadow: 0 2px 8px rgba(0,0,0,0.05);}
        .notification-bell { background: rgb(255, 255, 255); color: #072645; padding: 10px 15px; font-size: 20px; border-radius: 50%; cursor: pointer; box-shadow: 0 2px 8px rgba(0,0,0,0.05);}


        .filter-bar { display: flex; gap: 8px; margin-bottom: 16px; flex-wrap: wrap; }
        .filter-link { padding: 7px 16px; border-radius: 20px; font-size: 12px; font-weight: 500; text-decoration: none; background: #fff; color: #555; border: 1px solid #ddd; transition: all 0.2s; }
        .filter-link:hover { border-color: #1A56A0; color: #1A56A0; }
        .filter-link.active { background: #1A56A0; color: #fff; border-color: #1A56A0; }
        .filter-orange { }
        .filter-link.f-pending.active   { background: #e65100; border-color: #e65100; }
        .filter-link.f-dikonfirmasi.active { background: #1565c0; border-color: #1565c0; }
        .filter-link.f-perjalanan.active { background: #6a1b9a; border-color: #6a1b9a; }
        .filter-link.f-selesai.active   { background: #2e7d32; border-color: #2e7d32; }
        .filter-link.f-batal.active     { background: #c62828; border-color: #c62828; }

        .card { background: #fff; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); overflow: hidden; }
        .card-header { padding: 16px 20px; border-bottom: 1px solid #f0f0f0; display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; }
        .card-header h2 { font-size: 15px; font-weight: 600; color: #1a2a3a; }
        .search-form { display: flex; gap: 8px; }
        .search-input { padding: 8px 14px; border: 1px solid #ddd; border-radius: 8px; font-size: 13px; outline: none; width: 260px; }
        .search-input:focus { border-color: #1A56A0; }
        .btn-search { padding: 8px 16px; background: #1A56A0; color: #fff; border: none; border-radius: 8px; font-size: 13px; cursor: pointer; }
        .btn-reset { padding: 8px 12px; background: #f0f0f0; color: #555; border: none; border-radius: 8px; font-size: 13px; text-decoration: none; }

        table { width: 100%; border-collapse: collapse; }
        th { padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #888; text-transform: uppercase; letter-spacing: 0.5px; background: #fafafa; border-bottom: 1px solid #f0f0f0; }
        td { padding: 12px 16px; font-size: 13px; color: #333; border-bottom: 1px solid #f9f9f9; vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #fafbff; }

        .badge { display: inline-block; padding: 3px 10px; border-radius: 12px; font-size: 11px; font-weight: 500; }
        .badge-pending        { background: #fff3e0; color: #e65100; }
        .badge-dikonfirmasi   { background: #e3f2fd; color: #1565c0; }
        .badge-dalam_perjalanan { background: #f3e5f5; color: #6a1b9a; }
        .badge-tiba           { background: #e0f2f1; color: #00695c; }
        .badge-selesai        { background: #e8f5e9; color: #2e7d32; }
        .badge-dibatalkan     { background: #ffebee; color: #c62828; }

        .badge-ondemand    { background: #e3f2fd; color: #1565c0; }
        .badge-terjadwal   { background: #f3e5f5; color: #6a1b9a; }

        .btn-detail { padding: 5px 12px; background: #e3f2fd; color: #1565c0; border: none; border-radius: 6px; font-size: 12px; text-decoration: none; }
        .empty-state { text-align: center; padding: 48px; color: #aaa; }
        .empty-state p { font-size: 14px; margin-top: 8px; }
        .alert-success { background: #e8f5e9; color: #2e7d32; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; font-size: 13px; border: 1px solid #c8e6c9; }
        .pagination-wrap { padding: 16px 20px; border-top: 1px solid #f0f0f0; display: flex; justify-content: space-between; align-items: center; font-size: 13px; color: #888; }
    </style>
</head>
<body>
    <div class="sidebar">        
        <a href="{{ route('admin.dashboard') }}" style="text-decoration:none;color:inherit;">
        <div class="sidebar-logo">WashGo <span>Panel Admin</span></div>
        <nav class="sidebar-menu">
            <div class="menu-section">Menu</div>
            <a href="{{ route('admin.dashboard') }}" class="menu-item">
                <i class="fa-solid fa-chart-line menu-dashboard"></i></a>
            <a href="{{ route('admin.pelanggan.index') }}" class="menu-item ">
                <i class="fa-solid fa-users menu-pelanggan"></i></a>
            <a href="{{ route('admin.karyawan.index') }}" class="menu-item">
                <i class="fa-solid fa-user-tie menu-karyawan"></i></a>
            <a href="{{ route('admin.paket.index') }}" class="menu-item">
                <i class="fa-solid fa-inbox menu-paket"></i></a>
            <a href="{{ route('admin.pesanan.index') }}" class="menu-item active">
                <i class="fa-solid fa-receipt menu-pesanan"></i></a>
            <a href="{{ route('admin.peta.index') }}" class="menu-item">
                <i class="fa-solid fa-map-marker-alt menu-peta"></i></a>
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
            <h1>Monitor Pesanan</h1>
            <div class="topbar-right">
                <span>{{ now()->translatedFormat('l, d F Y') }}</span>
                <span class="notification-bell">
                    <i class="fa-solid fa-bell"></i>
                </span>
                <span class="admin-profile">
                    <i class="fa-solid fa-user"></i>
                </span>
            </div>
        </div>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        {{-- Filter Status --}}
        <div class="filter-bar">
            <a href="{{ route('admin.pesanan.index') }}"
               class="filter-link {{ !$status ? 'active' : '' }}">Semua</a>
            <a href="{{ route('admin.pesanan.index', ['status' => 'pending']) }}"
               class="filter-link f-pending {{ $status === 'pending' ? 'active' : '' }}">Menunggu</a>
            <a href="{{ route('admin.pesanan.index', ['status' => 'dikonfirmasi']) }}"
               class="filter-link f-dikonfirmasi {{ $status === 'dikonfirmasi' ? 'active' : '' }}">Dikonfirmasi</a>
            <a href="{{ route('admin.pesanan.index', ['status' => 'dalam_perjalanan']) }}"
               class="filter-link f-perjalanan {{ $status === 'dalam_perjalanan' ? 'active' : '' }}">Dalam Perjalanan</a>
            <a href="{{ route('admin.pesanan.index', ['status' => 'tiba']) }}"
               class="filter-link {{ $status === 'tiba' ? 'active' : '' }}">Tiba</a>
            <a href="{{ route('admin.pesanan.index', ['status' => 'selesai']) }}"
               class="filter-link f-selesai {{ $status === 'selesai' ? 'active' : '' }}">Selesai</a>
            <a href="{{ route('admin.pesanan.index', ['status' => 'dibatalkan']) }}"
               class="filter-link f-batal {{ $status === 'dibatalkan' ? 'active' : '' }}">Dibatalkan</a>
        </div>

        <div class="card">
            <div class="card-header">
                <h2>Daftar Pesanan ({{ $pesanan->total() }})</h2>
                <form action="{{ route('admin.pesanan.index') }}" method="GET" class="search-form">
                    @if($status)
                        <input type="hidden" name="status" value="{{ $status }}">
                    @endif
                    <input type="text" name="search" value="{{ $search }}"
                        placeholder="Cari kode atau nama pelanggan..." class="search-input">
                    <button type="submit" class="btn-search">Cari</button>
                    @if($search)
                        <a href="{{ route('admin.pesanan.index', $status ? ['status' => $status] : []) }}" class="btn-reset">Reset</a>
                    @endif
                </form>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Pelanggan</th>
                        <th>Paket</th>
                        <th>Karyawan</th>
                        <th>Total</th>
                        <th>Tipe</th>
                        <th>Status</th>
                        <th>Waktu</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pesanan as $p)
                    <tr>
                        <td><strong>{{ $p->order_code }}</strong></td>
                        <td>{{ $p->pelanggan->name ?? '-' }}</td>
                        <td>{{ $p->paket->nama ?? '-' }}</td>
                        <td>{{ $p->karyawan->name ?? '-' }}</td>
                        <td>Rp {{ number_format($p->total_harga, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge {{ $p->tipe === 'on_demand' ? 'badge-ondemand' : 'badge-terjadwal' }}">
                                {{ $p->tipe === 'on_demand' ? 'Langsung' : 'Terjadwal' }}
                            </span>
                        </td>
                        <td>
                            <span class="badge badge-{{ $p->status }}">
                                {{ $p->label_status }}
                            </span>
                        </td>
                        <td>{{ $p->created_at->format('d M Y H:i') }}</td>
                        <td>
                            <a href="{{ route('admin.pesanan.show', $p) }}" class="btn-detail">Detail</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="empty-state">
                            <div>🧾</div>
                            <p>{{ $search ? 'Pesanan tidak ditemukan.' : 'Belum ada pesanan masuk.' }}</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            @if($pesanan->hasPages())
            <div class="pagination-wrap">
                <span>Menampilkan {{ $pesanan->firstItem() }}–{{ $pesanan->lastItem() }} dari {{ $pesanan->total() }} pesanan</span>
                {{ $pesanan->appends(['search' => $search, 'status' => $status])->links() }}
            </div>
            @endif
        </div>
    </div>
</body>
</html>