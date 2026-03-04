@extends('layouts.app')

@section('title', 'Detail Transaksi')
@section('page-title', 'Detail Transaksi')
@section('page-subtitle', 'Rincian transaksi #' . str_pad($transaction->id, 5, '0', STR_PAD_LEFT))

@section('content')

<div class="max-w-3xl">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <!-- Header -->
        <div class="p-6 border-b border-gray-100" style="background:linear-gradient(135deg,#667eea10,#764ba215)">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-xs text-gray-400 mb-1">ID Transaksi</div>
                    <div class="text-2xl font-extrabold text-gray-900 font-mono">#{{ str_pad($transaction->id, 5, '0', STR_PAD_LEFT) }}</div>
                </div>
                <div class="text-right">
                    <div class="text-xs text-gray-400 mb-1">Tanggal</div>
                    <div class="font-semibold text-gray-700">{{ $transaction->created_at->format('d M Y') }}</div>
                    <div class="text-sm text-gray-400">{{ $transaction->created_at->format('H:i') }} WIB</div>
                </div>
            </div>
        </div>

        <!-- Items -->
        <div class="p-6">
            <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-4">Item yang Dibeli</h3>
            <div class="space-y-3">
                @foreach($transaction->transactionItems as $ti)
                <div class="flex items-center justify-between p-4 rounded-xl bg-gray-50">
                    <div>
                        <p class="font-semibold text-gray-800">{{ $ti->item->name ?? 'Item Dihapus' }}</p>
                        <p class="text-sm text-gray-400">Rp {{ number_format($ti->price, 0, ',', '.') }} × {{ $ti->qty }}</p>
                    </div>
                    <div class="font-bold text-gray-900">Rp {{ number_format($ti->price * $ti->qty, 0, ',', '.') }}</div>
                </div>
                @endforeach
            </div>

            <!-- Total -->
            <div class="mt-6 pt-4 border-t border-gray-100 flex items-center justify-between">
                <span class="text-lg font-bold text-gray-700">Total Pembayaran</span>
                <span class="text-2xl font-extrabold text-green-600">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Actions -->
        <div class="px-6 pb-6 flex flex-wrap gap-3">
            @if($transaction->invoice)
            <a href="{{ route('invoice.show', $transaction->invoice->id) }}" class="inline-flex items-center space-x-2 px-5 py-2.5 rounded-xl text-white font-semibold text-sm" style="background:linear-gradient(135deg,#667eea,#764ba2)">
                <i class="fas fa-file-invoice"></i><span>Lihat Invoice</span>
            </a>
            <a href="{{ route('invoice.download', $transaction->invoice->id) }}" class="inline-flex items-center space-x-2 px-5 py-2.5 rounded-xl bg-green-500 text-white font-semibold text-sm hover:bg-green-600 transition">
                <i class="fas fa-download"></i><span>Download PDF</span>
            </a>
            @endif
            <a href="{{ route('riwayat.index') }}" class="inline-flex items-center space-x-2 px-5 py-2.5 rounded-xl bg-gray-100 text-gray-600 font-semibold text-sm hover:bg-gray-200 transition">
                <i class="fas fa-arrow-left"></i><span>Kembali</span>
            </a>
        </div>
    </div>
</div>

@endsection
