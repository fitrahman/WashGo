<!DOCTYPE html>
<html lang="id">
<head>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Paket — WashGo Admin</title>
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
        .topbar-left { display: flex; align-items: center; gap: 12px; }
        .topbar h1 { font-size: 20px; font-weight: 600; color: #1a2a3a; }
        .btn-back { padding: 8px 16px; background: #f0f0f0; color: #333; border-radius: 8px; text-decoration: none; font-size: 13px; }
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
        .topbar-left { display: flex; align-items: center; gap: 12px; }
        .topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
        .topbar h1 { font-size: 30px; font-weight: 800; color: #072645; }
        .topbar-right { display: flex; align-items: center; gap: 12px; font-size: 13px; color: #666; }
        /* admin profile */
        .admin-profile { background: rgb(255, 255, 255); color: #072645; padding: 10px 15px; font-size: 20px; border-radius: 50%; cursor: pointer; box-shadow: 0 2px 8px rgba(0,0,0,0.05);}
        .notification-bell { background: rgb(255, 255, 255); color: #072645; padding: 10px 15px; font-size: 20px; border-radius: 50%; cursor: pointer; box-shadow: 0 2px 8px rgba(0,0,0,0.05);}
        .btn-back { padding: 8px 16px; background: #f0f0f0; color: #333; border-radius: 8px; text-decoration: none; font-size: 13px; }


        .card { background: #fff; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); padding: 24px; max-width: 1000px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; font-size: 13px; font-weight: 500; color: #444; margin-bottom: 6px; }
        input[type="text"], input[type="number"], select, textarea {
            width: 100%; padding: 10px 14px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; outline: none; transition: border-color 0.2s; font-family: inherit;
        }
        input:focus, select:focus, textarea:focus { border-color: #1A56A0; }
        textarea { resize: vertical; min-height: 80px; }
        .input-error { border-color: #e74c3c !important; }
        .error-msg { font-size: 12px; color: #e74c3c; margin-top: 4px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .form-hint { font-size: 11px; color: #aaa; margin-top: 4px; }
        .form-actions { display: flex; gap: 12px; margin-top: 24px; }
        .btn-simpan { padding: 10px 24px; background: #0F7B6C; color: #fff; border: none; border-radius: 8px; font-size: 14px; font-weight: 500; cursor: pointer; }
        .btn-simpan:hover { background: #085041; }
        .btn-batal { padding: 10px 20px; background: #f0f0f0; color: #555; border: none; border-radius: 8px; font-size: 14px; text-decoration: none; }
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
            <a href="{{ route('admin.pelanggan.index') }}" class="menu-item">
                <i class="fa-solid fa-users menu-pelanggan"></i></a>
            <a href="{{ route('admin.karyawan.index') }}" class="menu-item">
                <i class="fa-solid fa-user-tie menu-karyawan"></i></a>
            <a href="{{ route('admin.paket.index') }}" class="menu-item active">
                <i class="fa-solid fa-inbox menu-paket"></i></a>
            <a href="{{ route('admin.pesanan.index') }}" class="menu-item ">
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
            <div class="topbar-left">
                <a href="{{ route('admin.paket.index') }}" class="btn-back">← Kembali</a>
                <h1>Tambah Paket Layanan</h1>
            </div>
            <div class="topbar-right">
                <span>{{ now()->translatedFormat('l, d F Y') }}</span>
                <span class="notification-bell">
                    <i class="fa-solid fa-bell"></i>
                </span>
            </div>       
        </div>

        <div class="card">
            <form action="{{ route('admin.paket.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="nama">Nama Paket</label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama') }}"
                        placeholder="Contoh: Cuci Motor Reguler"
                        class="{{ $errors->has('nama') ? 'input-error' : '' }}">
                    @error('nama')<p class="error-msg">{{ $message }}</p>@enderror
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="tipe_kendaraan">Tipe Kendaraan</label>
                        <select id="tipe_kendaraan" name="tipe_kendaraan"
                            class="{{ $errors->has('tipe_kendaraan') ? 'input-error' : '' }}">
                            <option value="">-- Pilih tipe --</option>
                            <option value="motor" {{ old('tipe_kendaraan') === 'motor' ? 'selected' : '' }}>Motor</option>
                            <option value="mobil" {{ old('tipe_kendaraan') === 'mobil' ? 'selected' : '' }}>Mobil</option>
                            <option value="keduanya" {{ old('tipe_kendaraan') === 'keduanya' ? 'selected' : '' }}>Motor & Mobil</option>
                        </select>
                        @error('tipe_kendaraan')<p class="error-msg">{{ $message }}</p>@enderror
                    </div>

                    <div class="form-group">
                        <label for="durasi_menit">Durasi (menit)</label>
                        <input type="number" id="durasi_menit" name="durasi_menit"
                            value="{{ old('durasi_menit', 30) }}" min="1"
                            class="{{ $errors->has('durasi_menit') ? 'input-error' : '' }}">
                        @error('durasi_menit')<p class="error-msg">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="harga">Harga (Rp)</label>
                    <input type="number" id="harga" name="harga"
                        value="{{ old('harga') }}" min="0" placeholder="Contoh: 25000"
                        class="{{ $errors->has('harga') ? 'input-error' : '' }}">
                    @error('harga')<p class="error-msg">{{ $message }}</p>@enderror
                    <p class="form-hint">Masukkan harga dalam Rupiah tanpa titik atau koma.</p>
                </div>

                <div class="form-group">
                    <label for="deskripsi">Deskripsi <span style="color:#aaa;font-weight:400;">(opsional)</span></label>
                    <textarea id="deskripsi" name="deskripsi"
                        placeholder="Contoh: Termasuk cuci bodi, lap kering, dan semir ban">{{ old('deskripsi') }}</textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-simpan">Simpan Paket</button>
                    <a href="{{ route('admin.paket.index') }}" class="btn-batal">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>