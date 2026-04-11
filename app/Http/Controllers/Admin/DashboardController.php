<?php
// app/Http/Controllers/Admin/DashboardController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik utama
        $stats = [
            'pesanan_hari_ini' => Pesanan::whereDate('created_at', today())->count(),
            'pendapatan'       => Pesanan::where('status', 'selesai')
                                    ->whereDate('created_at', today())
                                    ->sum('total_harga'),
            'total_pelanggan'  => User::where('role', 'pelanggan')
                                    ->where('is_active', true)
                                    ->count(),
            'total_karyawan'   => User::where('role', 'karyawan')
                                    ->where('is_active', true)
                                    ->count(),
        ];

        // Pesanan terbaru (10 terakhir)
        $pesananTerbaru = Pesanan::with(['pelanggan', 'paket'])
            ->latest()
            ->take(10)
            ->get();

        // Ringkasan per status hari ini
        $statusSummary = Pesanan::whereDate('created_at', today())
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        return view('admin.dashboard', compact(
            'stats', 'pesananTerbaru', 'statusSummary'
        ));
    }
}