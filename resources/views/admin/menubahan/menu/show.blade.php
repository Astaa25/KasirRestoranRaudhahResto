@extends('admin.layouts.app')

@section('header', 'Detail Menu')
@section('subtitle', 'Informasi lengkap menu dan bahan yang dibutuhkan')

@section('content')

<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        {{-- Header --}}
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                        <i class="fas fa-hamburger text-blue-600 text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">{{ $menu->nama_menu }}</h3>
                        <p class="text-sm text-gray-500">{{ $menu->kategori->nama_kategori }}</p>
                    </div>
                </div>
                <div class="text-right">
                    @php
                        $status = $menu->getStatus();
                        $statusColor = $menu->getStatusColor();
                        $statusText = $menu->getStatusText();
                    @endphp
                    <span class="px-3 py-1 text-sm font-medium rounded-full {{ $statusColor }}">
                        {{ $statusText }}
                    </span>
                    <div class="text-lg font-bold text-gray-900 mt-1">
                        Rp {{ number_format($menu->harga, 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Content --}}
        <div class="p-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                {{-- Menu Info --}}
                <div>
                    <h4 class="text-lg font-semibold text-gray-900 mb-4">Informasi Menu</h4>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Kategori:</span>
                            <span class="font-medium">{{ $menu->kategori->nama_kategori }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Harga:</span>
                            <span class="font-medium">Rp {{ number_format($menu->harga, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Status:</span>
                            <span class="font-medium">{{ $statusText }}</span>
                        </div>
                    </div>
                </div>

                {{-- Stock Alert --}}
                <div>
                    <h4 class="text-lg font-semibold text-gray-900 mb-4">Status Ketersediaan</h4>
                    <div class="space-y-2">
                        @if($status == 'tidak_tersedia')
                            <div class="p-3 bg-red-50 border border-red-200 rounded-lg">
                                <div class="flex items-center">
                                    <i class="fas fa-exclamation-triangle text-red-600 mr-2"></i>
                                    <span class="text-red-800 font-medium">Menu tidak dapat dibuat</span>
                                </div>
                                <p class="text-red-700 text-sm mt-1">Beberapa bahan tidak tersedia atau habis</p>
                            </div>
                        @elseif($status == 'terbatas')
                            <div class="p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                                <div class="flex items-center">
                                    <i class="fas fa-exclamation-circle text-yellow-600 mr-2"></i>
                                    <span class="text-yellow-800 font-medium">Stok terbatas</span>
                                </div>
                                <p class="text-yellow-700 text-sm mt-1">Beberapa bahan memiliki stok menipis</p>
                            </div>
                        @else
                            <div class="p-3 bg-green-50 border border-green-200 rounded-lg">
                                <div class="flex items-center">
                                    <i class="fas fa-check-circle text-green-600 mr-2"></i>
                                    <span class="text-green-800 font-medium">Menu tersedia</span>
                                </div>
                                <p class="text-green-700 text-sm mt-1">Semua bahan tersedia dengan stok cukup</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Bahan yang Dibutuhkan --}}
            <div class="mt-8">
                <div class="flex items-center justify-between mb-4">
                    <h4 class="text-lg font-semibold text-gray-900">Bahan yang Dibutuhkan</h4>
                    <span class="text-sm text-gray-500">{{ $menu->bahans->count() }} bahan</span>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Bahan</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Dibutuhkan</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stok Tersedia</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($menu->bahans as $bahan)
                                <tr>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center">
                                            <div class="w-8 h-8 bg-orange-100 rounded-full flex items-center justify-center mr-3">
                                                <i class="fas fa-box text-orange-600 text-sm"></i>
                                            </div>
                                            <div>
                                                <div class="text-sm font-medium text-gray-900">{{ $bahan->nama_bahan }}</div>
                                                <div class="text-xs text-gray-500">{{ $bahan->supplier->nama_supplier }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-900">
                                        {{ number_format($bahan->pivot->jumlah_dibutuhkan, 3, ',', '.') }} {{ $bahan->satuan }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-900">
                                        {{ number_format($bahan->stok, 3, ',', '.') }} {{ $bahan->satuan }}
                                    </td>
                                    <td class="px-4 py-3">
                                        @if($bahan->stok >= $bahan->pivot->jumlah_dibutuhkan)
                                            @if($bahan->isLowStock())
                                                <span class="px-2 py-1 text-xs font-medium bg-yellow-100 text-yellow-800 rounded-full">
                                                    Stok Menipis
                                                </span>
                                            @else
                                                <span class="px-2 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">
                                                    Cukup
                                                </span>
                                            @endif
                                        @else
                                            <span class="px-2 py-1 text-xs font-medium bg-red-100 text-red-800 rounded-full">
                                                Tidak Cukup
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
            <div class="flex items-center justify-between">
                <a href="{{ route('admin.menubahan.menu.index') }}" 
                   class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
                <div class="flex items-center space-x-3">
                    <a href="{{ route('admin.menubahan.menu.manage-bahans', $menu->id_menu) }}" 
                       class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors">
                        <i class="fas fa-boxes mr-2"></i>Kelola Bahan
                    </a>
                    <a href="{{ route('admin.menubahan.menu.edit', $menu->id_menu) }}" 
                       class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="fas fa-edit mr-2"></i>Edit Menu
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection