@extends('admin.layouts.app')

@section('header', 'Laporan Tahunan')
@section('subtitle', 'Laporan transaksi per tahun')

@section('content')

{{-- Filter Form --}}
<div class="bg-white rounded-lg shadow-sm p-6 mb-6">
    <form method="GET" action="{{ route('admin.laporan.tahunan') }}" class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
        <div class="flex-1 w-full sm:w-auto">
            <label for="tahun" class="block text-sm font-medium text-gray-700 mb-2">Pilih Tahun</label>
            <select id="tahun" name="tahun" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                @for($year = now()->year; $year >= 2020; $year--)
                    <option value="{{ $year }}" {{ $tahun == $year ? 'selected' : '' }}>{{ $year }}</option>
                @endfor
            </select>
        </div>
        <div class="flex flex-col sm:flex-row gap-2 pt-0 sm:pt-6 w-full sm:w-auto">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                <i class="fas fa-search mr-2"></i>Filter
            </button>
            <a href="{{ route('admin.laporan.tahunan', ['tahun' => $tahun, 'print' => 'pdf']) }}" 
               class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors text-center">
                <i class="fas fa-file-pdf mr-2"></i>Cetak PDF
            </a>
        </div>
    </form>
</div>

{{-- Summary Cards --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
    <div class="bg-white rounded-lg shadow-sm p-4">
        <div class="flex items-center">
            <div class="p-2 rounded-full bg-blue-100 text-blue-600 flex-shrink-0">
                <i class="fas fa-receipt text-lg"></i>
            </div>
            <div class="ml-3 min-w-0 flex-1">
                <p class="text-xs font-medium text-gray-600 truncate">Total Transaksi</p>
                <p class="text-lg font-semibold text-gray-900">{{ $summary['total_transaksi'] }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm p-4">
        <div class="flex items-center">
            <div class="p-2 rounded-full bg-green-100 text-green-600 flex-shrink-0">
                <i class="fas fa-money-bill-wave text-lg"></i>
            </div>
            <div class="ml-3 min-w-0 flex-1">
                <p class="text-xs font-medium text-gray-600 truncate">Total Pendapatan</p>
                <p class="text-sm font-semibold text-gray-900">Rp {{ number_format($summary['total_pendapatan'], 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm p-4">
        <div class="flex items-center">
            <div class="p-2 rounded-full bg-red-100 text-red-600 flex-shrink-0">
                <i class="fas fa-shopping-cart text-lg"></i>
            </div>
            <div class="ml-3 min-w-0 flex-1">
                <p class="text-xs font-medium text-gray-600 truncate">Total Pengeluaran</p>
                <p class="text-sm font-semibold text-gray-900">Rp {{ number_format($summary['total_pengeluaran'], 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm p-4">
        <div class="flex items-center">
            <div class="p-2 rounded-full bg-{{ $summary['keuntungan_bersih'] >= 0 ? 'green' : 'red' }}-100 text-{{ $summary['keuntungan_bersih'] >= 0 ? 'green' : 'red' }}-600 flex-shrink-0">
                <i class="fas fa-chart-line text-lg"></i>
            </div>
            <div class="ml-3 min-w-0 flex-1">
                <p class="text-xs font-medium text-gray-600 truncate">Keuntungan Bersih</p>
                <p class="text-sm font-semibold text-gray-900">Rp {{ number_format($summary['keuntungan_bersih'], 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm p-4">
        <div class="flex items-center">
            <div class="p-2 rounded-full bg-orange-100 text-orange-600 flex-shrink-0">
                <i class="fas fa-calendar-alt text-lg"></i>
            </div>
            <div class="ml-3 min-w-0 flex-1">
                <p class="text-xs font-medium text-gray-600 truncate">Bulan Terbaik</p>
                <p class="text-sm font-semibold text-gray-900 truncate">
                    {{ $summary['bulan_terbaik'] ? $summary['bulan_terbaik']['bulan'] : 'Tidak ada' }}
                </p>
                @if($summary['bulan_terbaik'])
                    <p class="text-xs text-gray-500">Rp {{ number_format($summary['bulan_terbaik']['total_pendapatan'], 0, ',', '.') }}</p>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Monthly Summary --}}
<div class="bg-white rounded-lg shadow-sm mb-6">
    <div class="p-6 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900">Ringkasan Bulanan - {{ $tahun }}</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 lg:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bulan</th>
                    <th class="px-4 lg:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Transaksi</th>
                    <th class="px-4 lg:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pendapatan</th>
                    <th class="px-4 lg:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pengeluaran</th>
                    <th class="px-4 lg:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Keuntungan Bersih</th>
                    <th class="px-4 lg:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Persentase</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($monthlyData as $month)
                    <tr>
                        <td class="px-4 lg:px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $month['bulan'] }}</td>
                        <td class="px-4 lg:px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $month['total_transaksi'] }}</td>
                        <td class="px-4 lg:px-6 py-4 whitespace-nowrap text-sm font-medium text-green-600">
                            Rp {{ number_format($month['total_pendapatan'], 0, ',', '.') }}
                        </td>
                        <td class="px-4 lg:px-6 py-4 whitespace-nowrap text-sm font-medium text-red-600">
                            Rp {{ number_format($month['total_pengeluaran'], 0, ',', '.') }}
                        </td>
                        <td class="px-4 lg:px-6 py-4 whitespace-nowrap text-sm font-medium {{ $month['keuntungan_bersih'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                            Rp {{ number_format($month['keuntungan_bersih'], 0, ',', '.') }}
                        </td>
                        <td class="px-4 lg:px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            @if($summary['keuntungan_bersih'] > 0)
                                {{ number_format(($month['keuntungan_bersih'] / $summary['keuntungan_bersih']) * 100, 1) }}%
                            @else
                                0%
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Transactions Table --}}
<div class="bg-white rounded-lg shadow-sm">
    <div class="p-6 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900">Detail Transaksi (20 per halaman)</h3>
    </div>
    
    {{-- Desktop Table --}}
    <div class="hidden md:block overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kasir</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Items</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Metode Bayar</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($transaksis as $index => $transaksi)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ ($transaksis->currentPage() - 1) * $transaksis->perPage() + $index + 1 }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $transaksi->tanggal_transaksi->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $transaksi->karyawan->nama }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">
                            @foreach($transaksi->details as $detail)
                                <div>{{ $detail->menu->nama_menu }} ({{ $detail->jumlah }}x)</div>
                            @endforeach
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs font-medium rounded-full 
                                {{ $transaksi->metode_bayar == 'Cash' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                {{ $transaksi->metode_bayar }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                            Tidak ada transaksi pada tahun ini
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Mobile Cards --}}
    <div class="md:hidden">
        @forelse($transaksis as $index => $transaksi)
            <div class="border-b border-gray-200 p-4">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <div class="text-sm font-medium text-gray-900">
                            #{{ ($transaksis->currentPage() - 1) * $transaksis->perPage() + $index + 1 }}
                        </div>
                        <div class="text-xs text-gray-500">
                            {{ $transaksi->tanggal_transaksi->format('d/m/Y H:i') }}
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-sm font-medium text-gray-900">
                            Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
                        </div>
                        <span class="inline-block px-2 py-1 text-xs font-medium rounded-full mt-1
                            {{ $transaksi->metode_bayar == 'Cash' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                            {{ $transaksi->metode_bayar }}
                        </span>
                    </div>
                </div>
                <div class="text-sm text-gray-600 mb-2">
                    <i class="fas fa-user mr-1"></i>{{ $transaksi->karyawan->nama }}
                </div>
                <div class="text-sm text-gray-900">
                    <div class="font-medium mb-1">Items:</div>
                    @foreach($transaksi->details as $detail)
                        <div class="text-xs text-gray-600">• {{ $detail->menu->nama_menu }} ({{ $detail->jumlah }}x)</div>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="p-8 text-center text-gray-500">
                <i class="fas fa-receipt text-4xl mb-4 text-gray-300"></i>
                <p>Tidak ada transaksi pada tahun ini</p>
            </div>
        @endforelse
    </div>
    
    {{-- Pagination --}}
    @if($transaksis->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="text-sm text-gray-700 order-2 sm:order-1">
                    Menampilkan {{ $transaksis->firstItem() }} sampai {{ $transaksis->lastItem() }} dari {{ $transaksis->total() }} transaksi
                </div>
                <div class="flex flex-wrap justify-center gap-1 order-1 sm:order-2">
                    {{-- Previous Page Link --}}
                    @if ($transaksis->onFirstPage())
                        <span class="px-3 py-2 text-sm text-gray-400 bg-gray-100 rounded-lg cursor-not-allowed">
                            <i class="fas fa-chevron-left mr-1"></i><span class="hidden sm:inline">Sebelumnya</span>
                        </span>
                    @else
                        <a href="{{ $transaksis->appends(request()->query())->previousPageUrl() }}" 
                           class="px-3 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                            <i class="fas fa-chevron-left mr-1"></i><span class="hidden sm:inline">Sebelumnya</span>
                        </a>
                    @endif

                    {{-- Pagination Elements --}}
                    @php
                        $start = max(1, $transaksis->currentPage() - 2);
                        $end = min($transaksis->lastPage(), $transaksis->currentPage() + 2);
                    @endphp

                    @if($start > 1)
                        <a href="{{ $transaksis->appends(request()->query())->url(1) }}" 
                           class="px-3 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                            1
                        </a>
                        @if($start > 2)
                            <span class="px-3 py-2 text-sm text-gray-500">...</span>
                        @endif
                    @endif

                    @for($page = $start; $page <= $end; $page++)
                        @if ($page == $transaksis->currentPage())
                            <span class="px-3 py-2 text-sm text-white bg-blue-600 rounded-lg">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $transaksis->appends(request()->query())->url($page) }}" 
                               class="px-3 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                                {{ $page }}
                            </a>
                        @endif
                    @endfor

                    @if($end < $transaksis->lastPage())
                        @if($end < $transaksis->lastPage() - 1)
                            <span class="px-3 py-2 text-sm text-gray-500">...</span>
                        @endif
                        <a href="{{ $transaksis->appends(request()->query())->url($transaksis->lastPage()) }}" 
                           class="px-3 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                            {{ $transaksis->lastPage() }}
                        </a>
                    @endif

                    {{-- Next Page Link --}}
                    @if ($transaksis->hasMorePages())
                        <a href="{{ $transaksis->appends(request()->query())->nextPageUrl() }}" 
                           class="px-3 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                            <span class="hidden sm:inline">Selanjutnya</span><i class="fas fa-chevron-right ml-1"></i>
                        </a>
                    @else
                        <span class="px-3 py-2 text-sm text-gray-400 bg-gray-100 rounded-lg cursor-not-allowed">
                            <span class="hidden sm:inline">Selanjutnya</span><i class="fas fa-chevron-right ml-1"></i>
                        </span>
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>

@endsection