<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Karyawan;
use Illuminate\Support\Facades\Hash;

class KaryawanController extends Controller
{
    public function index()
    {
        $karyawans = Karyawan::withCount('transaksis')->orderBy('nama')->get();
        return view('admin.perusahaan.karyawan.index', compact('karyawans'));
    }

    public function create()
    {
        return view('admin.perusahaan.karyawan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:karyawans,username',
            'password' => 'required|min:6|confirmed',
            'role' => 'required|in:Admin,Kasir',
        ]);

        Karyawan::create([
            'nama' => $request->nama,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()
            ->route('admin.perusahaan.karyawan.index')
            ->with('success', 'Karyawan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $karyawan = Karyawan::findOrFail($id);
        return view('admin.perusahaan.karyawan.edit', compact('karyawan'));
    }

    public function update(Request $request, $id)
    {
        $karyawan = Karyawan::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:karyawans,username,' . $karyawan->id_karyawan . ',id_karyawan',
            'password' => 'nullable|min:6|confirmed',
            'role' => 'required|in:Admin,Kasir',
        ]);

        $data = [
            'nama' => $request->nama,
            'username' => $request->username,
            'role' => $request->role,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $karyawan->update($data);

        return redirect()
            ->route('admin.perusahaan.karyawan.index')
            ->with('success', 'Data karyawan berhasil diperbarui');
    }

    public function destroy($id)
    {
        $karyawan = Karyawan::findOrFail($id);

        // Check if trying to delete own account
        if (auth()->user()->id_karyawan === $karyawan->id_karyawan) {
            return back()->with('error', 'Tidak dapat menghapus akun sendiri');
        }

        // Check if karyawan has transactions
        if ($karyawan->transaksis()->count() > 0) {
            return back()->with('error', 'Karyawan tidak dapat dihapus karena memiliki riwayat transaksi');
        }

        $karyawan->delete();

        return redirect()
            ->route('admin.perusahaan.karyawan.index')
            ->with('success', 'Karyawan berhasil dihapus');
    }
}