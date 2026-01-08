<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Supplier;
use App\Models\KategoriMenu;
use App\Models\Menu;
use App\Models\Bahan;
use App\Models\Karyawan;

class RestaurantDataSeeder extends Seeder
{
    public function run()
    {
        // Clear existing data
        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        \DB::table('menu_bahan')->truncate();
        Menu::truncate();
        Bahan::truncate();
        Supplier::truncate();
        KategoriMenu::truncate();
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Create Suppliers
        $suppliers = [
            ['nama_supplier' => 'PT Sumber Protein', 'alamat' => 'Jl. Industri No. 15, Jakarta', 'no_telepon' => '021-5551234', 'email' => 'order@sumberprotein.com'],
            ['nama_supplier' => 'CV Sayur Segar', 'alamat' => 'Jl. Pasar Induk No. 8, Bogor', 'no_telepon' => '0251-7778888', 'email' => 'info@sayursegar.co.id'],
            ['nama_supplier' => 'Toko Bumbu Nusantara', 'alamat' => 'Jl. Rempah No. 22, Bandung', 'no_telepon' => '022-4445555', 'email' => 'bumbu@nusantara.com'],
            ['nama_supplier' => 'PT Beras Berkah', 'alamat' => 'Jl. Pertanian No. 45, Karawang', 'no_telepon' => '0267-3332222', 'email' => 'sales@berasberkah.id'],
            ['nama_supplier' => 'CV Minuman Segar', 'alamat' => 'Jl. Beverage No. 12, Depok', 'no_telepon' => '021-9998877', 'email' => 'order@minumansegar.com'],
            ['nama_supplier' => 'Toko Roti & Kue', 'alamat' => 'Jl. Bakery No. 7, Tangerang', 'no_telepon' => '021-6665544', 'email' => 'info@rotikue.co.id'],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }

        // Create Categories
        $categories = [
            ['nama_kategori' => 'Makanan Utama'],
            ['nama_kategori' => 'Minuman'],
            ['nama_kategori' => 'Appetizer'],
            ['nama_kategori' => 'Dessert'],
            ['nama_kategori' => 'Snack'],
        ];

        foreach ($categories as $category) {
            KategoriMenu::create($category);
        }

        // Create Bahan (Ingredients)
        $bahans = [
            // Protein
            ['id_supplier' => 1, 'nama_bahan' => 'Daging Ayam', 'stok' => 50.500, 'stok_minimum' => 10.000, 'satuan' => 'kg', 'harga_per_satuan' => 35000],
            ['id_supplier' => 1, 'nama_bahan' => 'Daging Sapi', 'stok' => 30.250, 'stok_minimum' => 5.000, 'satuan' => 'kg', 'harga_per_satuan' => 120000],
            ['id_supplier' => 1, 'nama_bahan' => 'Ikan Kakap', 'stok' => 20.750, 'stok_minimum' => 5.000, 'satuan' => 'kg', 'harga_per_satuan' => 45000],
            ['id_supplier' => 1, 'nama_bahan' => 'Ikan Kerapu', 'stok' => 18.500, 'stok_minimum' => 4.000, 'satuan' => 'kg', 'harga_per_satuan' => 55000],
            ['id_supplier' => 1, 'nama_bahan' => 'Udang', 'stok' => 15.300, 'stok_minimum' => 3.000, 'satuan' => 'kg', 'harga_per_satuan' => 80000],
            ['id_supplier' => 1, 'nama_bahan' => 'Telur Ayam', 'stok' => 100, 'stok_minimum' => 20, 'satuan' => 'butir', 'harga_per_satuan' => 2500],
            
            // Vegetables
            ['id_supplier' => 2, 'nama_bahan' => 'Bawang Merah', 'stok' => 25.750, 'stok_minimum' => 5.000, 'satuan' => 'kg', 'harga_per_satuan' => 15000],
            ['id_supplier' => 2, 'nama_bahan' => 'Bawang Putih', 'stok' => 20.500, 'stok_minimum' => 3.000, 'satuan' => 'kg', 'harga_per_satuan' => 25000],
            ['id_supplier' => 2, 'nama_bahan' => 'Cabai Merah', 'stok' => 15.250, 'stok_minimum' => 3.000, 'satuan' => 'kg', 'harga_per_satuan' => 30000],
            ['id_supplier' => 2, 'nama_bahan' => 'Tomat', 'stok' => 30.800, 'stok_minimum' => 5.000, 'satuan' => 'kg', 'harga_per_satuan' => 12000],
            ['id_supplier' => 2, 'nama_bahan' => 'Wortel', 'stok' => 25.600, 'stok_minimum' => 5.000, 'satuan' => 'kg', 'harga_per_satuan' => 8000],
            ['id_supplier' => 2, 'nama_bahan' => 'Kentang', 'stok' => 40.900, 'stok_minimum' => 10.000, 'satuan' => 'kg', 'harga_per_satuan' => 10000],
            ['id_supplier' => 2, 'nama_bahan' => 'Kangkung', 'stok' => 20, 'stok_minimum' => 5, 'satuan' => 'ikat', 'harga_per_satuan' => 3000],
            ['id_supplier' => 2, 'nama_bahan' => 'Bayam', 'stok' => 15, 'stok_minimum' => 3, 'satuan' => 'ikat', 'harga_per_satuan' => 3500],
            
            // Spices & Seasonings
            ['id_supplier' => 3, 'nama_bahan' => 'Garam', 'stok' => 50.000, 'stok_minimum' => 10.000, 'satuan' => 'kg', 'harga_per_satuan' => 5000],
            ['id_supplier' => 3, 'nama_bahan' => 'Gula Pasir', 'stok' => 30.500, 'stok_minimum' => 5.000, 'satuan' => 'kg', 'harga_per_satuan' => 14000],
            ['id_supplier' => 3, 'nama_bahan' => 'Merica Bubuk', 'stok' => 10.250, 'stok_minimum' => 2.000, 'satuan' => 'kg', 'harga_per_satuan' => 80000],
            ['id_supplier' => 3, 'nama_bahan' => 'Ketumbar', 'stok' => 8.750, 'stok_minimum' => 2.000, 'satuan' => 'kg', 'harga_per_satuan' => 35000],
            ['id_supplier' => 3, 'nama_bahan' => 'Kunyit', 'stok' => 12.300, 'stok_minimum' => 2.000, 'satuan' => 'kg', 'harga_per_satuan' => 20000],
            ['id_supplier' => 3, 'nama_bahan' => 'Jahe', 'stok' => 15.600, 'stok_minimum' => 3.000, 'satuan' => 'kg', 'harga_per_satuan' => 18000],
            ['id_supplier' => 3, 'nama_bahan' => 'Lengkuas', 'stok' => 10.400, 'stok_minimum' => 2.000, 'satuan' => 'kg', 'harga_per_satuan' => 15000],
            ['id_supplier' => 3, 'nama_bahan' => 'Santan Kelapa', 'stok' => 50.750, 'stok_minimum' => 10.000, 'satuan' => 'liter', 'harga_per_satuan' => 8000],
            
            // Carbs & Staples
            ['id_supplier' => 4, 'nama_bahan' => 'Beras', 'stok' => 100.000, 'stok_minimum' => 20.000, 'satuan' => 'kg', 'harga_per_satuan' => 12000],
            ['id_supplier' => 4, 'nama_bahan' => 'Mie Kuning', 'stok' => 30.500, 'stok_minimum' => 5.000, 'satuan' => 'kg', 'harga_per_satuan' => 15000],
            ['id_supplier' => 4, 'nama_bahan' => 'Tepung Terigu', 'stok' => 25.750, 'stok_minimum' => 5.000, 'satuan' => 'kg', 'harga_per_satuan' => 9000],
            ['id_supplier' => 4, 'nama_bahan' => 'Minyak Goreng', 'stok' => 40.250, 'stok_minimum' => 8.000, 'satuan' => 'liter', 'harga_per_satuan' => 16000],
            
            // Beverages
            ['id_supplier' => 5, 'nama_bahan' => 'Teh Celup', 'stok' => 200, 'stok_minimum' => 50, 'satuan' => 'sachet', 'harga_per_satuan' => 500],
            ['id_supplier' => 5, 'nama_bahan' => 'Kopi Bubuk', 'stok' => 20.800, 'stok_minimum' => 5.000, 'satuan' => 'kg', 'harga_per_satuan' => 45000],
            ['id_supplier' => 5, 'nama_bahan' => 'Susu Cair', 'stok' => 30.500, 'stok_minimum' => 5.000, 'satuan' => 'liter', 'harga_per_satuan' => 18000],
            ['id_supplier' => 5, 'nama_bahan' => 'Sirup Coklat', 'stok' => 15, 'stok_minimum' => 3, 'satuan' => 'botol', 'harga_per_satuan' => 25000],
            ['id_supplier' => 5, 'nama_bahan' => 'Es Batu', 'stok' => 50.000, 'stok_minimum' => 10.000, 'satuan' => 'kg', 'harga_per_satuan' => 3000],
            
            // Dessert ingredients
            ['id_supplier' => 6, 'nama_bahan' => 'Roti Tawar', 'stok' => 20, 'stok_minimum' => 5, 'satuan' => 'bungkus', 'harga_per_satuan' => 8000],
            ['id_supplier' => 6, 'nama_bahan' => 'Keju Slice', 'stok' => 15, 'stok_minimum' => 3, 'satuan' => 'pack', 'harga_per_satuan' => 35000],
            ['id_supplier' => 6, 'nama_bahan' => 'Selai Strawberry', 'stok' => 10, 'stok_minimum' => 2, 'satuan' => 'jar', 'harga_per_satuan' => 15000],
            ['id_supplier' => 6, 'nama_bahan' => 'Agar-agar', 'stok' => 25, 'stok_minimum' => 5, 'satuan' => 'pack', 'harga_per_satuan' => 5000],
            ['id_supplier' => 6, 'nama_bahan' => 'Buah Kelapa Muda', 'stok' => 30, 'stok_minimum' => 8, 'satuan' => 'butir', 'harga_per_satuan' => 8000],
            ['id_supplier' => 6, 'nama_bahan' => 'Cincau Hitam', 'stok' => 20, 'stok_minimum' => 5, 'satuan' => 'pack', 'harga_per_satuan' => 6000],
        ];

        foreach ($bahans as $bahan) {
            Bahan::create($bahan);
        }

        // Create Menus with realistic restaurant dishes
        $menus = [
            // Makanan Utama
            ['id_kategori' => 1, 'nama_menu' => 'Nasi Gudeg Ayam', 'harga' => 25000],
            ['id_kategori' => 1, 'nama_menu' => 'Nasi Rendang Sapi', 'harga' => 30000],
            ['id_kategori' => 1, 'nama_menu' => 'Ayam Bakar Bumbu Rujak', 'harga' => 28000],
            ['id_kategori' => 1, 'nama_menu' => 'Ikan Kakap Asam Manis', 'harga' => 32000],
            ['id_kategori' => 1, 'nama_menu' => 'Ikan Bakar Sambal Matah', 'harga' => 35000],
            ['id_kategori' => 1, 'nama_menu' => 'Udang Goreng Tepung', 'harga' => 38000],
            ['id_kategori' => 1, 'nama_menu' => 'Mie Ayam Bakso', 'harga' => 18000],
            ['id_kategori' => 1, 'nama_menu' => 'Nasi Goreng Spesial', 'harga' => 22000],
            ['id_kategori' => 1, 'nama_menu' => 'Soto Ayam Lamongan', 'harga' => 20000],
            
            // Appetizer
            ['id_kategori' => 3, 'nama_menu' => 'Gado-gado', 'harga' => 15000],
            ['id_kategori' => 3, 'nama_menu' => 'Pecel Sayur', 'harga' => 12000],
            ['id_kategori' => 3, 'nama_menu' => 'Kerupuk Udang', 'harga' => 8000],
            ['id_kategori' => 3, 'nama_menu' => 'Tahu Goreng', 'harga' => 10000],
            
            // Minuman
            ['id_kategori' => 2, 'nama_menu' => 'Es Teh Manis', 'harga' => 5000],
            ['id_kategori' => 2, 'nama_menu' => 'Es Jeruk', 'harga' => 8000],
            ['id_kategori' => 2, 'nama_menu' => 'Kopi Tubruk', 'harga' => 6000],
            ['id_kategori' => 2, 'nama_menu' => 'Jus Alpukat', 'harga' => 12000],
            ['id_kategori' => 2, 'nama_menu' => 'Es Campur', 'harga' => 15000],
            ['id_kategori' => 2, 'nama_menu' => 'Es Campur Spesial', 'harga' => 12000],
            
            // Dessert
            ['id_kategori' => 4, 'nama_menu' => 'Es Krim Coklat', 'harga' => 10000],
            ['id_kategori' => 4, 'nama_menu' => 'Roti Bakar Keju', 'harga' => 12000],
            ['id_kategori' => 4, 'nama_menu' => 'Pisang Goreng', 'harga' => 8000],
            
            // Snack
            ['id_kategori' => 5, 'nama_menu' => 'French Fries', 'harga' => 15000],
            ['id_kategori' => 5, 'nama_menu' => 'Onion Rings', 'harga' => 12000],
        ];

        foreach ($menus as $menu) {
            Menu::create($menu);
        }

        // Create Menu-Bahan relationships
        $menuBahans = [
            // Nasi Gudeg Ayam (Menu ID: 1)
            [1, 1, 0.3], // Daging Ayam 300g
            [1, 21, 0.2], // Beras 200g
            [1, 6, 0.05], // Bawang Merah 50g
            [1, 7, 0.03], // Bawang Putih 30g
            [1, 20, 0.1], // Santan Kelapa 100ml
            [1, 17, 0.02], // Kunyit 20g
            
            // Nasi Rendang Sapi (Menu ID: 2)
            [2, 2, 0.25], // Daging Sapi 250g
            [2, 21, 0.2], // Beras 200g
            [2, 20, 0.15], // Santan Kelapa 150ml
            [2, 8, 0.05], // Cabai Merah 50g
            [2, 6, 0.05], // Bawang Merah 50g
            [2, 7, 0.03], // Bawang Putih 30g
            [2, 18, 0.02], // Jahe 20g
            [2, 19, 0.02], // Lengkuas 20g
            
            // Ayam Bakar Bumbu Rujak (Menu ID: 3)
            [3, 1, 0.4], // Daging Ayam 400g
            [3, 21, 0.2], // Beras 200g
            [3, 8, 0.03], // Cabai Merah 30g
            [3, 9, 0.05], // Tomat 50g
            [3, 15, 0.02], // Gula Pasir 20g
            [3, 14, 0.01], // Garam 10g
            
            // Ikan Kakap Asam Manis (Menu ID: 4)
            [4, 3, 0.3], // Ikan Kakap 300g
            [4, 21, 0.2], // Beras 200g
            [4, 9, 0.1], // Tomat 100g
            [4, 6, 0.03], // Bawang Merah 30g
            [4, 15, 0.03], // Gula Pasir 30g
            [4, 14, 0.01], // Garam 10g
            
            // Ikan Bakar Sambal Matah (Menu ID: 5)
            [5, 34, 0.35], // Ikan Kerapu 350g
            [5, 21, 0.2], // Beras 200g
            [5, 8, 0.05], // Cabai Merah 50g
            [5, 6, 0.04], // Bawang Merah 40g
            [5, 7, 0.03], // Bawang Putih 30g
            [5, 14, 0.01], // Garam 10g
            [5, 24, 0.03], // Minyak Goreng 30ml
            
            // Udang Goreng Tepung (Menu ID: 6)
            [6, 4, 0.25], // Udang 250g
            [6, 23, 0.1], // Tepung Terigu 100g
            [6, 24, 0.2], // Minyak Goreng 200ml
            [6, 21, 0.2], // Beras 200g
            [6, 14, 0.01], // Garam 10g
            [6, 16, 0.005], // Merica Bubuk 5g
            
            // Mie Ayam Bakso (Menu ID: 7)
            [7, 1, 0.15], // Daging Ayam 150g
            [7, 22, 0.15], // Mie Kuning 150g
            [7, 6, 0.02], // Bawang Merah 20g
            [7, 7, 0.02], // Bawang Putih 20g
            [7, 14, 0.01], // Garam 10g
            
            // Nasi Goreng Spesial (Menu ID: 8)
            [8, 21, 0.2], // Beras 200g
            [8, 5, 2], // Telur Ayam 2 butir
            [8, 1, 0.1], // Daging Ayam 100g
            [8, 6, 0.03], // Bawang Merah 30g
            [8, 7, 0.02], // Bawang Putih 20g
            [8, 24, 0.05], // Minyak Goreng 50ml
            
            // Soto Ayam Lamongan (Menu ID: 9)
            [9, 1, 0.2], // Daging Ayam 200g
            [9, 21, 0.15], // Beras 150g
            [9, 6, 0.03], // Bawang Merah 30g
            [9, 7, 0.02], // Bawang Putih 20g
            [9, 17, 0.01], // Kunyit 10g
            [9, 18, 0.01], // Jahe 10g
            
            // Gado-gado (Menu ID: 10)
            [10, 12, 2], // Kangkung 2 ikat
            [10, 13, 1], // Bayam 1 ikat
            [10, 10, 0.1], // Wortel 100g
            [10, 11, 0.1], // Kentang 100g
            [10, 5, 2], // Telur Ayam 2 butir
            
            // Pecel Sayur (Menu ID: 11)
            [11, 12, 1], // Kangkung 1 ikat
            [11, 13, 1], // Bayam 1 ikat
            [11, 8, 0.02], // Cabai Merah 20g
            [11, 15, 0.02], // Gula Pasir 20g
            
            // Es Teh Manis (Menu ID: 15)
            [15, 25, 2], // Teh Celup 2 sachet
            [15, 15, 0.02], // Gula Pasir 20g
            [15, 29, 0.1], // Es Batu 100g
            
            // Kopi Tubruk (Menu ID: 17)
            [17, 26, 0.02], // Kopi Bubuk 20g
            [17, 15, 0.02], // Gula Pasir 20g
            
            // Jus Alpukat (Menu ID: 18)
            [18, 27, 0.2], // Susu Cair 200ml
            [18, 15, 0.03], // Gula Pasir 30g
            [18, 29, 0.1], // Es Batu 100g
            
            // Es Campur (Menu ID: 19)
            [19, 27, 0.15], // Susu Cair 150ml
            [19, 28, 0.05], // Sirup Coklat 50ml
            [19, 15, 0.02], // Gula Pasir 20g
            [19, 29, 0.15], // Es Batu 150g
            
            // Es Campur Spesial (Menu ID: 20)
            [20, 27, 0.15], // Susu Cair 150ml
            [20, 35, 0.1], // Agar-agar 100g
            [20, 36, 0.5], // Buah Kelapa Muda 0.5 butir
            [20, 37, 0.1], // Cincau Hitam 100g
            [20, 15, 0.02], // Gula Pasir 20g
            [20, 29, 0.15], // Es Batu 150g
            
            // Roti Bakar Keju (Menu ID: 22)
            [22, 30, 2], // Roti Tawar 2 lembar
            [22, 31, 2], // Keju Slice 2 lembar
            [22, 32, 0.02], // Selai Strawberry 20g
            
            // French Fries (Menu ID: 24)
            [24, 11, 0.3], // Kentang 300g
            [24, 24, 0.2], // Minyak Goreng 200ml
            [24, 14, 0.01], // Garam 10g
            
            // Kerupuk Udang (Menu ID: 12)
            [12, 4, 0.05], // Udang 50g
            [12, 23, 0.1], // Tepung Terigu 100g
            [12, 24, 0.15], // Minyak Goreng 150ml
            
            // Tahu Goreng (Menu ID: 13)
            [13, 23, 0.05], // Tepung Terigu 50g
            [13, 24, 0.1], // Minyak Goreng 100ml
            [13, 14, 0.005], // Garam 5g
            
            // Es Jeruk (Menu ID: 16)
            [16, 15, 0.03], // Gula Pasir 30g
            [16, 29, 0.1], // Es Batu 100g
            
            // Es Krim Coklat (Menu ID: 21)
            [21, 27, 0.1], // Susu Cair 100ml
            [21, 28, 0.03], // Sirup Coklat 30ml
            [21, 15, 0.02], // Gula Pasir 20g
            
            // Pisang Goreng (Menu ID: 23)
            [23, 23, 0.1], // Tepung Terigu 100g
            [23, 24, 0.15], // Minyak Goreng 150ml
            [23, 15, 0.02], // Gula Pasir 20g
            
            // Onion Rings (Menu ID: 25)
            [25, 6, 0.2], // Bawang Merah 200g
            [25, 23, 0.1], // Tepung Terigu 100g
            [25, 24, 0.2], // Minyak Goreng 200ml
            [25, 14, 0.01], // Garam 10g
        ];

        foreach ($menuBahans as $relation) {
            \DB::table('menu_bahan')->insert([
                'id_menu' => $relation[0],
                'id_bahan' => $relation[1],
                'jumlah_dibutuhkan' => $relation[2],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Update menu statuses
        $menus = Menu::with('bahans')->get();
        foreach ($menus as $menu) {
            $menu->updateStatus();
        }

        $this->command->info('Restaurant data seeded successfully!');
    }
}