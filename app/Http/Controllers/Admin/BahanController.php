<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Bahan;
use App\Models\Supplier;

class BahanController extends Controller
{
    public function index()
    {
        $bahans = Bahan::with(['supplier', 'menus'])->orderBy('nama_bahan')->get();
        return view('admin.menubahan.bahan.index', compact('bahans'));
    }

    public function create()
    {
        $suppliers = Supplier::all();
        return view('admin.menubahan.bahan.create', compact('suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_supplier' => 'required|exists:suppliers,id_supplier',
            'nama_bahan' => 'required|string|max:100',
            'stok' => 'required|numeric|min:0',
            'stok_minimum' => 'required|numeric|min:0',
            'satuan' => 'required|string|max:20',
            'harga_per_satuan' => 'required|numeric|min:0',
        ]);

        Bahan::create($request->all());

        return redirect()
            ->route('admin.menubahan.bahan.index')
            ->with('success', 'Bahan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $bahan = Bahan::findOrFail($id);
        $suppliers = Supplier::all();
        return view('admin.menubahan.bahan.edit', compact('bahan', 'suppliers'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_supplier' => 'required|exists:suppliers,id_supplier',
            'nama_bahan' => 'required|string|max:100',
            'stok' => 'required|numeric|min:0',
            'stok_minimum' => 'required|numeric|min:0',
            'satuan' => 'required|string|max:20',
            'harga_per_satuan' => 'required|numeric|min:0',
        ]);

        $bahan = Bahan::findOrFail($id);
        $oldStok = $bahan->stok;
        $bahan->update($request->all());

        // Update menu statuses if stock changed
        if ($oldStok != $request->stok) {
            foreach ($bahan->menus as $menu) {
                $menu->updateStatus();
            }
        }

        return redirect()
            ->route('admin.menubahan.bahan.index')
            ->with('success', 'Bahan berhasil diperbarui');
    }

    public function destroy($id)
    {
        $bahan = Bahan::findOrFail($id);
        
        // Check if bahan is used in any menu
        if ($bahan->menus()->count() > 0) {
            return redirect()
                ->route('admin.menubahan.bahan.index')
                ->with('error', 'Bahan tidak dapat dihapus karena masih digunakan dalam menu');
        }

        $bahan->delete();

        return redirect()
            ->route('admin.menubahan.bahan.index')
            ->with('success', 'Bahan berhasil dihapus');
    }

    // Add stock to bahan
    public function addStock(Request $request, $id)
    {
        $request->validate([
            'jumlah' => 'required|numeric|min:1'
        ]);

        $bahan = Bahan::findOrFail($id);
        $bahan->increment('stok', $request->jumlah);

        // Update menu statuses
        foreach ($bahan->menus as $menu) {
            $menu->updateStatus();
        }

        return redirect()
            ->route('admin.menubahan.bahan.index')
            ->with('success', 'Stok bahan berhasil ditambahkan');
    }
}