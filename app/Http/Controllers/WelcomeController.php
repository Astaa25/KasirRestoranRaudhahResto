<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    public function index()
    {
        // Prepare static menu data to avoid database dependency issues
        $menuData = [
            'rendang' => [
                'name' => 'Nasi Rendang Sapi',
                'description' => 'Rendang sapi autentik dengan bumbu rempah pilihan, disajikan dengan nasi hangat',
                'price' => 30000,
                'status' => 'tersedia',
                'status_text' => 'Tersedia',
                'status_color' => 'bg-green-100 text-green-800'
            ],
            'ikan_bakar' => [
                'name' => 'Ikan Bakar Sambal Matah',
                'description' => 'Ikan segar dibakar sempurna dengan sambal matah khas Bali yang pedas segar',
                'price' => 35000,
                'status' => 'tersedia',
                'status_text' => 'Tersedia',
                'status_color' => 'bg-green-100 text-green-800'
            ],
            'es_campur' => [
                'name' => 'Es Campur Spesial',
                'description' => 'Minuman segar dengan campuran buah, agar-agar, dan es serut yang menyegarkan',
                'price' => 12000,
                'status' => 'tersedia',
                'status_text' => 'Tersedia',
                'status_color' => 'bg-green-100 text-green-800'
            ]
        ];
        
        // Try to get dynamic data if available (cached for 5 minutes)
        try {
            $menuData = cache()->remember('landing_page_menus', 300, function() use ($menuData) {
                $featuredMenus = [
                    'Nasi Rendang Sapi',
                    'Ikan Bakar Sambal Matah', 
                    'Es Campur Spesial'
                ];
                
                $menus = Menu::whereIn('nama_menu', $featuredMenus)
                            ->with(['kategori', 'bahans'])
                            ->get()
                            ->keyBy('nama_menu');
                
                // Update with dynamic data if available
                if (isset($menus['Nasi Rendang Sapi'])) {
                    $menu = $menus['Nasi Rendang Sapi'];
                    $menuData['rendang']['price'] = $menu->harga;
                    $menuData['rendang']['status'] = $menu->getStatus();
                    $menuData['rendang']['status_text'] = $menu->getStatusText();
                    $menuData['rendang']['status_color'] = $this->getStatusColorClass($menu->getStatus());
                    $menuData['rendang']['ingredients'] = $menu->bahans->pluck('nama_bahan')->toArray();
                }
                
                if (isset($menus['Ikan Bakar Sambal Matah'])) {
                    $menu = $menus['Ikan Bakar Sambal Matah'];
                    $menuData['ikan_bakar']['price'] = $menu->harga;
                    $menuData['ikan_bakar']['status'] = $menu->getStatus();
                    $menuData['ikan_bakar']['status_text'] = $menu->getStatusText();
                    $menuData['ikan_bakar']['status_color'] = $this->getStatusColorClass($menu->getStatus());
                    $menuData['ikan_bakar']['ingredients'] = $menu->bahans->pluck('nama_bahan')->toArray();
                }
                
                if (isset($menus['Es Campur Spesial'])) {
                    $menu = $menus['Es Campur Spesial'];
                    $menuData['es_campur']['price'] = $menu->harga;
                    $menuData['es_campur']['status'] = $menu->getStatus();
                    $menuData['es_campur']['status_text'] = $menu->getStatusText();
                    $menuData['es_campur']['status_color'] = $this->getStatusColorClass($menu->getStatus());
                    $menuData['es_campur']['ingredients'] = $menu->bahans->pluck('nama_bahan')->toArray();
                }
                
                return $menuData;
            });
        } catch (\Exception $e) {
            // If database error, use static data
            \Log::info('Landing page using static menu data: ' . $e->getMessage());
        }
        
        return view('welcome', compact('menuData'));
    }
    
    private function getStatusColorClass($status)
    {
        switch ($status) {
            case 'tersedia':
                return 'bg-green-100 text-green-800';
            case 'terbatas':
                return 'bg-yellow-100 text-yellow-800';
            case 'tidak_tersedia':
                return 'bg-red-100 text-red-800';
            default:
                return 'bg-gray-100 text-gray-800';
        }
    }
}