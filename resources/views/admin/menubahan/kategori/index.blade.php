@extends('admin.layouts.app')

@section('header', 'Kategori Menu')
@section('subtitle', 'Kelola kategori untuk mengorganisir menu restoran')

@section('content')

<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-semibold text-gray-800">Kategori Menu</h1>
    </div>
    <a href="{{ route('admin.menubahan.kategori.create') }}" class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-lg transition-colors">
        <i class="fas fa-plus mr-2"></i>Tambah Kategori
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
                            <i class="fas fa-tags text-gray-500"></i>
                            Kategori
                        </div>
                    </th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-hamburger text-gray-500"></i>
                            Menu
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
                @forelse($kategoris as $kategori)
                    <tr class="hover:bg-gray-50 transition-colors duration-200">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-orange-500 rounded-lg flex items-center justify-center mr-4">
                                    <i class="fas fa-tags text-white"></i>
                                </div>
                                <div>
                                    <div class="text-sm font-semibold text-gray-900">{{ $kategori->nama_kategori }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <div class="flex-1">
                                    <div class="flex items-center justify-between text-xs text-gray-600 mb-1">
                                        <span>Total Menu</span>
                                        <span class="font-semibold">{{ $kategori->menus_count ?? 0 }}</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                        @php
                                            $maxMenus = $kategoris->max('menus_count') ?: 1;
                                            $percentage = (($kategori->menus_count ?? 0) / $maxMenus) * 100;
                                        @endphp
                                        <div class="bg-gradient-to-r from-orange-500 to-red-600 h-2 rounded-full transition-all duration-500" 
                                             style="width: {{ $percentage }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center space-x-2">
                                <a href="{{ route('admin.menubahan.kategori.edit', $kategori->id_kategori) }}" 
                                   class="inline-flex items-center p-2 text-indigo-600 hover:text-indigo-900 hover:bg-indigo-50 rounded-lg transition-colors" 
                                   title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.menubahan.kategori.delete', $kategori->id_kategori) }}" 
                                      class="inline delete-form" data-kategori-name="{{ $kategori->nama_kategori }}">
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
                        <td colspan="3" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                                    <i class="fas fa-tags text-gray-400 text-2xl"></i>
                                </div>
                                <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada kategori</h3>
                                <p class="text-gray-500 mb-4">Mulai dengan menambahkan kategori pertama Anda</p>
                                <a href="{{ route('admin.menubahan.kategori.create') }}" class="inline-flex items-center px-4 py-2 bg-orange-500 hover:bg-orange-600 text-white rounded-lg transition-colors">
                                    <i class="fas fa-plus mr-2"></i>
                                    Tambah Kategori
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
            const kategoriName = form.dataset.kategoriName;
            
            NotificationCard.confirmDelete(
                `Yakin ingin menghapus kategori "${kategoriName}"? Tindakan ini tidak dapat dibatalkan.`,
                function() {
                    form.submit();
                },
                {
                    title: 'Konfirmasi Hapus Kategori',
                    confirmText: 'Ya, Hapus',
                    cancelText: 'Batal'
                }
            );
        });
    });
});
</script>
@endpush