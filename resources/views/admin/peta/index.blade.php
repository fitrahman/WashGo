<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peta Lokasi — WashGo Admin</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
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

        .content-grid { display: grid; grid-template-columns: 1fr 320px; gap: 16px; flex: 1; }

        /* Peta */
        .map-card { background: #fff; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); overflow: hidden; }
        .map-header { padding: 14px 20px; border-bottom: 1px solid #f0f0f0; display: flex; justify-content: space-between; align-items: center; }
        .map-header h2 { font-size: 14px; font-weight: 600; color: #1a2a3a; }
        .map-count { font-size: 12px; color: #888; }
        #map { width: 100%; height: 520px; }

        /* List pesanan */
        .list-card { background: #fff; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); overflow: hidden; display: flex; flex-direction: column; }
        .list-header { padding: 14px 20px; border-bottom: 1px solid #f0f0f0; }
        .list-header h2 { font-size: 14px; font-weight: 600; color: #1a2a3a; }
        .list-body { overflow-y: auto; flex: 1; max-height: 520px; }
        .pesanan-item { padding: 14px 16px; border-bottom: 1px solid #f9f9f9; cursor: pointer; transition: background 0.15s; }
        .pesanan-item:hover { background: #f0f7ff; }
        .pesanan-item:last-child { border-bottom: none; }
        .pesanan-item.active { background: #e3f2fd; border-left: 3px solid #1A56A0; }
        .pi-code { font-size: 12px; font-weight: 600; color: #1A56A0; }
        .pi-name { font-size: 13px; font-weight: 500; color: #1a2a3a; margin-top: 2px; }
        .pi-paket { font-size: 11px; color: #888; margin-top: 2px; }
        .pi-footer { display: flex; justify-content: space-between; align-items: center; margin-top: 6px; }
        .pi-harga { font-size: 12px; font-weight: 500; color: #333; }

        .badge { display: inline-block; padding: 2px 8px; border-radius: 10px; font-size: 10px; font-weight: 500; }
        .badge-pending        { background: #fff3e0; color: #e65100; }
        .badge-dikonfirmasi   { background: #e3f2fd; color: #1565c0; }
        .badge-dalam_perjalanan { background: #f3e5f5; color: #6a1b9a; }
        .badge-tiba           { background: #e0f2f1; color: #00695c; }
        .badge-selesai        { background: #e8f5e9; color: #2e7d32; }
        .badge-dibatalkan     { background: #ffebee; color: #c62828; }

        .legend { display: flex; gap: 16px; padding: 10px 20px; border-top: 1px solid #f0f0f0; flex-wrap: wrap; }
        .legend-item { display: flex; align-items: center; gap: 6px; font-size: 11px; color: #555; }
        .legend-dot { width: 12px; height: 12px; border-radius: 50%; }

        .empty-list { text-align: center; padding: 40px 20px; color: #aaa; font-size: 13px; }

        /* Info window custom */
        .iw-title { font-weight: 600; font-size: 13px; color: #1a2a3a; margin-bottom: 4px; }
        .iw-row { font-size: 12px; color: #555; margin-bottom: 2px; }
        .iw-link { font-size: 12px; color: #1A56A0; text-decoration: none; display: inline-block; margin-top: 6px; }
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
            <a href="{{ route('admin.paket.index') }}" class="menu-item">
                <i class="fa-solid fa-inbox menu-paket"></i></a>
            <a href="{{ route('admin.pesanan.index') }}" class="menu-item">
                <i class="fa-solid fa-receipt menu-pesanan"></i></a>
            <a href="{{ route('admin.peta.index') }}" class="menu-item active">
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
            <h1>Peta Lokasi Pesanan</h1>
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

        <div class="content-grid">
            {{-- Peta --}}
            <div class="map-card">
                <div class="map-header">
                    <h2>Lokasi Pesanan Aktif</h2>
                    <span class="map-count">{{ $pesanan->count() }} pesanan aktif</span>
                </div>
                <div id="map"></div>
                <div class="legend">
                    <div class="legend-item">
                        <div class="legend-dot" style="background:#e65100;"></div> Menunggu
                    </div>
                    <div class="legend-item">
                        <div class="legend-dot" style="background:#1565c0;"></div> Dikonfirmasi
                    </div>
                    <div class="legend-item">
                        <div class="legend-dot" style="background:#6a1b9a;"></div> Dalam Perjalanan
                    </div>
                    <div class="legend-item">
                        <div class="legend-dot" style="background:#00695c;"></div> Tiba
                    </div>
                </div>
            </div>

            {{-- List Pesanan --}}
            <div class="list-card">
                <div class="list-header">
                    <h2>Pesanan Terbaru (20)</h2>
                </div>
                <div class="list-body">
                    @forelse($semuaPesanan as $p)
                    <div class="pesanan-item"
                         id="item-{{ $p->id }}"
                         onclick="focusMarker({{ $p->latitude }}, {{ $p->longitude }}, {{ $p->id }})">
                        <div class="pi-code">{{ $p->order_code }}</div>
                        <div class="pi-name">{{ $p->pelanggan->name ?? '-' }}</div>
                        <div class="pi-paket">{{ $p->paket->nama ?? '-' }}</div>
                        <div class="pi-footer">
                            <span class="pi-harga">Rp {{ number_format($p->total_harga, 0, ',', '.') }}</span>
                            <span class="badge badge-{{ $p->status }}">{{ $p->label_status }}</span>
                        </div>
                    </div>
                    @empty
                    <div class="empty-list">Belum ada pesanan</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- Data pesanan untuk JavaScript --}}
    <script>
        const pesananData = {!! $pesanan->map(function($p) {
        return [
            'id'        => $p->id,
            'code'      => $p->order_code,
            'pelanggan' => $p->pelanggan->name ?? '-',
            'paket'     => $p->paket->nama ?? '-',
            'karyawan'  => optional($p->karyawan)->name ?? 'Belum diassign',
            'harga'     => number_format($p->total_harga, 0, ',', '.'),
            'status'    => $p->status,
            'label'     => $p->label_status,
            'alamat'    => $p->alamat,
            'lat'       => (float) $p->latitude,
            'lng'       => (float) $p->longitude,
            'url'       => route('admin.pesanan.show', $p->id),
        ];
    })->toJson() !!};

        const markerColors = {
            'pending':          '#e65100',
            'dikonfirmasi':     '#1565c0',
            'dalam_perjalanan': '#6a1b9a',
            'tiba':             '#00695c',
            'selesai':          '#2e7d32',
            'dibatalkan':       '#c62828',
        };

        let map;
        let markers = {};
        let infoWindow;
        let activeItem = null;

        function initMap() {

            function getMarkerIcon(status) {
                const colors = {
                    'pending':          '#e65100',
                    'dikonfirmasi':     '#1565c0',
                    'dalam_perjalanan': '#6a1b9a',
                    'tiba':             '#00695c',
                    'selesai':          '#2e7d32',
                    'dibatalkan':       '#c62828',
                };

                const icons = {
                    'pending':          'fa-clock',
                    'dikonfirmasi':     'fa-check',
                    'dalam_perjalanan': 'fa-motorcycle',
                    'tiba':             'fa-location-dot',
                    'selesai':          'fa-circle-check',
                    'dibatalkan':       'fa-circle-xmark',
                };

                const color = colors[status] || '#888';
                const icon  = icons[status]  || 'fa-circle';

                return {
                    url: 'data:image/svg+xml;charset=UTF-8,' + encodeURIComponent(`
                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="50" viewBox="0 0 40 50">
                            <path d="M20 0C9 0 0 9 0 20c0 14 20 30 20 30s20-16 20-30C40 9 31 0 20 0z"
                                fill="${color}" stroke="white" stroke-width="2"/>
                            <circle cx="20" cy="20" r="12" fill="white"/>
                        </svg>
                    `),
                    scaledSize: new google.maps.Size(40, 50),
                    anchor: new google.maps.Point(20, 50),
                };
            }

            // Default center: Indonesia
            const center = pesananData.length > 0
                ? { lat: pesananData[0].lat, lng: pesananData[0].lng }
                : { lat: -2.5, lng: 118.0 };

            map = new google.maps.Map(document.getElementById('map'), {
                zoom: pesananData.length > 0 ? 14 : 5,
                center: center,
                mapTypeControl: false,
                streetViewControl: false,
                fullscreenControl: true,
            });

            infoWindow = new google.maps.InfoWindow();

            // Buat marker untuk setiap pesanan
            pesananData.forEach(function(p) {
                const marker = new google.maps.Marker({
                    position: { lat: p.lat, lng: p.lng },
                    map: map,
                    title: p.code,
                    icon: getMarkerIcon(p.status),
                    animation: google.maps.Animation.DROP, 
                });

                marker.addListener('click', function() {
                    showInfo(marker, p);
                });

                markers[p.id] = marker;
            });

            // Fit bounds jika ada marker
            if (pesananData.length > 1) {
                const bounds = new google.maps.LatLngBounds();
                pesananData.forEach(p => bounds.extend({ lat: p.lat, lng: p.lng }));
                map.fitBounds(bounds);
            }
        }
        
        function showInfo(marker, p) {
            const content = `
                <div style="font-family:Segoe UI,sans-serif;min-width:200px;">
                    <div class="iw-title" style="font-weight:600;font-size:13px;margin-bottom:6px;">${p.code}</div>
                    <div class="iw-row" style="font-size:12px;color:#555;margin-bottom:2px;">👤 ${p.pelanggan}</div>
                    <div class="iw-row" style="font-size:12px;color:#555;margin-bottom:2px;">📦 ${p.paket}</div>
                    <div class="iw-row" style="font-size:12px;color:#555;margin-bottom:2px;">🧹 ${p.karyawan}</div>
                    <div class="iw-row" style="font-size:12px;color:#555;margin-bottom:2px;">📍 ${p.alamat}</div>
                    <div class="iw-row" style="font-size:12px;color:#555;margin-bottom:6px;">💰 Rp ${p.harga}</div>
                    <a href="${p.url}" style="font-size:12px;color:#1A56A0;text-decoration:none;">
                        Lihat Detail →
                    </a>
                </div>
            `;
            infoWindow.setContent(content);
            infoWindow.open(map, marker);
        }

        function focusMarker(lat, lng, id) {
            // Hapus active sebelumnya
            if (activeItem) {
                document.getElementById('item-' + activeItem)?.classList.remove('active');
            }

            // Set active baru
            activeItem = id;
            document.getElementById('item-' + id)?.classList.add('active');

            // Pan ke marker
            map.panTo({ lat: lat, lng: lng });
            map.setZoom(16);

            // Buka info window jika ada marker
            if (markers[id]) {
                const p = pesananData.find(p => p.id === id);
                if (p) showInfo(markers[id], p);
            }
        }
    </script>

    {{-- Load Google Maps API --}}
    <script src="https://maps.googleapis.com/maps/api/js?key={{ $apiKey }}&callback=initMap" async defer></script>
</body>
</html>