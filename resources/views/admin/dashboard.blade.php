@extends('layouts.admin')

@section('title', 'Dashboard')
@section('header', 'Dashboard')

@push('styles')
<style>
    /* Stat cards */
    .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 24px; }
    .stat-card { background: #fff; border-radius: 12px; padding: 20px; border-left: 4px solid; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
    .stat-card.blue   { border-color: #1A56A0; }
    .stat-card.green  { border-color: #0F7B6C; }
    .stat-card.purple { border-color: #5B4DB8; }
    .stat-card.amber  { border-color: #854F0B; }
    .stat-label { font-size: 12px; color: #888; margin-bottom: 8px; font-weight: 500; text-transform: uppercase; }
    .stat-value { font-size: 28px; font-weight: 700; color: #1a2a3a; }
    .stat-sub { font-size: 11px; color: #aaa; margin-top: 4px; }

    /* Status Pills & Table Styles */
    .status-row { display: flex; gap: 10px; margin-bottom: 24px; flex-wrap: wrap; }
    .status-pill { padding: 6px 14px; border-radius: 20px; font-size: 12px; font-weight: 500; }
    .pill-orange { background: #fff3e0; color: #e65100; }
    .pill-blue   { background: #e3f2fd; color: #1565c0; }
    .pill-purple { background: #f3e5f5; color: #6a1b9a; }
    .pill-teal   { background: #e0f2f1; color: #00695c; }
    .pill-green  { background: #e8f5e9; color: #2e7d32; }
    .pill-red    { background: #ffebee; color: #c62828; }

    .card { background: #fff; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); overflow: hidden; }
    .card-header { padding: 16px 20px; border-bottom: 1px solid #f0f0f0; display: flex; justify-content: space-between; align-items: center; }
    .card-header h2 { font-size: 15px; font-weight: 600; color: #1a2a3a; }
    .btn-sm { padding: 6px 14px; border-radius: 6px; font-size: 12px; text-decoration: none; background: #1A56A0; color: #fff; }
    table { width: 100%; border-collapse: collapse; }
    th { padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #888; text-transform: uppercase; background: #fafafa; border-bottom: 1px solid #f0f0f0; }
    td { padding: 12px 16px; font-size: 13px; color: #333; border-bottom: 1px solid #f9f9f9; }
    .badge { display: inline-block; padding: 3px 10px; border-radius: 12px; font-size: 11px; font-weight: 500; }
    .badge-orange { background: #fff3e0; color: #e65100; }
    .badge-blue   { background: #e3f2fd; color: #1565c0; }
    .badge-purple { background: #f3e5f5; color: #6a1b9a; }
    .badge-teal   { background: #e0f2f1; color: #00695c; }
    .badge-green  { background: #e8f5e9; color: #2e7d32; }
    .badge-red    { background: #ffebee; color: #c62828; }
</style>
@endpush

@section('content')
    {{-- Stat Cards --}}
    <div class="stats-grid">
        <div class="stat-card blue">
            <div class="stat-label">Pesanan Hari Ini</div>
            <div class="stat-value">{{ $stats['pesanan_hari_ini'] }}</div>
        </div>
        <div class="stat-card green">
            <div class="stat-label">Pendapatan Hari Ini</div>
            <div class="stat-value">Rp {{ number_format($stats['pendapatan'], 0, ',', '.') }}</div>
        </div>
        <div class="stat-card purple">
            <div class="stat-label">Total Pelanggan</div>
            <div class="stat-value">{{ $stats['total_pelanggan'] }}</div>
        </div>
        <div class="stat-card amber">
            <div class="stat-label">Total Karyawan</div>
            <div class="stat-value">{{ $stats['total_karyawan'] }}</div>
        </div>
    </div>

    {{-- Status Summary --}}
    @if(count($statusSummary) > 0)
    <div class="status-row">
        @foreach($statusSummary as $status => $total)
            @php
                $colors = ['pending' => 'orange', 'dikonfirmasi' => 'blue', 'dalam_perjalanan' => 'purple', 'tiba' => 'teal', 'selesai' => 'green', 'dibatalkan' => 'red'];
                $labels = ['pending' => 'Menunggu', 'dikonfirmasi' => 'Dikonfirmasi', 'dalam_perjalanan' => 'Dalam Perjalanan', 'tiba' => 'Tiba di Lokasi', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'];
            @endphp
            <span class="status-pill pill-{{ $colors[$status] ?? 'gray' }}">
                {{ $labels[$status] ?? $status }}: {{ $total }}
            </span>
        @endforeach
    </div>
    @endif

    {{-- Tabel Pesanan Terbaru --}}
    <div class="card">
        <div class="card-header">
            <h2>Pesanan Terbaru</h2>
            <a href="{{ route('admin.pesanan.index') }}" class="btn-sm">Lihat Semua</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Pelanggan</th>
                    <th>Status</th>
                    <th>Waktu</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pesananTerbaru as $pesanan)
                <tr>
                    <td><strong>{{ $pesanan->order_code }}</strong></td>
                    <td>{{ $pesanan->pelanggan->name ?? '-' }}</td>
                    <td><span class="badge badge-{{ $pesanan->badge_color }}">{{ $pesanan->label_status }}</span></td>
                    <td>{{ $pesanan->created_at->diffForHumans() }}</td>
                </tr>
                @empty
                <tr><td colspan="4" style="text-align:center; padding: 20px; color: #aaa;">Belum ada pesanan</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection