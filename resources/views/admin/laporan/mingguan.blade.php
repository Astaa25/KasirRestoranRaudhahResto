@extends('admin.layouts.app')

@section('header', 'Laporan Mingguan')
@section('subtitle', 'Laporan transaksi per minggu')

@section('content')

{{-- Filter Form --}}
<div class="bg-white rounded-lg shadow-sm p-6 mb-6">
    <form method="GET" action="{{ route('admin.laporan.mingguan') }}" class="flex items-center gap-4">
        <div class="flex-1">
            <label for="minggu" class="block text-sm font-medium text-gray-700 mb-2">Pilih Minggu</label>
            <input type="week" id="minggu" name="minggu" value="{{ $minggu }}" 
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
        </div>
        <div class="flex gap-2 pt-6">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                <i class="fas fa-search mr-2"></i>Filter
            </button>
            <a href="{{ route('admin.laporan.mingguan', ['minggu' => $minggu, 'print' => 'pdf']) }}" 
               class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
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
                <i class="fas fa-calendar-day text-lg"></i>
            </div>
            <div class="ml-3 min-w-0 flex-1">
                <p class="text-xs font-medium text-gray-600 truncate">Hari Terbaik</p>
                <p class="text-sm font-semibold text-gray-900 truncate">
                    {{ $summary['hari_terbaik'] ? $summary['hari_terbaik']['hari'] : 'Tidak ada' }}
                </p>
                @if($summary['hari_terbaik'])
                    <p class="text-xs text-gray-500">Rp {{ number_format($summary['hari_terbaik']['total_pendapatan'], 0, ',', '.') }}</p>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Daily Summary --}}
<div class="bg-white rounded-lg shadow-sm mb-6">
    <div class="p-6 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900">Ringkasan Harian - {{ $startDate->format('d F Y') }} s/d {{ $endDate->format('d F Y') }}</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hari</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Transaksi</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pendapatan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pengeluaran</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Keuntungan Bersih</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($dailyData as $day)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $day['hari'] }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ \Carbon\Carbon::parse($day['tanggal'])->format('d/m/Y') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $day['total_transaksi'] }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-green-600">
                            Rp {{ number_format($day['total_pendapatan'], 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-red-600">
                            Rp {{ number_format($day['total_pengeluaran'], 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium {{ $day['keuntungan_bersih'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                            Rp {{ number_format($day['keuntungan_bersih'], 0, ',', '.') }}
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
        <h3 class="text-lg font-semibold text-gray-900">Detail Transaksi</h3>
    </div>
    <div class="overflow-x-auto">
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
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $index + 1 }}</td>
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
                            Tidak ada transaksi pada minggu ini
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection