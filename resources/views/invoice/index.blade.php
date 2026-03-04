@extends('layouts.app')

@section('title', 'Invoice')
@section('page-title', 'Invoice')
@section('page-subtitle', 'Daftar invoice transaksi')

@section('content')

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
            <tr>
                <th class="px-6 py-4 text-left">No Invoice</th>
                <th class="px-6 py-4 text-left">Tanggal</th>
                <th class="px-6 py-4 text-left">Total</th>
                <th class="px-6 py-4 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($invoices as $invoice)
            <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4">
                    <span class="font-mono font-semibold text-purple-600">{{ $invoice->invoice_number }}</span>
                </td>
                <td class="px-6 py-4 text-gray-600">{{ $invoice->created_at->format('d M Y, H:i') }}</td>
                <td class="px-6 py-4 font-bold text-green-600">Rp {{ number_format($invoice->total, 0, ',', '.') }}</td>
                <td class="px-6 py-4">
                    <div class="flex items-center justify-center space-x-2">
                        <a href="{{ route('invoice.show', $invoice->id) }}" class="px-3 py-1.5 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 font-medium text-xs transition">
                            <i class="fas fa-eye mr-1"></i>Lihat
                        </a>
                        <a href="{{ route('invoice.download', $invoice->id) }}" class="px-3 py-1.5 rounded-lg bg-green-50 text-green-600 hover:bg-green-100 font-medium text-xs transition">
                            <i class="fas fa-download mr-1"></i>PDF
                        </a>
                        <a href="{{ route('invoice.print', $invoice->id) }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-orange-50 text-orange-600 hover:bg-orange-100 font-medium text-xs transition">
                            <i class="fas fa-print mr-1"></i>Cetak
                        </a>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-6 py-16 text-center text-gray-400">
                    <i class="fas fa-file-invoice text-5xl mb-3 block text-gray-200"></i>
                    Belum ada invoice.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($invoices->hasPages())
<div class="mt-6">{{ $invoices->links() }}</div>
@endif

@endsection
