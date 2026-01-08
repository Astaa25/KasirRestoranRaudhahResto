<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KategoriMenu;

class KategoriController extends Controller
{
    // Tampilkan daftar kategori
    public function index()
    {
        $kategoris = KategoriMenu::withCount('menus')->orderBy('nama_kategori')->get();
        return view('admin.menubahan.kategori.index', compact('kategoris'));
    }

    // Tampilkan form tambah kategori
    public function create()
    {
        return view('admin.menubahan.kategori.create');
    }

    // Simpan kategori baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:100'
        ]);

        KategoriMenu::create([
            'nama_kategori' => $request->nama_kategori
        ]);

        return redirect()
            ->route('admin.menubahan.kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan');
    }

    // Tampilkan form edit kategori
    public function edit($id)
    {
        $kategori = KategoriMenu::findOrFail($id);
        return view('admin.menubahan.kategori.edit', compact('kategori'));
    }

    // Update kategori
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:100'
        ]);

        $kategori = KategoriMenu::findOrFail($id);
        $kategori->update([
            'nama_kategori' => $request->nama_kategori
        ]);

        return redirect()
            ->route('admin.menubahan.kategori.index')
            ->with('success', 'Kategori berhasil diperbarui');
    }

    // Hapus kategori
    public function destroy($id)
    {
        $kategori = KategoriMenu::findOrFail($id);
        
        // Check if kategori has menus
        if ($kategori->menus()->count() > 0) {
            return redirect()
                ->route('admin.menubahan.kategori.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih memiliki menu');
        }

        $kategori->delete();

        return redirect()
            ->route('admin.menubahan.kategori.index')
            ->with('success', 'Kategori berhasil dihapus');
    }
}