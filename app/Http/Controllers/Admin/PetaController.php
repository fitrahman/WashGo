<?php
// app/Http/Controllers/Admin/PetaController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;

class PetaController extends Controller
{
    public function index()
    {
        // Ambil pesanan yang aktif (belum selesai/dibatalkan)
        $pesanan = Pesanan::with(['pelanggan', 'paket', 'karyawan'])
            ->whereNotIn('status', ['selesai', 'dibatalkan'])
            ->get();

        // Semua pesanan untuk list
        $semuaPesanan = Pesanan::with(['pelanggan', 'paket'])
            ->latest()
            ->take(20)
            ->get();

        $apiKey = env('GOOGLE_MAPS_API_KEY');

        return view('admin.peta.index', compact('pesanan', 'semuaPesanan', 'apiKey'));
    }
}