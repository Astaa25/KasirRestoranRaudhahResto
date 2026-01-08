<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembelian - {{ $transaksiBeli->nomor_transaksi }}</title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            margin: 0;
            padding: 20px;
            background: white;
        }
        .struk {
            width: 300px;
            margin: 0 auto;
            border: 1px solid #000;
            padding: 10px;
        }
        .header {
            text-align: center;
            border-bottom: 1px dashed #000;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }
        .header h2 {
            margin: 0;
            font-size: 16px;
        }
        .info {
            margin-bottom: 10px;
            border-bottom: 1px dashed #000;
            padding-bottom: 10px;
        }
        .info div {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2px;
        }
        .items {
            margin-bottom: 10px;
        }
        .item {
            margin-bottom: 5px;
            border-bottom: 1px dotted #ccc;
            padding-bottom: 3px;
        }
        .item-name {
            font-weight: bold;
        }
        .item-details {
            display: flex;
            justify-content: space-between;
            font-size: 11px;
        }
        .total {
            border-top: 1px solid #000;
            padding-top: 5px;
            font-weight: bold;
            text-align: right;
        }
        .footer {
            text-align: center;
            margin-top: 10px;
            border-top: 1px dashed #000;
            padding-top: 10px;
            font-size: 10px;
        }
        @media print {
            body { margin: 0; padding: 0; }
            .struk { border: none; }
        }
    </style>
</head>
<body>
    <div class="struk">
        <div class="header">
            <h2>RAUDHAH RESTO</h2>
            <div>STRUK PEMBELIAN BAHAN</div>
        </div>

        <div class="info">
            <div>
                <span>No. Transaksi:</span>
                <span>{{ $transaksiBeli->nomor_transaksi }}</span>
            </div>
            <div>
                <span>Tanggal:</span>
                <span>{{ $transaksiBeli->tanggal_beli->format('d/m/Y H:i:s') }}</span>
            </div>
            <div>
                <span>Supplier:</span>
                <span>{{ $transaksiBeli->supplier->nama_supplier }}</span>
            </div>
            <div>
                <span>Dibeli Oleh:</span>
                <span>{{ $transaksiBeli->karyawan->nama }}</span>
            </div>
            <div>
                <span>Metode Bayar:</span>
                <span>{{ $transaksiBeli->metode_bayar }}</span>
            </div>
        </div>

        <div class="items">
            @foreach($transaksiBeli->details as $detail)
                <div class="item">
                    <div class="item-name">{{ $detail->bahan->nama_bahan }}</div>
                    <div class="item-details">
                        <span>{{ number_format($detail->jumlah_beli, 3, ',', '.') }} {{ $detail->bahan->satuan }}</span>
                        <span>@ Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</span>
                        <span>Rp {{ number_format($detail->sub_total, 0, ',', '.') }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="total">
            <div style="display: flex; justify-content: space-between;">
                <span>TOTAL:</span>
                <span>Rp {{ number_format($transaksiBeli->total_harga, 0, ',', '.') }}</span>
            </div>
        </div>

        @if($transaksiBeli->catatan)
            <div style="margin-top: 10px; font-size: 10px;">
                <strong>Catatan:</strong> {{ $transaksiBeli->catatan }}
            </div>
        @endif

        <div class="footer">
            <div>Terima kasih atas kerjasamanya</div>
            <div>{{ now()->format('d/m/Y H:i:s') }}</div>
        </div>
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>