<?php
// app/Http/Controllers/Admin/KaryawanController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class KaryawanController extends Controller
{
    // Tampilkan daftar karyawan
    public function index(Request $request)
    {
        $search = $request->get('search');

        $karyawan = User::where('role', 'karyawan')
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10);

        return view('admin.karyawan.index', compact('karyawan', 'search'));
    }

    // Form tambah karyawan
    public function create()
    {
        return view('admin.karyawan.create');
    }

    // Simpan karyawan baru
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'phone'    => 'required|string|max:20|unique:users,phone',
            'password' => 'required|min:6|confirmed',
        ], [
            'name.required'      => 'Nama wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.unique'       => 'Email sudah terdaftar.',
            'phone.required'     => 'Nomor HP wajib diisi.',
            'phone.unique'       => 'Nomor HP sudah terdaftar.',
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'phone'     => $request->phone,
            'password'  => Hash::make($request->password),
            'role'      => 'karyawan',
            'is_active' => true,
        ]);

        return redirect()->route('admin.karyawan.index')
            ->with('success', "Karyawan {$request->name} berhasil ditambahkan.");
    }

    // Form edit karyawan
    public function edit(User $user)
    {
        if ($user->role !== 'karyawan') abort(404);
        return view('admin.karyawan.edit', compact('user'));
    }

    // Update karyawan
    public function update(Request $request, User $user)
    {
        if ($user->role !== 'karyawan') abort(404);

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'required|string|max:20|unique:users,phone,' . $user->id,
            'password' => 'nullable|min:6|confirmed',
        ], [
            'name.required'  => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique'   => 'Email sudah dipakai akun lain.',
            'phone.required' => 'Nomor HP wajib diisi.',
            'phone.unique'   => 'Nomor HP sudah dipakai akun lain.',
            'password.min'   => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $data = [
            'name'  => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.karyawan.index')
            ->with('success', "Data karyawan {$user->name} berhasil diperbarui.");
    }

    // Nonaktifkan / aktifkan karyawan
    public function toggleStatus(User $user)
    {
        if ($user->role !== 'karyawan') abort(404);

        $user->update(['is_active' => !$user->is_active]);
        $status = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Akun {$user->name} berhasil {$status}.");
    }

    // Hapus karyawan
    public function destroy(User $user)
    {
        if ($user->role !== 'karyawan') abort(404);
        $nama = $user->name;
        $user->delete();

        return redirect()->route('admin.karyawan.index')
            ->with('success', "Karyawan {$nama} berhasil dihapus.");
    }
}