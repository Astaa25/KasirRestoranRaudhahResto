<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Harian - {{ $tanggal }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 20px;
        }
        
        /* Page break handling */
        @page {
            margin: 20px;
            size: A4;
        }
        
        .page-break {
            page-break-before: always;
        }
        
        .avoid-break {
            page-break-inside: avoid;
        }
        
        table {
            page-break-inside: auto;
        }
        
        tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }
        
        thead {
            display: table-header-group;
        }
        
        tfoot {
            display: table-footer-group;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 20px;
            color: #333;
            font-weight: bold;
        }
        .header h2 {
            margin: 5px 0;
            font-size: 16px;
            color: #666;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .summary {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }
        .summary-item {
            display: table-cell;
            width: 20%;
            text-align: center;
            padding: 10px;
            border: 1px solid #ddd;
        }
        .summary-item h3 {
            margin: 0;
            font-size: 14px;
            color: #333;
        }
        .summary-item p {
            margin: 5px 0 0 0;
            font-size: 16px;
            font-weight: bold;
            color: #2563eb;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>RAUDHAH RESTO</h1>
        <h2>LAPORAN HARIAN</h2>
        <p>Tanggal: {{ \Carbon\Carbon::parse($tanggal)->format('d F Y') }}</p>
        <p>Dicetak pada: {{ now()->format('d F Y H:i:s') }}</p>
    </div>

    <div class="summary">
        <div class="summary-item">
            <h3>Total Transaksi</h3>
            <p>{{ $summary['total_transaksi'] }}</p>
        </div>
        <div class="summary-item">
            <h3>Total Pendapatan</h3>
            <p>Rp {{ number_format($summary['total_pendapatan'], 0, ',', '.') }}</p>
        </div>
        <div class="summary-item">
            <h3>Total Pengeluaran</h3>
            <p>Rp {{ number_format($summary['total_pengeluaran'], 0, ',', '.') }}</p>
        </div>
        <div class="summary-item">
            <h3>Keuntungan Bersih</h3>
            <p>Rp {{ number_format($summary['keuntungan_bersih'], 0, ',', '.') }}</p>
        </div>
        <div class="summary-item">
            <h3>Menu Terlaris</h3>
            <p>{{ $summary['menu_terlaris']['menu']['nama_menu'] ?? '-' }}</p>
        </div>
    </div>

    <h3>Transaksi Penjualan</h3>
    @if($transaksis->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Waktu</th>
                    <th>Kasir</th>
                    <th>Menu</th>
                    <th>Jumlah</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaksis as $index => $transaksi)
                    @foreach($transaksi->details as $detailIndex => $detail)
                        <tr>
                            @if($detailIndex == 0)
                                <td rowspan="{{ $transaksi->details->count() }}">{{ $index + 1 }}</td>
                                <td rowspan="{{ $transaksi->details->count() }}">{{ $transaksi->tanggal_transaksi->format('H:i:s') }}</td>
                                <td rowspan="{{ $transaksi->details->count() }}">{{ $transaksi->karyawan->nama }}</td>
                            @endif
                            <td>{{ $detail->menu->nama_menu }}</td>
                            <td>{{ $detail->jumlah }}</td>
                            @if($detailIndex == 0)
                                <td rowspan="{{ $transaksi->details->count() }}" class="text-right">
                                    Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
                                </td>
                            @endif
                        </tr>
                    @endforeach
                @endforeach
            </tbody>
        </table>
    @else
        <p style="text-align: center; margin: 40px 0; color: #666;">Tidak ada transaksi penjualan pada tanggal ini.</p>
    @endif

    <h3 style="margin-top: 30px;">Transaksi Pembelian Bahan</h3>
    {{-- Debug info --}}
    <!-- Debug: Total transaksi beli = {{ $transaksiBelis->count() }} -->
    @if($transaksiBelis->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Waktu</th>
                    <th>Petugas</th>
                    <th>Supplier</th>
                    <th>Bahan</th>
                    <th>Jumlah</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaksiBelis as $index => $transaksiBeli)
                    @foreach($transaksiBeli->details as $detailIndex => $detail)
                        <tr>
                            @if($detailIndex == 0)
                                <td rowspan="{{ $transaksiBeli->details->count() }}">{{ $index + 1 }}</td>
                                <td rowspan="{{ $transaksiBeli->details->count() }}">{{ $transaksiBeli->tanggal_beli->format('H:i:s') }}</td>
                                <td rowspan="{{ $transaksiBeli->details->count() }}">{{ $transaksiBeli->karyawan->nama }}</td>
                                <td rowspan="{{ $transaksiBeli->details->count() }}">{{ $transaksiBeli->supplier->nama_supplier }}</td>
                            @endif
                            <td>{{ $detail->bahan->nama_bahan }}</td>
                            <td>{{ number_format($detail->jumlah, 3, ',', '.') }} {{ $detail->bahan->satuan }}</td>
                            @if($detailIndex == 0)
                                <td rowspan="{{ $transaksiBeli->details->count() }}" class="text-right" style="color: #dc2626;">
                                    -Rp {{ number_format($transaksiBeli->total_harga, 0, ',', '.') }}
                                </td>
                            @endif
                        </tr>
                    @endforeach
                @endforeach
            </tbody>
        </table>
    @else
        <p style="text-align: center; margin: 40px 0; color: #666;">Tidak ada transaksi pembelian pada tanggal ini.</p>
    @endif

    <div class="footer">
        <p>Raudhah Resto - Laporan ini digenerate secara otomatis oleh sistem</p>
    </div>
</body>
</html>