@extends('layouts.app')

@section('title', 'Invoice ' . $invoice->invoice_number)
@section('page-title', 'Detail Invoice')
@section('page-subtitle', $invoice->invoice_number)

@section('content')

<div class="max-w-3xl">
    <!-- Actions -->
    <div class="flex flex-wrap gap-3 mb-6">
        <a href="{{ route('invoice.download', $invoice->id) }}" class="inline-flex items-center space-x-2 px-5 py-2.5 rounded-xl text-white font-semibold text-sm" style="background:linear-gradient(135deg,#667eea,#764ba2)">
            <i class="fas fa-download"></i><span>Download PDF</span>
        </a>
        <a href="{{ route('invoice.print', $invoice->id) }}" target="_blank" class="inline-flex items-center space-x-2 px-5 py-2.5 rounded-xl bg-orange-500 text-white font-semibold text-sm hover:bg-orange-600 transition">
            <i class="fas fa-print"></i><span>Cetak</span>
        </a>
        <a href="{{ route('invoice.index') }}" class="inline-flex items-center space-x-2 px-5 py-2.5 rounded-xl bg-gray-100 text-gray-600 font-semibold text-sm hover:bg-gray-200 transition">
            <i class="fas fa-arrow-left"></i><span>Kembali</span>
        </a>
    </div>

    <!-- Invoice Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <!-- Invoice Header -->
        <div class="p-8 border-b border-gray-100">
            <div class="flex items-start justify-between">
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:linear-gradient(135deg,#667eea,#764ba2)">
                            <i class="fas fa-wallet text-white"></i>
                        </div>
                        <span class="text-2xl font-extrabold text-gray-800">CatatKeu</span>
                    </div>
                    <p class="text-gray-400 text-sm">Aplikasi Catatan Keuangan</p>
                </div>
                <div class="text-right">
                    <div class="text-xs text-gray-400 mb-1 uppercase tracking-wide">Invoice</div>
                    <div class="text-xl font-bold font-mono text-purple-600">{{ $invoice->invoice_number }}</div>
                    <div class="text-sm text-gray-400 mt-1">{{ $invoice->created_at->format('d F Y') }}</div>
                </div>
            </div>

            <div class="mt-6 pt-6 border-t border-gray-100">
                <div class="text-xs text-gray-400 mb-1 uppercase tracking-wide">Kasir / Pengguna</div>
                <div class="font-semibold text-gray-800">{{ $invoice->user->name }}</div>
                <div class="text-sm text-gray-400">{{ $invoice->user->email }}</div>
            </div>
        </div>

        <!-- Items -->
        <div class="p-8">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-xs text-gray-400 uppercase border-b border-gray-100">
                        <th class="pb-3 text-left">Item</th>
                        <th class="pb-3 text-center">Qty</th>
                        <th class="pb-3 text-right">Harga</th>
                        <th class="pb-3 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($invoice->transaction->transactionItems as $ti)
                    <tr>
                        <td class="py-3 font-medium text-gray-800">{{ $ti->item->name ?? 'Item Dihapus' }}</td>
                        <td class="py-3 text-center text-gray-500">{{ $ti->qty }}</td>
                        <td class="py-3 text-right text-gray-500">Rp {{ number_format($ti->price, 0, ',', '.') }}</td>
                        <td class="py-3 text-right font-semibold text-gray-800">Rp {{ number_format($ti->price * $ti->qty, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="border-t-2 border-gray-200">
                        <td colspan="3" class="pt-4 text-right font-bold text-gray-700 pr-6">TOTAL</td>
                        <td class="pt-4 text-right text-xl font-extrabold text-green-600">Rp {{ number_format($invoice->total, 0, ',', '.') }}</td>
                    </tr>
                    @if($invoice->cash_received)
                    <tr>
                        <td colspan="3" class="pt-2 text-right text-sm text-gray-500 pr-6">Jumlah Bayar</td>
                        <td class="pt-2 text-right text-sm font-semibold text-gray-700">Rp {{ number_format($invoice->cash_received, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td colspan="3" class="pt-1 text-right text-sm text-gray-500 pr-6">Kembalian</td>
                        <td class="pt-1 text-right text-sm font-bold text-purple-600">Rp {{ number_format($invoice->change_amount, 0, ',', '.') }}</td>
                    </tr>
                    @endif
                </tfoot>
            </table>
        </div>

        <!-- Footer -->
        <div class="px-8 py-4 bg-gray-50 text-center">
            <p class="text-xs text-gray-400">Terima kasih atas transaksi Anda. | CatatKeu &copy; {{ date('Y') }}</p>
        </div>
    </div>
</div>

@endsection
