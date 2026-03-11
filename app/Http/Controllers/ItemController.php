<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::where('user_id', auth()->id());

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('item_code', 'like', "%{$s}%");
            });
        }

        $items = $query->latest()->paginate(10)->withQueryString();

        return view('items.index', compact('items'));
    }

    public function create()
    {
        return view('items.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'item_code'   => ['nullable', 'string', 'max:50', Rule::unique('items')->where('user_id', auth()->id())],
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        // Auto-generate item code jika kosong
        $itemCode = $request->item_code ?: $this->generateItemCode();

        Item::create([
            'user_id'     => auth()->id(),
            'item_code'   => $itemCode,
            'name'        => $request->name,
            'price'       => $request->price,
            'stock'       => $request->stock,
            'description' => $request->description,
        ]);

        return redirect()->route('items.index')->with('success', 'Item berhasil ditambahkan!');
    }

    public function edit(Item $item)
    {
        abort_if($item->user_id !== auth()->id(), 403);
        return view('items.edit', compact('item'));
    }

    public function update(Request $request, Item $item)
    {
        abort_if($item->user_id !== auth()->id(), 403);

        $request->validate([
            'name'        => 'required|string|max:255',
            'item_code'   => ['nullable', 'string', 'max:50', Rule::unique('items')->where('user_id', auth()->id())->ignore($item->id)],
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        $item->update([
            'item_code'   => $request->item_code ?: $item->item_code,
            'name'        => $request->name,
            'price'       => $request->price,
            'stock'       => $request->stock,
            'description' => $request->description,
        ]);

        return redirect()->route('items.index')->with('success', 'Item berhasil diperbarui!');
    }

    public function destroy(Item $item)
    {
        abort_if($item->user_id !== auth()->id(), 403);
        $item->delete();

        return redirect()->route('items.index')->with('success', 'Item berhasil dihapus!');;
    }

    private function generateItemCode(): string
    {
        do {
            $code = 'ITM-' . str_pad(random_int(1, 99999), 5, '0', STR_PAD_LEFT);
        } while (Item::where('item_code', $code)->where('user_id', auth()->id())->exists());

        return $code;
    }
}
