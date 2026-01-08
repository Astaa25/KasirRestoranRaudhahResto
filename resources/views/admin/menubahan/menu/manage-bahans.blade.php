@extends('admin.layouts.app')

@section('header', 'Kelola Bahan Menu')
@section('subtitle', 'Atur bahan-bahan yang dibutuhkan untuk ' . $menu->nama_menu)

@section('content')

<div class="max-w-6xl mx-auto">
    {{-- Menu Info --}}
    <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                    <i class="fas fa-hamburger text-blue-600 text-xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">{{ $menu->nama_menu }}</h3>
                    <p class="text-sm text-gray-500">{{ $menu->kategori->nama_kategori }} • Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>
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
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Current Bahans --}}
        <div class="bg-white rounded-lg shadow-sm">
            <div class="px-6 py-4 border-b border-gray-200">
                <h4 class="text-lg font-semibold text-gray-900">Bahan Saat Ini</h4>
                <p class="text-sm text-gray-500">{{ $menu->bahans->count() }} bahan digunakan</p>
            </div>
            <div class="p-6">
                @if($menu->bahans->count() > 0)
                    <div class="space-y-3">
                        @foreach($menu->bahans as $bahan)
                            <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-orange-100 rounded-full flex items-center justify-center mr-3">
                                        <i class="fas fa-box text-orange-600 text-sm"></i>
                                    </div>
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">{{ $bahan->nama_bahan }}</div>
                                        <div class="text-xs text-gray-500">
                                            Butuh: {{ number_format($bahan->pivot->jumlah_dibutuhkan, 3, ',', '.') }} {{ $bahan->satuan }} 
                                            | Stok: {{ number_format($bahan->stok, 3, ',', '.') }} {{ $bahan->satuan }}
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-2">
                                    @if($bahan->stok >= $bahan->pivot->jumlah_dibutuhkan)
                                        @if($bahan->isLowStock())
                                            <span class="px-2 py-1 text-xs bg-yellow-100 text-yellow-800 rounded">Menipis</span>
                                        @else
                                            <span class="px-2 py-1 text-xs bg-green-100 text-green-800 rounded">Cukup</span>
                                        @endif
                                    @else
                                        <span class="px-2 py-1 text-xs bg-red-100 text-red-800 rounded">Kurang</span>
                                    @endif
                                    <form method="POST" action="{{ route('admin.menubahan.menu.remove-bahan', [$menu->id_menu, $bahan->id_bahan]) }}" 
                                          class="inline" onsubmit="return confirm('Yakin ingin menghapus bahan ini dari menu?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800" title="Hapus">
                                            <i class="fas fa-trash text-sm"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <i class="fas fa-box-open text-4xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500">Belum ada bahan yang ditambahkan</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Add New Bahan --}}
        <div class="bg-white rounded-lg shadow-sm">
            <div class="px-6 py-4 border-b border-gray-200">
                <h4 class="text-lg font-semibold text-gray-900">Tambah Bahan</h4>
                <p class="text-sm text-gray-500">Pilih bahan yang belum digunakan</p>
            </div>
            <div class="p-6">
                @if($availableBahans->count() > 0)
                    <form method="POST" action="{{ route('admin.menubahan.menu.add-bahan', $menu->id_menu) }}">
                        @csrf
                        <div class="space-y-4">
                            <div>
                                <label for="id_bahan" class="block text-sm font-medium text-gray-700 mb-2">Pilih Bahan</label>
                                <select id="id_bahan" name="id_bahan" 
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                                    <option value="">-- Pilih Bahan --</option>
                                    @foreach($availableBahans as $bahan)
                                        <option value="{{ $bahan->id_bahan }}">
                                            {{ $bahan->nama_bahan }} (Stok: {{ number_format($bahan->stok, 3, ',', '.') }} {{ $bahan->satuan }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div>
                                <label for="jumlah_dibutuhkan" class="block text-sm font-medium text-gray-700 mb-2">Jumlah Dibutuhkan</label>
                                <input type="number" id="jumlah_dibutuhkan" name="jumlah_dibutuhkan" 
                                       step="0.001" min="0.001" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                       placeholder="0.000" required>
                            </div>
                            
                            <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition-colors">
                                <i class="fas fa-plus mr-2"></i>Tambah Bahan
                            </button>
                        </div>
                    </form>
                @else
                    <div class="text-center py-8">
                        <i class="fas fa-check-circle text-4xl text-green-300 mb-4"></i>
                        <p class="text-gray-500">Semua bahan sudah ditambahkan ke menu ini</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Actions --}}
    <div class="mt-6 flex items-center justify-between">
        <a href="{{ route('admin.menubahan.menu.show', $menu->id_menu) }}" 
           class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Detail
        </a>
        <div class="flex items-center space-x-3">
            <a href="{{ route('admin.menubahan.menu.index') }}" 
               class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                <i class="fas fa-list mr-2"></i>Daftar Menu
            </a>
            <a href="{{ route('admin.menubahan.menu.edit', $menu->id_menu) }}" 
               class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                <i class="fas fa-edit mr-2"></i>Edit Menu
            </a>
        </div>
    </div>
</div>

@endsection