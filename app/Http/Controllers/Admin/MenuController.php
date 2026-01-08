<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\KategoriMenu;
use App\Models\Bahan;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::with(['kategori', 'bahans'])->orderBy('nama_menu')->get();
        return view('admin.menubahan.menu.index', compact('menus'));
    }

    public function create()
    {
        $kategoris = KategoriMenu::all();
        $bahans = Bahan::all();
        return view('admin.menubahan.menu.create', compact('kategoris', 'bahans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_kategori' => 'required|exists:kategori_menus,id_kategori',
            'nama_menu' => 'required|string|max:100',
            'harga' => 'required|numeric|min:0',
            'bahans' => 'required|array|min:1',
            'bahans.*.id_bahan' => 'required|exists:bahans,id_bahan',
            'bahans.*.jumlah_dibutuhkan' => 'required|numeric|min:0.001',
        ]);

        $menu = Menu::create($request->only(['id_kategori', 'nama_menu', 'harga']));

        // Attach bahans to menu
        foreach ($request->bahans as $bahanData) {
            $menu->bahans()->attach($bahanData['id_bahan'], [
                'jumlah_dibutuhkan' => $bahanData['jumlah_dibutuhkan']
            ]);
        }

        // Update menu status based on bahan availability
        $menu->updateStatus();

        return redirect()
            ->route('admin.menubahan.menu.index')
            ->with('success', 'Menu berhasil ditambahkan');
    }

    public function show($id)
    {
        $menu = Menu::with(['kategori', 'bahans'])->findOrFail($id);
        return view('admin.menubahan.menu.show', compact('menu'));
    }

    public function edit($id)
    {
        $menu = Menu::with('bahans')->findOrFail($id);
        $kategoris = KategoriMenu::all();
        $bahans = Bahan::all();
        return view('admin.menubahan.menu.edit', compact('menu', 'kategoris', 'bahans'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_kategori' => 'required|exists:kategori_menus,id_kategori',
            'nama_menu' => 'required|string|max:100',
            'harga' => 'required|numeric|min:0',
            'bahans' => 'required|array|min:1',
            'bahans.*.id_bahan' => 'required|exists:bahans,id_bahan',
            'bahans.*.jumlah_dibutuhkan' => 'required|numeric|min:0.001',
        ]);

        $menu = Menu::findOrFail($id);
        $menu->update($request->only(['id_kategori', 'nama_menu', 'harga']));

        // Sync bahans
        $bahanSync = [];
        foreach ($request->bahans as $bahanData) {
            $bahanSync[$bahanData['id_bahan']] = [
                'jumlah_dibutuhkan' => $bahanData['jumlah_dibutuhkan']
            ];
        }
        $menu->bahans()->sync($bahanSync);

        // Update menu status based on bahan availability
        $menu->updateStatus();

        return redirect()
            ->route('admin.menubahan.menu.index')
            ->with('success', 'Menu berhasil diperbarui');
    }

    public function destroy($id)
    {
        $menu = Menu::findOrFail($id);
        
        // Check if menu has transactions
        if ($menu->transaksiDetails()->count() > 0) {
            return redirect()
                ->route('admin.menubahan.menu.index')
                ->with('error', 'Menu tidak dapat dihapus karena sudah ada transaksi');
        }

        // Detach all bahans
        $menu->bahans()->detach();
        $menu->delete();

        return redirect()
            ->route('admin.menubahan.menu.index')
            ->with('success', 'Menu berhasil dihapus');
    }

    // Manage menu bahans
    public function manageBahans($id)
    {
        $menu = Menu::with('bahans')->findOrFail($id);
        $availableBahans = Bahan::whereNotIn('id_bahan', $menu->bahans->pluck('id_bahan'))->get();
        return view('admin.menubahan.menu.manage-bahans', compact('menu', 'availableBahans'));
    }

    public function addBahan(Request $request, $id)
    {
        $request->validate([
            'id_bahan' => 'required|exists:bahans,id_bahan',
            'jumlah_dibutuhkan' => 'required|numeric|min:0.001',
        ]);

        $menu = Menu::findOrFail($id);
        $bahan = Bahan::findOrFail($request->id_bahan);
        
        // Debug info
        \Log::info('Adding bahan to menu', [
            'menu_id' => $menu->id_menu,
            'menu_name' => $menu->nama_menu,
            'bahan_id' => $bahan->id_bahan,
            'bahan_name' => $bahan->nama_bahan,
            'jumlah_dibutuhkan' => $request->jumlah_dibutuhkan
        ]);
        
        // Check if bahan already exists in menu
        $existingRelation = $menu->bahans()->where('bahans.id_bahan', $request->id_bahan)->first();
        if ($existingRelation) {
            return redirect()
                ->route('admin.menubahan.menu.manage-bahans', $id)
                ->with('error', 'Bahan "' . $bahan->nama_bahan . '" sudah ada dalam menu ini');
        }

        // Add bahan to menu using pivot table
        try {
            // Use DB transaction for safety
            \DB::beginTransaction();
            
            $menu->bahans()->attach($request->id_bahan, [
                'jumlah_dibutuhkan' => $request->jumlah_dibutuhkan
            ]);

            // Update menu status
            $menu->updateStatus();
            
            \DB::commit();
            
            \Log::info('Successfully added bahan to menu');

            return redirect()
                ->route('admin.menubahan.menu.manage-bahans', $id)
                ->with('success', 'Bahan "' . $bahan->nama_bahan . '" berhasil ditambahkan ke menu');
                
        } catch (\Exception $e) {
            \DB::rollBack();
            
            \Log::error('Failed to add bahan to menu', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()
                ->route('admin.menubahan.menu.manage-bahans', $id)
                ->with('error', 'Gagal menambahkan bahan: ' . $e->getMessage());
        }
    }

    public function removeBahan($menuId, $bahanId)
    {
        $menu = Menu::findOrFail($menuId);
        $menu->bahans()->detach($bahanId);

        return redirect()
            ->route('admin.menubahan.menu.manage-bahans', $menuId)
            ->with('success', 'Bahan berhasil dihapus dari menu');
    }
}