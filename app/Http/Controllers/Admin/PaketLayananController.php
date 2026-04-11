<?php
// app/Http/Controllers/Admin/PaketLayananController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaketLayanan;
use Illuminate\Http\Request;

class PaketLayananController extends Controller
{
    public function index()
    {
        $paket = PaketLayanan::latest()->paginate(10);
        return view('admin.paket.index', compact('paket'));
    }

    public function create()
    {
        return view('admin.paket.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'           => 'required|string|max:255',
            'tipe_kendaraan' => 'required|in:motor,mobil,keduanya',
            'harga'          => 'required|numeric|min:0',
            'durasi_menit'   => 'required|integer|min:1',
            'deskripsi'      => 'nullable|string',
        ], [
            'nama.required'           => 'Nama paket wajib diisi.',
            'tipe_kendaraan.required' => 'Tipe kendaraan wajib dipilih.',
            'harga.required'          => 'Harga wajib diisi.',
            'harga.numeric'           => 'Harga harus berupa angka.',
            'durasi_menit.required'   => 'Durasi wajib diisi.',
            'durasi_menit.integer'    => 'Durasi harus berupa angka.',
        ]);

        PaketLayanan::create([
            'nama'           => $request->nama,
            'tipe_kendaraan' => $request->tipe_kendaraan,
            'harga'          => $request->harga,
            'durasi_menit'   => $request->durasi_menit,
            'deskripsi'      => $request->deskripsi,
            'is_active'      => true,
        ]);

        return redirect()->route('admin.paket.index')
            ->with('success', "Paket {$request->nama} berhasil ditambahkan.");
    }

    public function edit(PaketLayanan $paket)
    {
        return view('admin.paket.edit', compact('paket'));
    }

    public function update(Request $request, PaketLayanan $paket)
    {
        $request->validate([
            'nama'           => 'required|string|max:255',
            'tipe_kendaraan' => 'required|in:motor,mobil,keduanya',
            'harga'          => 'required|numeric|min:0',
            'durasi_menit'   => 'required|integer|min:1',
            'deskripsi'      => 'nullable|string',
        ]);

        $paket->update([
            'nama'           => $request->nama,
            'tipe_kendaraan' => $request->tipe_kendaraan,
            'harga'          => $request->harga,
            'durasi_menit'   => $request->durasi_menit,
            'deskripsi'      => $request->deskripsi,
        ]);

        return redirect()->route('admin.paket.index')
            ->with('success', "Paket {$paket->nama} berhasil diperbarui.");
    }

    public function toggleStatus(PaketLayanan $paket)
    {
        $paket->update(['is_active' => !$paket->is_active]);
        $status = $paket->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Paket {$paket->nama} berhasil {$status}.");
    }

    public function destroy(PaketLayanan $paket)
    {
        $nama = $paket->nama;
        $paket->delete();

        return redirect()->route('admin.paket.index')
            ->with('success', "Paket {$nama} berhasil dihapus.");
    }
}