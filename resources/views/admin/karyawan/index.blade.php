<!DOCTYPE html>
<html lang="id">
<head>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Karyawan — WashGo Admin</title>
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
        
        .card { background: #fff; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); overflow: hidden; }
        .card-header { padding: 16px 20px; border-bottom: 1px solid #f0f0f0; display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; }
        .card-header h2 { font-size: 15px; font-weight: 600; color: #1a2a3a; }
        .card-header-right { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }

        .search-form { display: flex; gap: 8px; }
        .search-input { padding: 8px 14px; border: 1px solid #ddd; border-radius: 8px; font-size: 13px; outline: none; width: 220px; }
        .search-input:focus { border-color: #1A56A0; }
        .btn-search { padding: 8px 16px; background: #1A56A0; color: #fff; border: none; border-radius: 8px; font-size: 13px; cursor: pointer; }
        .btn-reset { padding: 8px 12px; background: #f0f0f0; color: #555; border: none; border-radius: 8px; font-size: 13px; text-decoration: none; }
        .btn-tambah { padding: 8px 16px; background: #0F7B6C; color: #fff; border: none; border-radius: 8px; font-size: 13px; text-decoration: none; white-space: nowrap; }

        table { width: 100%; border-collapse: collapse; }
        th { padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #888; text-transform: uppercase; letter-spacing: 0.5px; background: #fafafa; border-bottom: 1px solid #f0f0f0; }
        td { padding: 12px 16px; font-size: 13px; color: #333; border-bottom: 1px solid #f9f9f9; vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #fafbff; }

        .avatar { width: 36px; height: 36px; border-radius: 50%; background: #0F7B6C; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 13px; }
        .user-info { display: flex; align-items: center; gap: 10px; }
        .user-name { font-weight: 500; color: #1a2a3a; }
        .user-email { font-size: 11px; color: #888; }

        .badge { display: inline-block; padding: 3px 10px; border-radius: 12px; font-size: 11px; font-weight: 500; }
        .badge-active   { background: #e8f5e9; color: #2e7d32; }
        .badge-inactive { background: #ffebee; color: #c62828; }

        .actions { display: flex; gap: 6px; flex-wrap: wrap; }
        .btn-edit { padding: 5px 12px; background: #fff8e1; color: #f57f17; border: none; border-radius: 6px; font-size: 12px; text-decoration: none; }
        .btn-toggle-on  { padding: 5px 12px; background: #ffebee; color: #c62828; border: none; border-radius: 6px; font-size: 12px; cursor: pointer; }
        .btn-toggle-off { padding: 5px 12px; background: #e8f5e9; color: #2e7d32; border: none; border-radius: 6px; font-size: 12px; cursor: pointer; }
        .btn-hapus { padding: 5px 12px; background: #ffebee; color: #c62828; border: none; border-radius: 6px; font-size: 12px; cursor: pointer; }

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
            <a href="{{ route('admin.dashboard') }}" class="menu-item ">
                <i class="fa-solid fa-chart-line menu-dashboard"></i></a>
            <a href="{{ route('admin.pelanggan.index') }}" class="menu-item">
                <i class="fa-solid fa-users menu-pelanggan"></i></a>
            <a href="{{ route('admin.karyawan.index') }}" class="menu-item active">
                <i class="fa-solid fa-user-tie menu-karyawan"></i></a>
            <a href="{{ route('admin.paket.index') }}" class="menu-item">
                <i class="fa-solid fa-inbox menu-paket"></i></a>
            <a href="{{ route('admin.pesanan.index') }}" class="menu-item">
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
            <h1>Kelola Karyawan</h1>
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

        <div class="card">
            <div class="card-header">
                <h2>Daftar Karyawan ({{ $karyawan->total() }})</h2>
                <div class="card-header-right">
                    <form action="{{ route('admin.karyawan.index') }}" method="GET" class="search-form">
                        <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, email, HP..." class="search-input">
                        <button type="submit" class="btn-search">Cari</button>
                        @if($search)
                            <a href="{{ route('admin.karyawan.index') }}" class="btn-reset">Reset</a>
                        @endif
                    </form>
                    <a href="{{ route('admin.karyawan.create') }}" class="btn-tambah">+ Tambah Karyawan</a>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Karyawan</th>
                        <th>No. HP</th>
                        <th>Status</th>
                        <th>Bergabung</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($karyawan as $index => $user)
                    <tr>
                        <td>{{ $karyawan->firstItem() + $index }}</td>
                        <td>
                            <div class="user-info">
                                <div class="avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                                <div>
                                    <div class="user-name">{{ $user->name }}</div>
                                    <div class="user-email">{{ $user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $user->phone ?? '-' }}</td>
                        <td>
                            <span class="badge {{ $user->is_active ? 'badge-active' : 'badge-inactive' }}">
                                {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td>{{ $user->created_at->format('d M Y') }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.karyawan.edit', $user) }}" class="btn-edit">Edit</a>
                                <form action="{{ route('admin.karyawan.toggle', $user) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="{{ $user->is_active ? 'btn-toggle-on' : 'btn-toggle-off' }}"
                                        onclick="return confirm('{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }} akun {{ $user->name }}?')">
                                        {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                                <form action="{{ route('admin.karyawan.destroy', $user) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-hapus"
                                        onclick="return confirm('Hapus karyawan {{ $user->name }}? Tindakan ini tidak bisa dibatalkan!')">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="empty-state">
                            <div>🧹</div>
                            <p>{{ $search ? 'Karyawan tidak ditemukan.' : 'Belum ada karyawan terdaftar.' }}</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            @if($karyawan->hasPages())
            <div class="pagination-wrap">
                <span>Menampilkan {{ $karyawan->firstItem() }}–{{ $karyawan->lastItem() }} dari {{ $karyawan->total() }} karyawan</span>
                {{ $karyawan->appends(['search' => $search])->links() }}
            </div>
            @endif
        </div>
    </div>
</body>
</html>