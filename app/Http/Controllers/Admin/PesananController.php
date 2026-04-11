<?php
// app/Http/Controllers/Admin/PesananController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');

        $pesanan = Pesanan::with(['pelanggan', 'karyawan', 'paket'])
            ->when($search, function ($query) use ($search) {
                $query->where('order_code', 'like', "%{$search}%")
                      ->orWhereHas('pelanggan', function ($q) use ($search) {
                          $q->where('name', 'like', "%{$search}%");
                      });
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10);

        return view('admin.pesanan.index', compact('pesanan', 'search', 'status'));
    }

    public function show(Pesanan $pesanan)
    {
        $pesanan->load(['pelanggan', 'karyawan', 'paket']);
        $karyawan = User::where('role', 'karyawan')
            ->where('is_active', true)
            ->get();

        return view('admin.pesanan.show', compact('pesanan', 'karyawan'));
    }

    public function updateStatus(Request $request, Pesanan $pesanan)
    {
        $request->validate([
            'status' => 'required|in:pending,dikonfirmasi,dalam_perjalanan,tiba,selesai,dibatalkan',
        ]);

        $data = ['status' => $request->status];

        if ($request->status === 'selesai') {
            $data['selesai_at'] = now();
        }

        if ($request->status === 'dikonfirmasi' && $request->karyawan_id) {
            $data['karyawan_id'] = $request->karyawan_id;
        }

        $pesanan->update($data);

        return back()->with('success', "Status pesanan {$pesanan->order_code} berhasil diperbarui.");
    }
}