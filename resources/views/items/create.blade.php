@extends('layouts.app')

@section('title', 'Tambah Item')
@section('page-title', 'Tambah Item')
@section('page-subtitle', 'Tambahkan produk atau jasa baru')

@section('content')

<div class="max-w-2xl">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <form method="POST" action="{{ route('items.store') }}" class="space-y-5">
            @csrf

            {{-- Kode Item --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Kode Item
                    <span class="ml-1 text-xs font-normal text-gray-400">(opsional, otomatis jika kosong)</span>
                </label>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-xs font-mono pointer-events-none">
                        <i class="fas fa-barcode"></i>
                    </span>
                    <input type="text" name="item_code" value="{{ old('item_code') }}"
                           class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-purple-300 font-mono text-sm uppercase @error('item_code') border-red-400 @enderror"
                           placeholder="Contoh: ITM-00001"
                           style="letter-spacing:0.05em">
                </div>
                @error('item_code')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                <p class="mt-1 text-xs text-gray-400">Biarkan kosong untuk generate otomatis</p>
            </div>

            {{-- Nama Item --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Item <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}"
                       class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-purple-300 @error('name') border-red-400 @enderror"
                       placeholder="Contoh: Kopi Arabika">
                @error('name')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Harga (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" name="price" value="{{ old('price') }}" min="0" step="0.01"
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-purple-300 @error('price') border-red-400 @enderror"
                           placeholder="25000">
                    @error('price')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Stok <span class="text-red-500">*</span></label>
                    <input type="number" name="stock" value="{{ old('stock', 0) }}" min="0"
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-purple-300 @error('stock') border-red-400 @enderror"
                           placeholder="100">
                    @error('stock')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi</label>
                <textarea name="description" rows="3"
                          class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-purple-300 resize-none"
                          placeholder="Deskripsi item (opsional)">{{ old('description') }}</textarea>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="px-6 py-3 rounded-xl text-white font-semibold transition-all hover:shadow-lg hover:scale-[1.02] active:scale-100" style="background:linear-gradient(135deg,#667eea,#764ba2)">
                    <i class="fas fa-save mr-2"></i>Simpan Item
                </button>
                <a href="{{ route('items.index') }}" class="px-6 py-3 rounded-xl bg-gray-100 text-gray-600 font-semibold hover:bg-gray-200 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

@endsection
