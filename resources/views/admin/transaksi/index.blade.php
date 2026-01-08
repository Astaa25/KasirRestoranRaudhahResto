@extends('admin.layouts.app')

@section('header', 'Kelola Transaksi')
@section('subtitle', 'Daftar transaksi dengan otomatis pemotongan stok bahan')

@section('content')

<div class="mb-6">
    <div>
        <h1 class="text-2xl font-semibold text-gray-800">Daftar Transaksi</h1>
    </div>
</div>

<div class="bg-white rounded-lg shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-hashtag text-gray-500"></i>
                            ID
                        </div>
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-calendar text-gray-500"></i>
                            Tanggal
                        </div>
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-user text-gray-500"></i>
                            Kasir
                        </div>
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-shopping-cart text-gray-500"></i>
                            Items
                        </div>
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-money-bill-wave text-gray-500"></i>
                            Total
                        </div>
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-credit-card text-gray-500"></i>
                            Metode
                        </div>
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-cogs text-gray-500"></i>
                            Aksi
                        </div>
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($transaksis as $transaksi)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm font-medium text-gray-900">#{{ $transaksi->id_transaksi }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $transaksi->tanggal_transaksi->format('d/m/Y') }}</div>
                            <div class="text-xs text-gray-500">{{ $transaksi->tanggal_transaksi->format('H:i:s') }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-orange-100 rounded-full flex items-center justify-center mr-3">
                                    <i class="fas fa-user text-orange-600 text-sm"></i>
                                </div>
                                <span class="text-sm text-gray-900">{{ $transaksi->karyawan->nama }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">{{ $transaksi->details->count() }} item</div>
                            <div class="text-xs text-gray-500">
                                {{ $transaksi->details->sum('jumlah') }} porsi total
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm font-medium text-gray-900">
                                Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs font-medium rounded-full
                                @if($transaksi->metode_bayar == 'Cash') bg-green-100 text-green-800
                                @elseif($transaksi->metode_bayar == 'Transfer') bg-blue-100 text-blue-800
                                @else bg-purple-100 text-purple-800
                                @endif">
                                {{ $transaksi->metode_bayar }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('admin.transaksi.show', $transaksi->id_transaksi) }}" 
                                   class="text-blue-600 hover:text-blue-900" title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.transaksi.delete', $transaksi->id_transaksi) }}" 
                                      class="inline" onsubmit="return confirm('Yakin ingin menghapus transaksi ini? Stok bahan akan dikembalikan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                            <div class="py-8">
                                <i class="fas fa-receipt text-4xl text-gray-300 mb-4"></i>
                                <p>Belum ada transaksi</p>
                                <a href="{{ route('admin.transaksi.create') }}" class="text-orange-600 hover:text-orange-800 mt-2 inline-block">
                                    Buat transaksi pertama
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($transaksis->hasPages())
        @include('components.custom-pagination', ['paginator' => $transaksis])
    @endif
</div>

@endsection