<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Supplier;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::withCount('bahans')->orderBy('nama_supplier')->get();
        return view('admin.perusahaan.supplier.index', compact('suppliers'));
    }

    public function create()
    {
        return view('admin.perusahaan.supplier.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_supplier' => 'required|string|max:100',
            'email'         => 'required|email',
            'no_telepon'    => 'required|string|max:20',
            'alamat'        => 'required|string',
        ]);

        Supplier::create($request->all());

        return redirect()
            ->route('admin.perusahaan.supplier.index')
            ->with('success', 'Supplier berhasil ditambahkan');
    }

    public function edit($id)
    {
        $supplier = Supplier::findOrFail($id);
        return view('admin.perusahaan.supplier.edit', compact('supplier'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_supplier' => 'required|string|max:100',
            'email'         => 'required|email',
            'no_telepon'    => 'required|string|max:20',
            'alamat'        => 'required|string',
        ]);

        $supplier = Supplier::findOrFail($id);
        $supplier->update($request->all());

        return redirect()
            ->route('admin.perusahaan.supplier.index')
            ->with('success', 'Supplier berhasil diperbarui');
    }

    public function destroy($id)
    {
        $supplier = Supplier::findOrFail($id);
        
        // Check if supplier has bahans
        if ($supplier->bahans()->count() > 0) {
            return redirect()
                ->route('admin.perusahaan.supplier.index')
                ->with('error', 'Supplier tidak dapat dihapus karena masih memiliki bahan');
        }

        $supplier->delete();

        return redirect()
            ->route('admin.perusahaan.supplier.index')
            ->with('success', 'Supplier berhasil dihapus');
    }
}