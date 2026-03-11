<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Invoice {{ $invoice->invoice_number }}</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: Arial, sans-serif; font-size: 13px; color: #333; max-width: 700px; margin: 0 auto; padding: 40px; }
        .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 2px solid #667eea; }
        .brand { font-size: 26px; font-weight: bold; color: #667eea; }
        .brand-sub { font-size: 12px; color: #999; margin-top: 4px; }
        .invoice-info { text-align: right; }
        .invoice-info h1 { font-size: 20px; color: #764ba2; font-weight: bold; }
        .invoice-info .number { font-size: 15px; font-weight: bold; color: #333; margin-top: 4px; }
        .invoice-info .date { font-size: 12px; color: #777; margin-top: 4px; }
        .kasir-card { background: #f8f7ff; border-left: 3px solid #667eea; padding: 12px 16px; margin-bottom: 25px; border-radius: 4px; }
        .kasir-card p { font-size: 11px; color: #999; margin-bottom: 4px; }
        .kasir-card strong { font-size: 14px; color: #333; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        thead tr { background: linear-gradient(135deg, #667eea, #764ba2); color: white; }
        thead th { padding: 11px 14px; text-align: left; font-size: 12px; }
        tbody tr:nth-child(even) { background: #f9f8ff; }
        tbody td { padding: 10px 14px; border-bottom: 1px solid #eee; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .total-section { background: #f8f7ff; border: 1px solid #e0ddff; border-radius: 8px; padding: 16px 20px; margin-bottom: 16px; }
        .total-row { display: flex; justify-content: space-between; align-items: center; }
        .total-row + .total-row { margin-top: 8px; padding-top: 8px; border-top: 1px dashed #e0ddff; }
        .total-label { font-size: 12px; color: #777; }
        .total-amount { font-size: 22px; font-weight: bold; color: #11998e; margin-top: 4px; }
        .pay-label { font-size: 12px; color: #777; }
        .pay-amount { font-size: 15px; font-weight: bold; color: #333; }
        .change-label { font-size: 12px; color: #777; }
        .change-amount { font-size: 15px; font-weight: bold; color: #764ba2; }
        .stamp { display: inline-block; border: 2px solid #11998e; color: #11998e; padding: 6px 20px; border-radius: 6px; font-weight: bold; font-size: 14px; letter-spacing: 1px; margin-bottom: 20px; }
        .footer { text-align: center; color: #aaa; font-size: 11px; border-top: 1px solid #eee; padding-top: 16px; }
        @media print {
            .no-print { display: none; }
            body { padding: 20px; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="position:fixed;top:20px;right:20px;">
        <button onclick="window.print()" style="padding:10px 20px;background:linear-gradient(135deg,#667eea,#764ba2);color:white;border:none;border-radius:8px;cursor:pointer;font-weight:bold;font-size:13px;">
            🖨️ Cetak
        </button>
        <button onclick="window.close()" style="padding:10px 20px;background:#aaa;color:white;border:none;border-radius:8px;cursor:pointer;font-weight:bold;font-size:13px;margin-left:8px;">
            ✕ Tutup
        </button>
    </div>

    <div class="header">
        <div>
            <div class="brand">💳 CatatKeu</div>
            <div class="brand-sub">Aplikasi Catatan Keuangan</div>
        </div>
        <div class="invoice-info">
            <h1>INVOICE</h1>
            <div class="number">{{ $invoice->invoice_number }}</div>
            <div class="date">{{ $invoice->created_at->format('d F Y, H:i') }} WIB</div>
        </div>
    </div>

    <div class="kasir-card">
        <p>Kasir / Pengguna</p>
        <strong>{{ $invoice->user->name }}</strong>
        <span style="color:#aaa;margin-left:8px;font-size:11px">{{ $invoice->user->email }}</span>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nama Item</th>
                <th class="text-center">Qty</th>
                <th class="text-right">Harga Satuan</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->transaction->transactionItems as $idx => $ti)
            <tr>
                <td>{{ $idx + 1 }}</td>
                <td>{{ $ti->item->name ?? 'Item Dihapus' }}</td>
                <td class="text-center">{{ $ti->qty }}</td>
                <td class="text-right">Rp {{ number_format($ti->price, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($ti->price * $ti->qty, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total-section">
        <div class="total-row">
            <div class="total-label">TOTAL PEMBAYARAN</div>
            <div class="total-amount">Rp {{ number_format($invoice->total, 0, ',', '.') }}</div>
        </div>
        @if($invoice->cash_received)
        <div class="total-row">
            <div class="pay-label">Jumlah Bayar</div>
            <div class="pay-amount">Rp {{ number_format($invoice->cash_received, 0, ',', '.') }}</div>
        </div>
        <div class="total-row">
            <div class="change-label">💰 Kembalian</div>
            <div class="change-amount">Rp {{ number_format($invoice->change_amount, 0, ',', '.') }}</div>
        </div>
        @endif
    </div>

    <div class="text-center" style="margin-bottom:20px;">
        <div class="stamp">✓ LUNAS</div>
    </div>

    <div class="footer">
        <p>Terima kasih atas kepercayaan Anda berbelanja di CatatKeu.</p>
        <p style="margin-top:4px">CatatKeu &copy; {{ date('Y') }} | Dokumen digenerate otomatis oleh sistem.</p>
    </div>
</body>
</html>
