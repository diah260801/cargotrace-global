<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Pembayaran {{ $order->order_number }} — CargoTrace</title>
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
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 4px;
            font-weight: 700;
            font-size: 11px;
            border: 1px solid #cbd5e1;
        }
        .badge-verified { background: #ecfdf5; color: #065f46; border-color: #6ee7b7; }
        .badge-pending { background: #fffbeb; color: #92400e; border-color: #fcd34d; }
        .badge-rejected { background: #fef2f2; color: #991b1b; border-color: #fca5a5; }
        table { width: 100%; border-collapse: collapse; margin-top: 14px; }
        td { border: 1px solid #cbd5e1; padding: 9px 12px; }
        td.label { width: 38%; background: #f8fafc; font-weight: 600; color: #334155; }
        @media print {
            body { background: #ffffff; padding: 0; }
            .no-print { display: none !important; }
            .sheet { border: none; border-radius: 0; padding: 0; max-width: 100%; }
        }
    </style>
</head>
<body>
    @php
        $payment = $order->payment;
        $isVerified = $payment && $payment->status === 'VERIFIED';
        $isRejected = $payment && $payment->status === 'REJECTED';
        $statusText = $isVerified
            ? 'LUNAS / TERVERIFIKASI'
            : ($isRejected ? 'DITOLAK / PERLU PERBAIKAN' : ($payment ? 'BELUM TERVERIFIKASI (MENUNGGU VERIFIKASI)' : 'MENUNGGU PEMBAYARAN'));
    @endphp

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
                    <div style="font-size: 11px; color: #475569;">Jl. Raya Pelabuhan No. 12, Tanjung Priok, Jakarta Utara</div>
                </div>
            </div>
            <div style="text-align: right;">
                <div style="font-size: 15px; font-weight: 800;">DOKUMEN STATUS PEMBAYARAN</div>
                <div style="font-family: monospace;">Order: {{ $order->order_number }}</div>
            </div>
        </div>

        <div style="margin-bottom: 14px;">
            <span class="badge {{ $isVerified ? 'badge-verified' : ($isRejected ? 'badge-rejected' : 'badge-pending') }}">
                Status: {{ $statusText }}
            </span>
        </div>

        <table>
            <tr>
                <td class="label">Nomor Referensi Transaksi</td>
                <td style="font-family: monospace; font-weight: 700;">{{ $payment?->reference_code ?? 'Belum ada referensi transfer' }}</td>
            </tr>
            <tr>
                <td class="label">Nomor Pesanan Terkait</td>
                <td style="font-family: monospace;">{{ $order->order_number }}</td>
            </tr>
            <tr>
                <td class="label">Nama Customer / Pembayar</td>
                <td>{{ $order->user?->name ?? '-' }} {{ $order->user?->company_name ? '(' . $order->user->company_name . ')' : '' }}</td>
            </tr>
            <tr>
                <td class="label">Metode Pembayaran</td>
                <td>{{ $payment?->payment_method ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Jumlah Tagihan / Pembayaran</td>
                <td style="font-family: monospace; font-weight: 800; font-size: 14px;">Rp {{ number_format($payment?->amount ?? $order->total_amount, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="label">Status Pembayaran</td>
                <td><strong>{{ $statusText }}</strong></td>
            </tr>
            <tr>
                <td class="label">Tanggal Terverifikasi</td>
                <td>{{ $isVerified && $payment->verified_at ? $payment->verified_at->format('d M Y, H:i') . ' WIB' : 'Belum diverifikasi' }}</td>
            </tr>
            <tr>
                <td class="label">Verifikator (Operator/Admin)</td>
                <td>{{ $isVerified && $payment->verifier ? $payment->verifier->name : '-' }}</td>
            </tr>
            @if($payment?->proof_notes)
            <tr>
                <td class="label">Catatan Pembayaran</td>
                <td>{{ $payment->proof_notes }}</td>
            </tr>
            @endif
        </table>

        <div style="margin-top: 22px; font-size: 11px; color: #64748b; border-top: 1px solid #e2e8f0; padding-top: 10px;">
            @if(! $isVerified)
                <strong>Catatan:</strong> Dokumen ini bukan bukti lunas. Status pembayaran masih menunggu konfirmasi atau verifikasi resmi oleh Operator CargoTrace.
            @else
                <strong>Catatan:</strong> Pembayaran telah diverifikasi secara resmi di sistem CargoTrace. Dicetak pada {{ now()->format('d M Y H:i') }} WIB.
            @endif
        </div>
    </div>
</body>
</html>
