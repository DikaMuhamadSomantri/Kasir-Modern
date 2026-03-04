<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: Arial, sans-serif; font-size: 12px; color: #333; }
        .container { max-width: 700px; margin: 0 auto; padding: 40px; }
        .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 2px solid #667eea; }
        .brand { font-size: 24px; font-weight: bold; color: #667eea; }
        .brand-sub { font-size: 11px; color: #999; margin-top: 4px; }
        .invoice-info { text-align: right; }
        .invoice-info h1 { font-size: 18px; color: #764ba2; font-weight: bold; }
        .invoice-info .number { font-size: 14px; font-weight: bold; color: #333; margin-top: 4px; }
        .invoice-info .date { font-size: 11px; color: #777; margin-top: 4px; }
        .kasir-section { margin-bottom: 25px; }
        .kasir-section p { font-size: 11px; color: #777; margin-bottom: 3px; }
        .kasir-section strong { font-size: 13px; color: #333; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        thead tr { background: #667eea; color: white; }
        thead th { padding: 10px 12px; text-align: left; font-size: 11px; letter-spacing: 0.5px; }
        tbody tr:nth-child(even) { background: #f8f7ff; }
        tbody td { padding: 9px 12px; border-bottom: 1px solid #eee; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .total-row td { font-weight: bold; font-size: 14px; padding: 14px 12px; border-top: 2px solid #667eea; }
        .total-amount { color: #11998e; font-size: 16px; }
        .footer { margin-top: 40px; padding-top: 20px; border-top: 1px solid #eee; text-align: center; color: #aaa; font-size: 10px; }
        .stamp { display: inline-block; border: 2px solid #11998e; color: #11998e; padding: 6px 16px; border-radius: 6px; font-weight: bold; letter-spacing: 1px; margin-top: 20px; }
    </style>
</head>
<body>
<div class="container">
    <!-- Header -->
    <div class="header">
        <div>
            <div class="brand">💳 CatatKeu</div>
            <div class="brand-sub">Aplikasi Catatan Keuangan</div>
        </div>
        <div class="invoice-info">
            <h1>INVOICE</h1>
            <div class="number">{{ $invoice->invoice_number }}</div>
            <div class="date">{{ $invoice->created_at->format('d F Y') }}</div>
        </div>
    </div>

    <!-- Kasir -->
    <div class="kasir-section">
        <p>Kasir / Pengguna</p>
        <strong>{{ $invoice->user->name }}</strong><br>
        <span style="color:#777;font-size:11px">{{ $invoice->user->email }}</span>
    </div>

    <!-- Items Table -->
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
        <tfoot>
            <tr class="total-row">
                <td colspan="4" class="text-right">TOTAL PEMBAYARAN</td>
                <td class="text-right total-amount">Rp {{ number_format($invoice->total, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="text-center">
        <div class="stamp">✓ LUNAS</div>
    </div>

    <div class="footer">
        <p>Terima kasih atas kepercayaan Anda berbelanja.</p>
        <p style="margin-top:4px">CatatKeu &copy; {{ date('Y') }} | Dokumen ini digenerate otomatis oleh sistem.</p>
    </div>
</div>
</body>
</html>
