<?php
// app/Http/Controllers/Admin/PelangganController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    // Tampilkan daftar pelanggan
    public function index(Request $request)
    {
        $search = $request->get('search');

        $pelanggan = User::where('role', 'pelanggan')
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10);

        return view('admin.pelanggan.index', compact('pelanggan', 'search'));
    }

    // Detail pelanggan
    public function show(User $user)
    {
        if ($user->role !== 'pelanggan') {
            abort(404);
        }

        $pesanan = $user->pesananSebagaiPelanggan()
            ->with('paket')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.pelanggan.show', compact('user', 'pesanan'));
    }

    // Nonaktifkan / aktifkan pelanggan
    public function toggleStatus(User $user)
    {
        if ($user->role !== 'pelanggan') {
            abort(404);
        }

        $user->update(['is_active' => !$user->is_active]);

        $status = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Akun {$user->name} berhasil {$status}.");
    }
}