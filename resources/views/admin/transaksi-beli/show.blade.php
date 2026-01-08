@extends('admin.layouts.app')

@section('header', 'Detail Transaksi Pembelian')
@section('subtitle', 'Informasi lengkap pembelian bahan dan dampaknya terhadap stok & kas')

@section('content')

<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        {{-- Header --}}
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">{{ $transaksiBeli->nomor_transaksi }}</h3>
                    <p class="text-sm text-gray-500">{{ $transaksiBeli->tanggal_beli->format('d F Y H:i:s') }}</p>
                </div>
                <div class="flex items-center space-x-3">
                    <span class="px-3 py-1 text-sm font-medium rounded-full
                        @if($transaksiBeli->metode_bayar == 'Cash') bg-green-100 text-green-800
                        @elseif($transaksiBeli->metode_bayar == 'Transfer') bg-blue-100 text-blue-800
                        @else bg-orange-100 text-orange-800
                        @endif">
                        {{ $transaksiBeli->metode_bayar }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Content --}}
        <div class="p-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                {{-- Info Transaksi --}}
                <div>
                    <h4 class="text-lg font-semibold text-gray-900 mb-4">Informasi Transaksi</h4>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">No. Transaksi:</span>
                            <span class="font-medium">{{ $transaksiBeli->nomor_transaksi }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Supplier:</span>
                            <span class="font-medium">{{ $transaksiBeli->supplier->nama_supplier }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Tanggal:</span>
                            <span class="font-medium">{{ $transaksiBeli->tanggal_beli->format('d F Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Waktu:</span>
                            <span class="font-medium">{{ $transaksiBeli->tanggal_beli->format('H:i:s') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Dibeli Oleh:</span>
                            <span class="font-medium">{{ $transaksiBeli->karyawan->nama }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Metode Bayar:</span>
                            <span class="font-medium">{{ $transaksiBeli->metode_bayar }}</span>
                        </div>
                    </div>
                </div>

                {{-- Ringkasan --}}
                <div>
                    <h4 class="text-lg font-semibold text-gray-900 mb-4">Ringkasan</h4>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Total Item:</span>
                            <span class="font-medium">{{ $transaksiBeli->details->count() }} jenis bahan</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Total Kuantitas:</span>
                            <span class="font-medium">{{ number_format($transaksiBeli->details->sum('jumlah_beli'), 3, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-lg font-semibold">
                            <span class="text-gray-900">Total Bayar:</span>
                            <span class="text-blue-600">Rp {{ number_format($transaksiBeli->total_harga, 0, ',', '.') }}</span>
                        </div>
                        @if($transaksiBeli->metode_bayar !== 'Hutang')
                            <div class="p-3 bg-green-50 border border-green-200 rounded-lg">
                                <div class="flex items-center">
                                    <i class="fas fa-check-circle text-green-600 mr-2"></i>
                                    <span class="text-green-800 text-sm font-medium">Saldo kas telah dikurangi</span>
                                </div>
                            </div>
                        @else
                            <div class="p-3 bg-orange-50 border border-orange-200 rounded-lg">
                                <div class="flex items-center">
                                    <i class="fas fa-clock text-orange-600 mr-2"></i>
                                    <span class="text-orange-800 text-sm font-medium">Pembelian dengan hutang</span>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Catatan --}}
            @if($transaksiBeli->catatan)
                <div class="mb-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                    <h5 class="font-medium text-yellow-800 mb-2">Catatan:</h5>
                    <p class="text-yellow-700">{{ $transaksiBeli->catatan }}</p>
                </div>
            @endif

            {{-- Detail Items --}}
            <div>
                <h4 class="text-lg font-semibold text-gray-900 mb-4">Detail Bahan yang Dibeli</h4>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Bahan</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Jumlah Beli</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Harga Satuan</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Sub Total</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status Stok</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($transaksiBeli->details as $detail)
                                <tr>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center">
                                            <div class="w-8 h-8 bg-orange-100 rounded-full flex items-center justify-center mr-3">
                                                <i class="fas fa-box text-orange-600 text-sm"></i>
                                            </div>
                                            <div>
                                                <div class="text-sm font-medium text-gray-900">{{ $detail->bahan->nama_bahan }}</div>
                                                <div class="text-xs text-gray-500">{{ $detail->bahan->satuan }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="text-sm font-medium text-gray-900">
                                            {{ number_format($detail->jumlah_beli, 3, ',', '.') }} {{ $detail->bahan->satuan }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <span class="text-sm text-gray-900">Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <span class="text-sm font-medium text-gray-900">Rp {{ number_format($detail->sub_total, 0, ',', '.') }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <div class="text-xs">
                                            <div class="text-gray-600">Stok Saat Ini:</div>
                                            <div class="font-medium text-green-600">
                                                {{ number_format($detail->bahan->stok, 3, ',', '.') }} {{ $detail->bahan->satuan }}
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-gray-50">
                            <tr>
                                <td colspan="3" class="px-4 py-3 text-right font-medium text-gray-900">Total:</td>
                                <td class="px-4 py-3 text-right font-bold text-lg text-blue-600">
                                    Rp {{ number_format($transaksiBeli->total_harga, 0, ',', '.') }}
                                </td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            {{-- Impact Summary --}}
            <div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                <h5 class="font-medium text-blue-800 mb-2">Dampak Transaksi:</h5>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div class="flex items-center text-green-700">
                        <i class="fas fa-arrow-up mr-2"></i>
                        <span>Stok {{ $transaksiBeli->details->count() }} jenis bahan bertambah</span>
                    </div>
                    @if($transaksiBeli->metode_bayar !== 'Hutang')
                        <div class="flex items-center text-red-700">
                            <i class="fas fa-arrow-down mr-2"></i>
                            <span>Saldo kas berkurang Rp {{ number_format($transaksiBeli->total_harga, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    <div class="flex items-center text-blue-700">
                        <i class="fas fa-sync mr-2"></i>
                        <span>Status menu otomatis terupdate</span>
                    </div>
                    <div class="flex items-center text-purple-700">
                        <i class="fas fa-tag mr-2"></i>
                        <span>Harga bahan terupdate dengan harga terbaru</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
            <div class="flex items-center justify-between">
                <a href="{{ route('admin.transaksi-beli.index') }}" 
                   class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
                <div class="flex items-center space-x-3">
                    <a href="{{ route('admin.transaksi-beli.print', $transaksiBeli->id_transaksi_beli) }}" 
                       target="_blank"
                       class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                        <i class="fas fa-print mr-2"></i>Cetak Struk
                    </a>
                    <form method="POST" action="{{ route('admin.transaksi-beli.delete', $transaksiBeli->id_transaksi_beli) }}" 
                          class="inline" onsubmit="return confirm('Yakin ingin menghapus transaksi ini? Stok bahan akan dikurangi dan saldo kas akan dikembalikan.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                            <i class="fas fa-trash mr-2"></i>Hapus Transaksi
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection