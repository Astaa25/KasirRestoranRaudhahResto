<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Karyawan;
use App\Models\KategoriMenu;
use App\Models\Supplier;
use App\Models\Bahan;
use App\Models\Menu;
use Illuminate\Support\Facades\Hash;

class InitialDataSeeder extends Seeder
{
    public function run()
    {
        // Create admin user if not exists
        if (!Karyawan::where('username', 'admin')->exists()) {
            Karyawan::create([
                'nama' => 'Administrator',
                'username' => 'admin',
                'password' => Hash::make('admin123'),
                'role' => 'Admin'
            ]);
        }

        // Create kasir user if not exists
        if (!Karyawan::where('username', 'kasir1')->exists()) {
            Karyawan::create([
                'nama' => 'Kasir 1',
                'username' => 'kasir1',
                'password' => Hash::make('kasir123'),
                'role' => 'Kasir'
            ]);
        }

        // Create categories
        $categories = [
            ['nama_kategori' => 'Makanan Utama', 'deskripsi' => 'Menu makanan utama'],
            ['nama_kategori' => 'Minuman', 'deskripsi' => 'Menu minuman'],
            ['nama_kategori' => 'Dessert', 'deskripsi' => 'Menu penutup'],
            ['nama_kategori' => 'Snack', 'deskripsi' => 'Menu cemilan']
        ];

        foreach ($categories as $category) {
            KategoriMenu::firstOrCreate(['nama_kategori' => $category['nama_kategori']], $category);
        }

        // Create suppliers
        $suppliers = [
            [
                'nama_supplier' => 'PT. Sumber Makanan',
                'email' => 'info@sumbermakanan.com',
                'no_telepon' => '081234567890',
                'alamat' => 'Jl. Raya No. 123, Jakarta'
            ],
            [
                'nama_supplier' => 'CV. Fresh Ingredients',
                'email' => 'order@freshingredients.com',
                'no_telepon' => '081234567891',
                'alamat' => 'Jl. Pasar Baru No. 45, Bandung'
            ],
            [
                'nama_supplier' => 'Toko Bahan Kue',
                'email' => 'tokobahankue@gmail.com',
                'no_telepon' => '081234567892',
                'alamat' => 'Jl. Mawar No. 67, Surabaya'
            ]
        ];

        foreach ($suppliers as $supplier) {
            Supplier::firstOrCreate(['nama_supplier' => $supplier['nama_supplier']], $supplier);
        }

        // Create bahans
        $bahans = [
            // Bahan untuk makanan
            ['id_supplier' => 1, 'nama_bahan' => 'Beras', 'stok' => 100, 'stok_minimum' => 20, 'satuan' => 'kg', 'harga_per_satuan' => 12000],
            ['id_supplier' => 1, 'nama_bahan' => 'Ayam', 'stok' => 50, 'stok_minimum' => 10, 'satuan' => 'kg', 'harga_per_satuan' => 35000],
            ['id_supplier' => 2, 'nama_bahan' => 'Sayuran', 'stok' => 30, 'stok_minimum' => 5, 'satuan' => 'kg', 'harga_per_satuan' => 8000],
            ['id_supplier' => 2, 'nama_bahan' => 'Mie', 'stok' => 80, 'stok_minimum' => 15, 'satuan' => 'bungkus', 'harga_per_satuan' => 3000],
            
            // Bahan untuk minuman
            ['id_supplier' => 2, 'nama_bahan' => 'Kopi', 'stok' => 25, 'stok_minimum' => 5, 'satuan' => 'kg', 'harga_per_satuan' => 45000],
            ['id_supplier' => 2, 'nama_bahan' => 'Teh', 'stok' => 20, 'stok_minimum' => 5, 'satuan' => 'kg', 'harga_per_satuan' => 25000],
            ['id_supplier' => 1, 'nama_bahan' => 'Susu', 'stok' => 40, 'stok_minimum' => 8, 'satuan' => 'liter', 'harga_per_satuan' => 15000],
            ['id_supplier' => 1, 'nama_bahan' => 'Gula', 'stok' => 60, 'stok_minimum' => 10, 'satuan' => 'kg', 'harga_per_satuan' => 14000],
            
            // Bahan untuk dessert
            ['id_supplier' => 3, 'nama_bahan' => 'Tepung Terigu', 'stok' => 35, 'stok_minimum' => 8, 'satuan' => 'kg', 'harga_per_satuan' => 9000],
            ['id_supplier' => 3, 'nama_bahan' => 'Telur', 'stok' => 100, 'stok_minimum' => 20, 'satuan' => 'butir', 'harga_per_satuan' => 2500],
            ['id_supplier' => 3, 'nama_bahan' => 'Mentega', 'stok' => 15, 'stok_minimum' => 3, 'satuan' => 'kg', 'harga_per_satuan' => 28000],
        ];

        foreach ($bahans as $bahan) {
            Bahan::firstOrCreate(['nama_bahan' => $bahan['nama_bahan']], $bahan);
        }

        // Create menus
        $menus = [
            ['id_kategori' => 1, 'nama_menu' => 'Nasi Ayam Bakar', 'harga' => 25000, 'status' => 'tersedia'],
            ['id_kategori' => 1, 'nama_menu' => 'Mie Ayam', 'harga' => 18000, 'status' => 'tersedia'],
            ['id_kategori' => 1, 'nama_menu' => 'Nasi Goreng', 'harga' => 20000, 'status' => 'tersedia'],
            
            ['id_kategori' => 2, 'nama_menu' => 'Kopi Hitam', 'harga' => 8000, 'status' => 'tersedia'],
            ['id_kategori' => 2, 'nama_menu' => 'Kopi Susu', 'harga' => 12000, 'status' => 'tersedia'],
            ['id_kategori' => 2, 'nama_menu' => 'Teh Manis', 'harga' => 6000, 'status' => 'tersedia'],
            
            ['id_kategori' => 3, 'nama_menu' => 'Cake Coklat', 'harga' => 15000, 'status' => 'tersedia'],
            ['id_kategori' => 3, 'nama_menu' => 'Pudding', 'harga' => 10000, 'status' => 'tersedia'],
            
            ['id_kategori' => 4, 'nama_menu' => 'Keripik', 'harga' => 5000, 'status' => 'tersedia'],
        ];

        foreach ($menus as $menu) {
            Menu::firstOrCreate(['nama_menu' => $menu['nama_menu']], $menu);
        }

        // Attach bahans to menus (menu_bahan pivot table) - only if not exists
        $menuBahans = [
            // Nasi Ayam Bakar (menu_id: 1)
            ['id_menu' => 1, 'id_bahan' => 1, 'jumlah_dibutuhkan' => 0.2], // Beras 200g
            ['id_menu' => 1, 'id_bahan' => 2, 'jumlah_dibutuhkan' => 0.3], // Ayam 300g
            ['id_menu' => 1, 'id_bahan' => 3, 'jumlah_dibutuhkan' => 0.1], // Sayuran 100g
            
            // Mie Ayam (menu_id: 2)
            ['id_menu' => 2, 'id_bahan' => 4, 'jumlah_dibutuhkan' => 1], // Mie 1 bungkus
            ['id_menu' => 2, 'id_bahan' => 2, 'jumlah_dibutuhkan' => 0.2], // Ayam 200g
            ['id_menu' => 2, 'id_bahan' => 3, 'jumlah_dibutuhkan' => 0.05], // Sayuran 50g
            
            // Nasi Goreng (menu_id: 3)
            ['id_menu' => 3, 'id_bahan' => 1, 'jumlah_dibutuhkan' => 0.25], // Beras 250g
            ['id_menu' => 3, 'id_bahan' => 10, 'jumlah_dibutuhkan' => 2], // Telur 2 butir
            ['id_menu' => 3, 'id_bahan' => 3, 'jumlah_dibutuhkan' => 0.08], // Sayuran 80g
            
            // Kopi Hitam (menu_id: 4)
            ['id_menu' => 4, 'id_bahan' => 5, 'jumlah_dibutuhkan' => 0.02], // Kopi 20g
            ['id_menu' => 4, 'id_bahan' => 8, 'jumlah_dibutuhkan' => 0.01], // Gula 10g
            
            // Kopi Susu (menu_id: 5)
            ['id_menu' => 5, 'id_bahan' => 5, 'jumlah_dibutuhkan' => 0.02], // Kopi 20g
            ['id_menu' => 5, 'id_bahan' => 7, 'jumlah_dibutuhkan' => 0.1], // Susu 100ml
            ['id_menu' => 5, 'id_bahan' => 8, 'jumlah_dibutuhkan' => 0.015], // Gula 15g
            
            // Teh Manis (menu_id: 6)
            ['id_menu' => 6, 'id_bahan' => 6, 'jumlah_dibutuhkan' => 0.005], // Teh 5g
            ['id_menu' => 6, 'id_bahan' => 8, 'jumlah_dibutuhkan' => 0.02], // Gula 20g
            
            // Cake Coklat (menu_id: 7)
            ['id_menu' => 7, 'id_bahan' => 9, 'jumlah_dibutuhkan' => 0.1], // Tepung 100g
            ['id_menu' => 7, 'id_bahan' => 10, 'jumlah_dibutuhkan' => 2], // Telur 2 butir
            ['id_menu' => 7, 'id_bahan' => 11, 'jumlah_dibutuhkan' => 0.05], // Mentega 50g
            ['id_menu' => 7, 'id_bahan' => 8, 'jumlah_dibutuhkan' => 0.08], // Gula 80g
            
            // Pudding (menu_id: 8)
            ['id_menu' => 8, 'id_bahan' => 7, 'jumlah_dibutuhkan' => 0.2], // Susu 200ml
            ['id_menu' => 8, 'id_bahan' => 8, 'jumlah_dibutuhkan' => 0.05], // Gula 50g
            ['id_menu' => 8, 'id_bahan' => 10, 'jumlah_dibutuhkan' => 1], // Telur 1 butir
        ];

        foreach ($menuBahans as $menuBahan) {
            $exists = \DB::table('menu_bahan')
                ->where('id_menu', $menuBahan['id_menu'])
                ->where('id_bahan', $menuBahan['id_bahan'])
                ->exists();
                
            if (!$exists) {
                \DB::table('menu_bahan')->insert(array_merge($menuBahan, [
                    'created_at' => now(),
                    'updated_at' => now()
                ]));
            }
        }

        // Create sample transactions with more variety
        $sampleTransactions = [
            // Hari ini
            [
                'id_karyawan' => 2,
                'tanggal_transaksi' => now(),
                'total_harga' => 43000,
                'metode_bayar' => 'Cash'
            ],
            [
                'id_karyawan' => 2,
                'tanggal_transaksi' => now()->subHours(2),
                'total_harga' => 25000,
                'metode_bayar' => 'Transfer'
            ],
            
            // Kemarin
            [
                'id_karyawan' => 2,
                'tanggal_transaksi' => now()->subDay(),
                'total_harga' => 38000,
                'metode_bayar' => 'Cash'
            ],
            [
                'id_karyawan' => 2,
                'tanggal_transaksi' => now()->subDay()->subHours(3),
                'total_harga' => 52000,
                'metode_bayar' => 'Transfer'
            ],
            
            // 2 hari lalu
            [
                'id_karyawan' => 2,
                'tanggal_transaksi' => now()->subDays(2),
                'total_harga' => 29000,
                'metode_bayar' => 'Cash'
            ],
            
            // 3 hari lalu
            [
                'id_karyawan' => 2,
                'tanggal_transaksi' => now()->subDays(3),
                'total_harga' => 67000,
                'metode_bayar' => 'Transfer'
            ],
            [
                'id_karyawan' => 2,
                'tanggal_transaksi' => now()->subDays(3)->subHours(4),
                'total_harga' => 31000,
                'metode_bayar' => 'Cash'
            ],
            
            // Minggu lalu (berbagai hari)
            [
                'id_karyawan' => 2,
                'tanggal_transaksi' => now()->subDays(7), // Senin
                'total_harga' => 45000,
                'metode_bayar' => 'Cash'
            ],
            [
                'id_karyawan' => 2,
                'tanggal_transaksi' => now()->subDays(6), // Selasa
                'total_harga' => 72000,
                'metode_bayar' => 'Transfer'
            ],
            [
                'id_karyawan' => 2,
                'tanggal_transaksi' => now()->subDays(5), // Rabu
                'total_harga' => 38000,
                'metode_bayar' => 'Cash'
            ],
            [
                'id_karyawan' => 2,
                'tanggal_transaksi' => now()->subDays(4), // Kamis
                'total_harga' => 91000,
                'metode_bayar' => 'Transfer'
            ],
            [
                'id_karyawan' => 2,
                'tanggal_transaksi' => now()->subDays(3), // Jumat
                'total_harga' => 84000,
                'metode_bayar' => 'Cash'
            ],
            [
                'id_karyawan' => 2,
                'tanggal_transaksi' => now()->subDays(2), // Sabtu
                'total_harga' => 156000,
                'metode_bayar' => 'Transfer'
            ],
            [
                'id_karyawan' => 2,
                'tanggal_transaksi' => now()->subDays(1), // Minggu
                'total_harga' => 123000,
                'metode_bayar' => 'Cash'
            ]
        ];

        foreach ($sampleTransactions as $index => $transaction) {
            if (!\DB::table('transaksis')->where('id_transaksi', $index + 1)->exists()) {
                \DB::table('transaksis')->insert(array_merge($transaction, [
                    'id_transaksi' => $index + 1,
                    'created_at' => $transaction['tanggal_transaksi'],
                    'updated_at' => $transaction['tanggal_transaksi']
                ]));
            }
        }

        // Create sample transaction details with more variety
        $sampleDetails = [
            // Transaction 1 (hari ini)
            ['id_transaksi' => 1, 'id_menu' => 1, 'jumlah' => 1, 'harga_satuan' => 25000, 'sub_total' => 25000],
            ['id_transaksi' => 1, 'id_menu' => 4, 'jumlah' => 2, 'harga_satuan' => 8000, 'sub_total' => 16000],
            ['id_transaksi' => 1, 'id_menu' => 9, 'jumlah' => 1, 'harga_satuan' => 5000, 'sub_total' => 5000],
            
            // Transaction 2 (hari ini)
            ['id_transaksi' => 2, 'id_menu' => 3, 'jumlah' => 1, 'harga_satuan' => 20000, 'sub_total' => 20000],
            ['id_transaksi' => 2, 'id_menu' => 6, 'jumlah' => 1, 'harga_satuan' => 6000, 'sub_total' => 6000],
            
            // Transaction 3 (kemarin)
            ['id_transaksi' => 3, 'id_menu' => 2, 'jumlah' => 2, 'harga_satuan' => 18000, 'sub_total' => 36000],
            ['id_transaksi' => 3, 'id_menu' => 9, 'jumlah' => 1, 'harga_satuan' => 5000, 'sub_total' => 5000],
            
            // Transaction 4 (kemarin)
            ['id_transaksi' => 4, 'id_menu' => 1, 'jumlah' => 2, 'harga_satuan' => 25000, 'sub_total' => 50000],
            ['id_transaksi' => 4, 'id_menu' => 5, 'jumlah' => 1, 'harga_satuan' => 12000, 'sub_total' => 12000],
            
            // Transaction 5 (2 hari lalu)
            ['id_transaksi' => 5, 'id_menu' => 7, 'jumlah' => 1, 'harga_satuan' => 15000, 'sub_total' => 15000],
            ['id_transaksi' => 5, 'id_menu' => 8, 'jumlah' => 1, 'harga_satuan' => 10000, 'sub_total' => 10000],
            ['id_transaksi' => 5, 'id_menu' => 4, 'jumlah' => 1, 'harga_satuan' => 8000, 'sub_total' => 8000],
            
            // Transaction 6 (3 hari lalu)
            ['id_transaksi' => 6, 'id_menu' => 1, 'jumlah' => 2, 'harga_satuan' => 25000, 'sub_total' => 50000],
            ['id_transaksi' => 6, 'id_menu' => 2, 'jumlah' => 1, 'harga_satuan' => 18000, 'sub_total' => 18000],
            
            // Transaction 7 (3 hari lalu)
            ['id_transaksi' => 7, 'id_menu' => 3, 'jumlah' => 1, 'harga_satuan' => 20000, 'sub_total' => 20000],
            ['id_transaksi' => 7, 'id_menu' => 5, 'jumlah' => 1, 'harga_satuan' => 12000, 'sub_total' => 12000],
            
            // Transactions 8-14 (minggu lalu)
            ['id_transaksi' => 8, 'id_menu' => 1, 'jumlah' => 1, 'harga_satuan' => 25000, 'sub_total' => 25000],
            ['id_transaksi' => 8, 'id_menu' => 4, 'jumlah' => 2, 'harga_satuan' => 8000, 'sub_total' => 16000],
            ['id_transaksi' => 8, 'id_menu' => 9, 'jumlah' => 1, 'harga_satuan' => 5000, 'sub_total' => 5000],
            
            ['id_transaksi' => 9, 'id_menu' => 2, 'jumlah' => 3, 'harga_satuan' => 18000, 'sub_total' => 54000],
            ['id_transaksi' => 9, 'id_menu' => 5, 'jumlah' => 1, 'harga_satuan' => 12000, 'sub_total' => 12000],
            ['id_transaksi' => 9, 'id_menu' => 6, 'jumlah' => 1, 'harga_satuan' => 6000, 'sub_total' => 6000],
            
            ['id_transaksi' => 10, 'id_menu' => 3, 'jumlah' => 1, 'harga_satuan' => 20000, 'sub_total' => 20000],
            ['id_transaksi' => 10, 'id_menu' => 7, 'jumlah' => 1, 'harga_satuan' => 15000, 'sub_total' => 15000],
            ['id_transaksi' => 10, 'id_menu' => 4, 'jumlah' => 1, 'harga_satuan' => 8000, 'sub_total' => 8000],
        ];

        foreach ($sampleDetails as $detail) {
            $exists = \DB::table('transaksi_details')
                ->where('id_transaksi', $detail['id_transaksi'])
                ->where('id_menu', $detail['id_menu'])
                ->exists();
                
            if (!$exists) {
                \DB::table('transaksi_details')->insert(array_merge($detail, [
                    'created_at' => now(),
                    'updated_at' => now()
                ]));
            }
        }
    }
}