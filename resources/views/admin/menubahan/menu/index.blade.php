@extends('admin.layouts.app')

@section('header', 'Kelola Menu')
@section('subtitle', 'Daftar menu dengan status berdasarkan ketersediaan bahan')

@section('content')

<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-semibold text-gray-800">Daftar Menu</h1>
    </div>
    <a href="{{ route('admin.menubahan.menu.create') }}" class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-lg transition-colors">
        <i class="fas fa-plus mr-2"></i>Tambah Menu
    </a>
</div>

{{-- Modern Table --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gradient-to-r from-gray-50 to-gray-100 border-b border-gray-200">
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-utensils text-gray-500"></i>
                            Menu
                        </div>
                    </th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider w-40">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-tags text-gray-500"></i>
                            Kategori
                        </div>
                    </th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-money-bill-wave text-gray-500"></i>
                            Harga
                        </div>
                    </th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider w-48">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-boxes text-gray-500"></i>
                            Bahan
                        </div>
                    </th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider w-36">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-check-circle text-gray-500"></i>
                            Status
                        </div>
                    </th>
                    <th class="px-6 py-4 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">
                        <div class="flex items-center justify-center gap-2">
                            <i class="fas fa-cogs text-gray-500"></i>
                            Aksi
                        </div>
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($menus as $menu)
                    <tr class="hover:bg-gray-50 transition-colors duration-200">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-orange-500 rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <div class="text-sm font-semibold text-gray-900">{{ $menu->nama_menu }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 w-40">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-orange-100 text-orange-800 whitespace-nowrap">
                                <i class="fas fa-tags text-orange-600 mr-1"></i>
                                {{ $menu->kategori->nama_kategori }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-semibold text-gray-900">Rp {{ number_format($menu->harga, 0, ',', '.') }}</div>
                        </td>
                        <td class="px-6 py-4 w-48">
                            <div class="flex items-center">
                                <i class="fas fa-boxes text-gray-400 mr-2"></i>
                                <span class="text-sm font-medium text-gray-900">{{ $menu->bahans->count() }}</span>
                                <span class="text-xs text-gray-500 ml-1">bahan</span>
                            </div>
                            @if($menu->bahans->count() > 0)
                                <div class="flex flex-wrap gap-1 mt-2">
                                    @foreach($menu->bahans->take(2) as $bahan)
                                        <span class="px-2 py-0.5 text-xs bg-gray-100 text-gray-600 rounded">
                                            {{ $bahan->nama_bahan }}
                                        </span>
                                    @endforeach
                                    @if($menu->bahans->count() > 2)
                                        <span class="px-2 py-0.5 text-xs bg-gray-100 text-gray-500 rounded">
                                            +{{ $menu->bahans->count() - 2 }}
                                        </span>
                                    @endif
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-4 w-36">
                            @php
                                $status = $menu->getStatus();
                                $statusColor = $menu->getStatusColor();
                                $statusText = $menu->getStatusText();
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $statusColor }} whitespace-nowrap">
                                <div class="w-1.5 h-1.5 rounded-full mr-1.5
                                    {{ $status === 'tidak_tersedia' ? 'bg-red-500' : 
                                       ($status === 'terbatas' ? 'bg-yellow-500' : 'bg-green-500') }}"></div>
                                {{ $statusText }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center space-x-2">
                                <a href="{{ route('admin.menubahan.menu.show', $menu->id_menu) }}" 
                                   class="inline-flex items-center p-2 text-blue-600 hover:text-blue-900 hover:bg-blue-50 rounded-lg transition-colors" 
                                   title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.menubahan.menu.manage-bahans', $menu->id_menu) }}" 
                                   class="inline-flex items-center p-2 text-purple-600 hover:text-purple-900 hover:bg-purple-50 rounded-lg transition-colors" 
                                   title="Kelola Bahan">
                                    <i class="fas fa-boxes"></i>
                                </a>
                                <a href="{{ route('admin.menubahan.menu.edit', $menu->id_menu) }}" 
                                   class="inline-flex items-center p-2 text-indigo-600 hover:text-indigo-900 hover:bg-indigo-50 rounded-lg transition-colors" 
                                   title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.menubahan.menu.delete', $menu->id_menu) }}" 
                                      class="inline delete-form" data-menu-name="{{ $menu->nama_menu }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="inline-flex items-center p-2 text-red-600 hover:text-red-900 hover:bg-red-50 rounded-lg transition-colors delete-btn" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                                    <i class="fas fa-hamburger text-gray-400 text-2xl"></i>
                                </div>
                                <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada menu</h3>
                                <p class="text-gray-500 mb-4">Mulai dengan menambahkan menu pertama Anda</p>
                                <a href="{{ route('admin.menubahan.menu.create') }}" class="inline-flex items-center px-4 py-2 bg-orange-500 hover:bg-orange-600 text-white rounded-lg transition-colors">
                                    <i class="fas fa-plus mr-2"></i>
                                    Tambah Menu
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle delete confirmation with red theme
    document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            
            const form = this.closest('.delete-form');
            const menuName = form.dataset.menuName;
            
            NotificationCard.confirmDelete(
                `Yakin ingin menghapus menu "${menuName}"? Tindakan ini tidak dapat dibatalkan.`,
                function() {
                    form.submit();
                },
                {
                    title: 'Konfirmasi Hapus Menu',
                    confirmText: 'Ya, Hapus',
                    cancelText: 'Batal'
                }
            );
        });
    });
});
</script>
@endpush