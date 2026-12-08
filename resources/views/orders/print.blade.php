<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dokumen Pesanan {{ $order->order_number }} — CargoTrace</title>
    <style>
        @page { size: A4; margin: 14mm; }
        * { box-sizing: border-box; }
        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            color: #0f172a;
            background: #f1f5f9;
            margin: 0;
            padding: 20px;
            font-size: 12px;
            line-height: 1.5;
        }
        .sheet {
            max-width: 210mm;
            margin: 0 auto;
            background: #ffffff;
            padding: 24px 28px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
        }
        .toolbar {
            max-width: 210mm;
            margin: 0 auto 14px auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }
        .btn {
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            border: 1px solid #0284c7;
            background: #0284c7;
            color: #ffffff;
        }
        .btn-secondary {
            background: #ffffff;
            color: #0f172a;
            border-color: #cbd5e1;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 14px;
            margin-bottom: 18px;
        }
        .brand { display: flex; align-items: center; gap: 10px; }
        .logo {
            width: 36px; height: 36px; border-radius: 8px;
            background: #0f172a; color: #22d3ee;
            display: flex; align-items: center; justify-content: center;
            font-weight: 800; font-size: 14px;
        }
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 18px;
        }
        .box {
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 12px;
        }
        .box h3 {
            margin: 0 0 8px 0;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #475569;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 4px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        th, td {
            border: 1px solid #cbd5e1;
            padding: 8px 10px;
            text-align: left;
        }
        th {
            background: #f8fafc;
            font-size: 11px;
            text-transform: uppercase;
            color: #334155;
        }
        .right { text-align: right; }
        .totals { width: 320px; margin-left: auto; }
        .totals td { border: none; padding: 4px 8px; }
        .totals tr.grand td {
            border-top: 2px solid #0f172a;
            font-weight: 700;
            font-size: 14px;
            padding-top: 8px;
        }
        .footer-note {
            margin-top: 24px;
            padding-top: 12px;
            border-top: 1px solid #e2e8f0;
            font-size: 11px;
            color: #64748b;
            display: flex;
            justify-content: space-between;
        }
        @media print {
            body { background: #ffffff; padding: 0; }
            .no-print { display: none !important; }
            .sheet { border: none; border-radius: 0; padding: 0; max-width: 100%; }
            tr, .box { break-inside: avoid; }
        }
    </style>
</head>
<body>
    <div class="toolbar no-print">
        <a href="{{ route('orders.show', $order) }}" class="btn btn-secondary">&larr; Kembali ke Detail Pesanan</a>
        <button type="button" onclick="window.print()" class="btn">Cetak / Simpan sebagai PDF (A4)</button>
    </div>

    <div class="sheet">
        <div class="header">
            <div class="brand">
                <div class="logo">CT</div>
                <div>
                    <div style="font-size: 16px; font-weight: 800;">CargoTrace Export Platform</div>
                    <div style="font-size: 11px; color: #475569;">Jl. Raya Pelabuhan No. 12, Tanjung Priok, Jakarta Utara &bull; ops@cargotrace.id</div>
                </div>
            </div>
            <div class="right">
                <div style="font-size: 15px; font-weight: 800;">RINGKASAN PESANAN EKSPOR</div>
                <div style="font-family: monospace; font-weight: 700;">{{ $order->order_number }}</div>
                <div style="font-size: 11px; color: #475569;">Tanggal: {{ $order->created_at?->format('d M Y, H:i') }} WIB</div>
            </div>
        </div>

        <div class="grid-2">
            <div class="box">
                <h3>Informasi Customer &amp; Penerima</h3>
                <div><strong>Pemesan:</strong> {{ $order->user?->name ?? '-' }}</div>
                @if($order->user?->company_name)
                <div><strong>Perusahaan:</strong> {{ $order->user->company_name }}</div>
                @endif
                <div><strong>Penerima:</strong> {{ $order->recipient_name }} ({{ $order->recipient_phone }})</div>
                <div><strong>Negara Tujuan:</strong> {{ $order->destination_country }}</div>
                <div><strong>Alamat Tujuan:</strong> {{ $order->shipping_address }}</div>
            </div>

            <div class="box">
                <h3>Status Pesanan &amp; Pengiriman</h3>
                <div><strong>Status Pesanan:</strong> {{ $order->status_label }}</div>
                <div><strong>Status Pembayaran:</strong> {{ $order->payment?->status ?? $order->payment_status ?? 'UNPAID' }}</div>
                <div><strong>Moda / Incoterms:</strong> {{ $order->transport_mode ?? 'SEA' }} / {{ $order->incoterms ?? 'FOB' }}</div>
                <div>
                    <strong>Nomor Resi / Shipment:</strong>
                    @if($order->shipment)
                        {{ $order->shipment->reference }} ({{ $order->shipment->status }})
                    @else
                        Belum diterbitkan
                    @endif
                </div>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Satuan</th>
                    <th class="right">Harga Satuan</th>
                    <th class="right">Jumlah</th>
                    <th class="right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $item->product_name }}</td>
                    <td>{{ $item->unit }}</td>
                    <td class="right">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                    <td class="right">{{ $item->quantity }}</td>
                    <td class="right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <table class="totals">
            <tr>
                <td>Subtotal Produk</td>
                <td class="right">Rp {{ number_format($order->subtotal_amount, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Biaya Pengiriman Ekspor</td>
                <td class="right">Rp {{ number_format($order->shipping_fee, 0, ',', '.') }}</td>
            </tr>
            <tr class="grand">
                <td>Total Akhir</td>
                <td class="right">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
            </tr>
        </table>

        @if($order->notes)
        <div class="box" style="margin-top: 12px;">
            <h3>Catatan Pesanan</h3>
            <div>{{ $order->notes }}</div>
        </div>
        @endif

        <div class="footer-note">
            <span>Dokumen resmi sistem CargoTrace &bull; Dicetak pada {{ now()->format('d M Y H:i') }} WIB</span>
            <span>Halaman 1</span>
        </div>
    </div>
</body>
</html>
