<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Bulanan - {{ $startDate->format('F Y') }}</title>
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
        .text-center {
            text-align: center;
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
        <h2>LAPORAN BULANAN</h2>
        <p>Periode: {{ $startDate->format('F Y') }}</p>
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
            <h3>Minggu Terbaik</h3>
            <p>Minggu {{ $summary['minggu_terbaik']['minggu'] ?? '-' }}</p>
        </div>
    </div>

    <h3>Ringkasan Mingguan</h3>
    <table>
        <thead>
            <tr>
                <th>Minggu</th>
                <th>Periode</th>
                <th class="text-center">Total Transaksi</th>
                <th class="text-right">Pendapatan</th>
                <th class="text-right">Pengeluaran</th>
                <th class="text-right">Keuntungan Bersih</th>
            </tr>
        </thead>
        <tbody>
            @foreach($weeklyData as $week)
                <tr>
                    <td>Minggu {{ $week['minggu'] }}</td>
                    <td>{{ $week['periode'] }}</td>
                    <td class="text-center">{{ $week['total_transaksi'] }}</td>
                    <td class="text-right" style="color: #16a34a;">Rp {{ number_format($week['total_pendapatan'], 0, ',', '.') }}</td>
                    <td class="text-right" style="color: #dc2626;">Rp {{ number_format($week['total_pengeluaran'], 0, ',', '.') }}</td>
                    <td class="text-right" style="color: {{ $week['keuntungan_bersih'] >= 0 ? '#16a34a' : '#dc2626' }};">
                        Rp {{ number_format($week['keuntungan_bersih'], 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if($transaksis->count() > 0)
        <h3 style="margin-top: 30px;">Detail Transaksi</h3>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Waktu</th>
                    <th>Kasir</th>
                    <th>Menu</th>
                    <th>Jumlah</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaksis->take(100) as $index => $transaksi)
                    @foreach($transaksi->details as $detailIndex => $detail)
                        <tr>
                            @if($detailIndex == 0)
                                <td rowspan="{{ $transaksi->details->count() }}">{{ $index + 1 }}</td>
                                <td rowspan="{{ $transaksi->details->count() }}">{{ $transaksi->tanggal_transaksi->format('d/m/Y') }}</td>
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
                @if($transaksis->count() > 100)
                    <tr>
                        <td colspan="7" class="text-center" style="font-style: italic; color: #666;">
                            ... dan {{ $transaksis->count() - 100 }} transaksi lainnya
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    @endif

    @if($transaksiBelis->count() > 0)
        <h3 style="margin-top: 30px;">Transaksi Pembelian Bahan</h3>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Waktu</th>
                    <th>Petugas</th>
                    <th>Supplier</th>
                    <th>Bahan</th>
                    <th>Jumlah</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaksiBelis->take(50) as $index => $transaksiBeli)
                    @foreach($transaksiBeli->details as $detailIndex => $detail)
                        <tr>
                            @if($detailIndex == 0)
                                <td rowspan="{{ $transaksiBeli->details->count() }}">{{ $index + 1 }}</td>
                                <td rowspan="{{ $transaksiBeli->details->count() }}">{{ $transaksiBeli->tanggal_beli->format('d/m/Y') }}</td>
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
                @if($transaksiBelis->count() > 50)
                    <tr>
                        <td colspan="8" class="text-center" style="font-style: italic; color: #666;">
                            ... dan {{ $transaksiBelis->count() - 50 }} transaksi pembelian lainnya
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    @endif

    <div class="footer">
        <p>Raudhah Resto - Laporan ini digenerate secara otomatis oleh sistem</p>
    </div>
</body>
</html>