@extends('layouts.app')

@section('title', 'Manajemen Item')
@section('page-title', 'Manajemen Item')
@section('page-subtitle', 'Kelola produk dan jasa Anda')

@section('content')

<style>
    .item-row { transition: all 0.18s ease; }
    .item-row:hover { transform: translateX(2px); }
    .code-badge {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 6px;
        background: linear-gradient(135deg, #f3f0ff, #ede9fe);
        color: #7c3aed;
        font-family: ui-monospace, SFMono-Regular, monospace;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.04em;
        border: 1px solid #ddd6fe;
    }
    .action-btn { transition: transform 0.15s ease, box-shadow 0.15s ease; }
    .action-btn:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(0,0,0,0.12); }
</style>

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <form method="GET" action="{{ route('items.index') }}" class="flex gap-2 flex-1 max-w-md">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Cari nama atau kode item..."
               class="flex-1 px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-purple-300 text-sm">
        <button type="submit" class="px-4 py-2.5 rounded-xl text-white text-sm font-semibold transition hover:shadow-md" style="background:linear-gradient(135deg,#667eea,#764ba2)">
            <i class="fas fa-search"></i>
        </button>
        @if(request('search'))
        <a href="{{ route('items.index') }}" class="px-4 py-2.5 rounded-xl bg-gray-100 text-gray-600 text-sm font-semibold hover:bg-gray-200 transition">
            <i class="fas fa-times"></i>
        </a>
        @endif
    </form>
    <a href="{{ route('items.create') }}" class="inline-flex items-center space-x-2 px-5 py-2.5 rounded-xl text-white font-semibold text-sm transition-all hover:shadow-lg hover:scale-[1.02]" style="background:linear-gradient(135deg,#667eea,#764ba2)">
        <i class="fas fa-plus"></i><span>Tambah Item</span>
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gradient-to-r from-gray-50 to-gray-100 text-gray-500 uppercase text-xs">
            <tr>
                <th class="px-6 py-4 text-left">#</th>
                <th class="px-6 py-4 text-left">Kode Item</th>
                <th class="px-6 py-4 text-left">Nama Item</th>
                <th class="px-6 py-4 text-left">Harga</th>
                <th class="px-6 py-4 text-left">Stok</th>
                <th class="px-6 py-4 text-left">Deskripsi</th>
                <th class="px-6 py-4 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($items as $item)
            <tr class="item-row hover:bg-purple-50/30">
                <td class="px-6 py-4 text-gray-400">{{ $loop->iteration + ($items->currentPage()-1)*$items->perPage() }}</td>
                <td class="px-6 py-4">
                    @if($item->item_code)
                        <span class="code-badge">{{ $item->item_code }}</span>
                    @else
                        <span class="text-gray-300 text-xs">—</span>
                    @endif
                </td>
                <td class="px-6 py-4 font-semibold text-gray-800">{{ $item->name }}</td>
                <td class="px-6 py-4 text-green-600 font-medium">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $item->stock > 10 ? 'bg-green-100 text-green-700' : ($item->stock > 0 ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                        {{ $item->stock }} unit
                    </span>
                </td>
                <td class="px-6 py-4 text-gray-400 max-w-xs truncate">{{ $item->description ?: '-' }}</td>
                <td class="px-6 py-4">
                    <div class="flex items-center justify-center space-x-2">
                        <a href="{{ route('items.edit', $item) }}" class="action-btn px-3 py-1.5 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 font-medium text-xs">
                            <i class="fas fa-edit mr-1"></i>Edit
                        </a>
                        <form method="POST" action="{{ route('items.destroy', $item) }}" onsubmit="return confirm('Hapus item ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="action-btn px-3 py-1.5 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 font-medium text-xs">
                                <i class="fas fa-trash mr-1"></i>Hapus
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-6 py-16 text-center text-gray-400">
                    <i class="fas fa-box-open text-5xl mb-3 block text-gray-200"></i>
                    {{ request('search') ? 'Tidak ada item ditemukan.' : 'Belum ada item. Tambahkan item pertama Anda!' }}
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($items->hasPages())
<div class="mt-6">{{ $items->links() }}</div>
@endif

@endsection
