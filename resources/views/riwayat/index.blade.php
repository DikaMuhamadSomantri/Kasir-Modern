@extends('layouts.app')

@section('title', 'Catatan Kasir')
@section('page-title', 'Catatan Kasir')
@section('page-subtitle', 'Riwayat transaksi penjualan')

@section('content')

<!-- Filter -->
<div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 mb-6">
    <form method="GET" action="{{ route('riwayat.index') }}" class="flex flex-wrap gap-3 items-end">
        <div>
            <label class="block text-xs font-semibold text-gray-500 mb-1.5">Dari Tanggal</label>
            <input type="date" name="date_from" value="{{ request('date_from') }}"
                   class="px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-purple-300 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-500 mb-1.5">Sampai Tanggal</label>
            <input type="date" name="date_to" value="{{ request('date_to') }}"
                   class="px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-purple-300 text-sm">
        </div>
        <button type="submit" class="px-5 py-2.5 rounded-xl text-white font-semibold text-sm" style="background:linear-gradient(135deg,#667eea,#764ba2)">
            <i class="fas fa-filter mr-1"></i>Filter
        </button>
        @if(request('date_from') || request('date_to'))
        <a href="{{ route('riwayat.index') }}" class="px-5 py-2.5 rounded-xl bg-gray-100 text-gray-600 font-semibold text-sm hover:bg-gray-200 transition">
            <i class="fas fa-times mr-1"></i>Reset
        </a>
        @endif
    </form>
</div>

<!-- Table -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
            <tr>
                <th class="px-6 py-4 text-left">ID Transaksi</th>
                <th class="px-6 py-4 text-left">Tanggal</th>
                <th class="px-6 py-4 text-left">No Invoice</th>
                <th class="px-6 py-4 text-left">Item</th>
                <th class="px-6 py-4 text-left">Total</th>
                <th class="px-6 py-4 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($transactions as $trx)
            <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4 font-mono text-purple-600 font-semibold">#{{ str_pad($trx->id, 5, '0', STR_PAD_LEFT) }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $trx->created_at->format('d M Y, H:i') }}</td>
                <td class="px-6 py-4 text-gray-500 text-xs">{{ $trx->invoice->invoice_number ?? '-' }}</td>
                <td class="px-6 py-4">
                    <div class="flex flex-wrap gap-1">
                        @foreach($trx->transactionItems->take(3) as $ti)
                        <span class="px-2 py-0.5 rounded-full bg-purple-50 text-purple-600 text-xs font-medium">
                            {{ $ti->item->name ?? 'Deleted' }} x{{ $ti->qty }}
                        </span>
                        @endforeach
                        @if($trx->transactionItems->count() > 3)
                        <span class="px-2 py-0.5 rounded-full bg-gray-100 text-gray-500 text-xs">+{{ $trx->transactionItems->count() - 3 }} lagi</span>
                        @endif
                    </div>
                </td>
                <td class="px-6 py-4 font-bold text-green-600">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</td>
                <td class="px-6 py-4">
                    <div class="flex items-center justify-center space-x-2">
                        <a href="{{ route('riwayat.show', $trx->id) }}" class="px-3 py-1.5 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 font-medium text-xs transition">
                            <i class="fas fa-eye mr-1"></i>Detail
                        </a>
                        @if($trx->invoice)
                        <a href="{{ route('invoice.show', $trx->invoice->id) }}" class="px-3 py-1.5 rounded-lg bg-purple-50 text-purple-600 hover:bg-purple-100 font-medium text-xs transition">
                            <i class="fas fa-file-invoice mr-1"></i>Invoice
                        </a>
                        @endif
                        <form method="POST" action="{{ route('riwayat.destroy', $trx->id) }}" onsubmit="return confirm('Hapus transaksi ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 font-medium text-xs transition">
                                <i class="fas fa-trash mr-1"></i>Hapus
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-16 text-center text-gray-400">
                    <i class="fas fa-history text-5xl mb-3 block text-gray-200"></i>
                    Belum ada transaksi.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($transactions->hasPages())
<div class="mt-6">{{ $transactions->links() }}</div>
@endif

@endsection
