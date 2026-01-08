<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Transaksi #{{ $transaksi->id_transaksi }} - Updated {{ now()->format('Y-m-d H:i:s') }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Courier New', monospace;
            font-size: 11px;
            line-height: 1.3;
            background: white;
            color: #333;
            width: 300px;
            margin: 0 auto;
            padding: 10px;
        }
        
        .receipt {
            width: 100%;
        }
        
        .header {
            text-align: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
        }
        
        .header-line {
            width: 100%;
            border-bottom: 1px dashed #333;
            margin: 10px 0;
        }
        
        .header h1 {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 3px;
            letter-spacing: 2px;
        }
        
        .header .tagline {
            font-size: 9px;
            margin-bottom: 5px;
            font-style: italic;
        }
        
        .header .contact {
            font-size: 9px;
            line-height: 1.2;
        }
        
        .info-section {
            margin-bottom: 15px;
            padding-bottom: 10px;
        }
        
        .info-line {
            width: 100%;
            border-bottom: 1px dashed #333;
            margin: 10px 0;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2px;
            font-size: 10px;
        }
        
        .info-label {
            font-weight: normal;
        }
        
        .info-value {
            font-weight: bold;
        }
        
        .items-section {
            margin-bottom: 15px;
        }
        
        .items-header {
            text-align: center;
            font-weight: bold;
            margin-bottom: 8px;
            font-size: 11px;
            border-bottom: 1px solid #333;
            padding-bottom: 3px;
        }
        
        .item {
            margin-bottom: 6px;
            padding-bottom: 4px;
        }
        
        .item-name {
            font-weight: bold;
            font-size: 11px;
            margin-bottom: 1px;
        }
        
        .item-detail {
            display: flex;
            justify-content: space-between;
            font-size: 10px;
        }
        
        .item-qty-price {
            color: #666;
        }
        
        .item-total {
            font-weight: bold;
        }
        
        .separator {
            text-align: center;
            margin: 8px 0;
            font-size: 10px;
            width: 100%;
            overflow: hidden;
        }
        
        .separator-line {
            width: 100%;
            text-align: center;
            font-family: monospace;
            letter-spacing: 1px;
        }
        
        .full-line {
            width: 100%;
            border-bottom: 1px dashed #333;
            margin: 8px 0;
        }
        
        .total-section {
            padding-top: 10px;
            margin-bottom: 15px;
        }
        
        .total-line {
            width: 100%;
            border-top: 1px dashed #333;
            margin: 10px 0;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3px;
            font-size: 10px;
        }
        
        .total-final {
            font-weight: bold;
            font-size: 12px;
            border-top: 1px solid #333;
            padding-top: 5px;
            margin-top: 5px;
        }
        
        .payment-section {
            text-align: center;
            margin: 10px 0;
            padding: 5px;
            border: 1px solid #333;
            font-size: 10px;
        }
        
        .payment-method {
            font-weight: bold;
            font-size: 11px;
        }
        
        .footer {
            text-align: center;
            margin-top: 15px;
            padding-top: 10px;
            font-size: 9px;
        }
        
        .footer-line {
            width: 100%;
            border-top: 1px dashed #333;
            margin: 10px 0;
        }
        
        .footer .thank-you {
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .footer .message {
            margin-bottom: 3px;
        }
        
        .footer .timestamp {
            font-size: 8px;
            color: #666;
            margin-top: 8px;
        }
        
        @media print {
            body { 
                margin: 0; 
                padding: 5px;
                width: 280px;
            }
            .receipt {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="receipt">
        {{-- Header --}}
        <div class="header">
            <h1>RAUDHAH RESTO</h1>
            <div class="tagline">Cita Rasa Nusantara Terbaik</div>
            <div class="contact">
                Jl. Contoh No. 123, Jakarta<br>
                Telepon: +62 812 7994 8618<br>
                WhatsApp: +62 812 7994 8618
            </div>
        </div>
        <div class="header-line"></div>
        
        {{-- Transaction Info --}}
        <div class="info-section">
            <div class="info-row">
                <span class="info-label">No. Transaksi</span>
                <span class="info-value">#{{ str_pad($transaksi->id_transaksi, 6, '0', STR_PAD_LEFT) }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Tanggal</span>
                <span class="info-value">{{ $transaksi->tanggal_transaksi->format('d/m/Y') }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Waktu</span>
                <span class="info-value">{{ $transaksi->tanggal_transaksi->format('H:i:s') }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">{{ str_contains($transaksi->nomor_meja, 'Takeaway') ? 'Takeaway' : 'Meja' }}</span>
                <span class="info-value">{{ $transaksi->nomor_meja }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Kasir</span>
                <span class="info-value">{{ $transaksi->karyawan->nama }}</span>
            </div>
        </div>
        <div class="info-line"></div>
        
        {{-- Items --}}
        <div class="items-section">
            <div class="items-header">DETAIL PESANAN</div>
            @foreach($transaksi->details as $index => $detail)
                <div class="item">
                    <div class="item-name">{{ $detail->menu->nama_menu }}</div>
                    <div class="item-detail">
                        <span class="item-qty-price">{{ $detail->jumlah }} x Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</span>
                        <span class="item-total">Rp {{ number_format($detail->sub_total, 0, ',', '.') }}</span>
                    </div>
                </div>
                @if($index < count($transaksi->details) - 1)
                    <div class="separator">- - - - - - - - - - - - - - - -</div>
                @endif
            @endforeach
        </div>
        
        {{-- Payment Method --}}
        <div class="payment-section">
            <div>Metode Pembayaran:</div>
            <div class="payment-method">{{ $transaksi->metode_bayar }}</div>
        </div>
        
        {{-- Total --}}
        <div class="total-section">
            <div class="total-row">
                <span>Subtotal</span>
                <span>Rp {{ number_format($transaksi->details->sum('sub_total'), 0, ',', '.') }}</span>
            </div>
            <div class="total-row">
                <span>Pajak (0%)</span>
                <span>Rp 0</span>
            </div>
            <div class="total-row">
                <span>Diskon</span>
                <span>Rp 0</span>
            </div>
            <div class="total-row total-final">
                <span>TOTAL BAYAR</span>
                <span>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</span>
            </div>
        </div>
        
        {{-- Footer --}}
        <div class="footer">
            <div class="thank-you">*** TERIMA KASIH ***</div>
            <div class="message">Selamat menikmati hidangan Anda</div>
            <div class="message">Kritik & saran: info@raudhah-resto.com</div>
            <div class="message">Follow IG: @raudhah_resto</div>
            <div class="message">WhatsApp: +62 812 7994 8618</div>
            <div class="message">- Barang yang sudah dibeli tidak dapat dikembalikan -</div>
            <div class="timestamp">Dicetak: {{ now()->format('d/m/Y H:i:s') }}</div>
        </div>
    </div>
    
    <script>
        // Auto print when page loads
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 300);
        }
    </script>
</body>
</html>