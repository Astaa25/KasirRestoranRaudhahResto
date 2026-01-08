@extends('admin.layouts.app')

@section('header', 'Detail Transaksi')
@section('subtitle', 'Informasi lengkap transaksi dan cetak struk ulang')

@section('content')

<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        {{-- Header --}}
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Transaksi #{{ $transaksi->id_transaksi }}</h3>
                    <p class="text-sm text-gray-500">{{ $transaksi->tanggal_transaksi->format('d F Y, H:i:s') }}</p>
                </div>
                <div class="flex items-center space-x-3">
                    <button onclick="printReceipt()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition-colors">
                        <i class="fas fa-print mr-2"></i>Cetak Struk Ulang
                    </button>
                    <span class="px-3 py-1 text-sm font-medium rounded-full
                        @if($transaksi->metode_bayar == 'Cash') bg-green-100 text-green-800
                        @elseif($transaksi->metode_bayar == 'Transfer') bg-blue-100 text-blue-800
                        @else bg-purple-100 text-purple-800
                        @endif">
                        {{ $transaksi->metode_bayar }}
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
                            <span class="text-gray-600">ID Transaksi:</span>
                            <span class="font-medium">#{{ $transaksi->id_transaksi }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Tanggal:</span>
                            <span class="font-medium">{{ $transaksi->tanggal_transaksi->format('d F Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Waktu:</span>
                            <span class="font-medium">{{ $transaksi->tanggal_transaksi->format('H:i:s') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Kasir:</span>
                            <span class="font-medium">{{ $transaksi->karyawan->nama }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Metode Bayar:</span>
                            <span class="font-medium">{{ $transaksi->metode_bayar }}</span>
                        </div>
                    </div>
                </div>

                {{-- Ringkasan --}}
                <div>
                    <h4 class="text-lg font-semibold text-gray-900 mb-4">Ringkasan</h4>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Total Item:</span>
                            <span class="font-medium">{{ $transaksi->details->count() }} jenis</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Total Porsi:</span>
                            <span class="font-medium">{{ $transaksi->details->sum('jumlah') }} porsi</span>
                        </div>
                        <div class="flex justify-between text-lg font-semibold">
                            <span class="text-gray-900">Total Bayar:</span>
                            <span class="text-blue-600">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Detail Items --}}
            <div>
                <h4 class="text-lg font-semibold text-gray-900 mb-4">Detail Pesanan</h4>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Menu</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Harga Satuan</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Sub Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($transaksi->details as $detail)
                                <tr>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center">
                                            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                                <i class="fas fa-hamburger text-blue-600 text-sm"></i>
                                            </div>
                                            <div>
                                                <div class="text-sm font-medium text-gray-900">{{ $detail->menu->nama_menu }}</div>
                                                <div class="text-xs text-gray-500">{{ $detail->menu->kategori->nama_kategori }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="text-sm font-medium text-gray-900">{{ $detail->jumlah }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <span class="text-sm text-gray-900">Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <span class="text-sm font-medium text-gray-900">Rp {{ number_format($detail->sub_total, 0, ',', '.') }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-gray-50">
                            <tr>
                                <td colspan="3" class="px-4 py-3 text-right font-medium text-gray-900">Total:</td>
                                <td class="px-4 py-3 text-right font-bold text-lg text-blue-600">
                                    Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
            <div class="flex items-center justify-between">
                <a href="{{ route('admin.transaksi.index') }}" 
                   class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
                <div class="flex items-center space-x-3">
                    <button onclick="printReceipt()" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                        <i class="fas fa-print mr-2"></i>Cetak Struk
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Hidden Receipt Template for Printing --}}
<div id="receiptTemplate" style="display: none;">
    <div style="width: 300px; font-family: monospace; font-size: 12px; line-height: 1.4;">
        <div style="text-align: center; border-bottom: 1px dashed #000; padding-bottom: 10px; margin-bottom: 10px;">
            <h2 style="margin: 0; font-size: 16px; font-weight: bold;">RAUDHAH RESTO</h2>
            <p style="margin: 5px 0 0 0; font-size: 10px;">Jl. Contoh No. 123, Kota</p>
            <p style="margin: 0; font-size: 10px;">Telp: (021) 1234-5678</p>
        </div>
        
        <div style="margin-bottom: 10px;">
            <div style="display: flex; justify-content: space-between;">
                <span>No. Transaksi:</span>
                <span>#{{ $transaksi->id_transaksi }}</span>
            </div>
            <div style="display: flex; justify-content: space-between;">
                <span>Tanggal:</span>
                <span>{{ $transaksi->tanggal_transaksi->format('d/m/Y H:i') }}</span>
            </div>
            <div style="display: flex; justify-content: space-between;">
                <span>Kasir:</span>
                <span>{{ $transaksi->karyawan->nama }}</span>
            </div>
            <div style="display: flex; justify-content: space-between;">
                <span>Pembayaran:</span>
                <span>{{ $transaksi->metode_bayar }}</span>
            </div>
        </div>
        
        <div style="border-top: 1px dashed #000; border-bottom: 1px dashed #000; padding: 10px 0; margin-bottom: 10px;">
            @foreach($transaksi->details as $detail)
                <div style="margin-bottom: 8px;">
                    <div style="font-weight: bold;">{{ $detail->menu->nama_menu }}</div>
                    <div style="display: flex; justify-content: space-between; font-size: 11px;">
                        <span>{{ $detail->jumlah }} x Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</span>
                        <span>Rp {{ number_format($detail->sub_total, 0, ',', '.') }}</span>
                    </div>
                </div>
            @endforeach
        </div>
        
        <div style="font-weight: bold; font-size: 14px; display: flex; justify-content: space-between; margin-bottom: 15px;">
            <span>TOTAL:</span>
            <span>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</span>
        </div>
        
        <div style="text-align: center; font-size: 10px; border-top: 1px dashed #000; padding-top: 10px;">
            <p style="margin: 0;">Terima kasih atas kunjungan Anda!</p>
            <p style="margin: 5px 0 0 0;">Selamat menikmati hidangan</p>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function printReceipt() {
    const receiptContent = document.getElementById('receiptTemplate').innerHTML;
    const printWindow = window.open('', '_blank', 'width=400,height=600');
    
    printWindow.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>Struk Transaksi #{{ $transaksi->id_transaksi }}</title>
            <style>
                body { 
                    margin: 0; 
                    padding: 20px; 
                    font-family: 'Courier New', monospace; 
                }
                @media print {
                    body { margin: 0; padding: 10px; }
                }
            </style>
        </head>
        <body>
            ${receiptContent}
        </body>
        </html>
    `);
    
    printWindow.document.close();
    printWindow.focus();
    
    // Auto print after content loads
    printWindow.onload = function() {
        printWindow.print();
        printWindow.close();
    };
}
</script>
@endpush