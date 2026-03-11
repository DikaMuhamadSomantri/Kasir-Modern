<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Item;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KasirController extends Controller
{
    public function index()
    {
        return view('kasir.index');
    }

    public function searchItems(Request $request)
    {
        $q = $request->get('q', '');

        $items = Item::where('user_id', auth()->id())
            ->where('stock', '>', 0)
            ->when($q, fn ($query) => $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('item_code', 'like', "%{$q}%");
            }))
            ->orderBy('name')
            ->limit(20)
            ->get(['id', 'item_code', 'name', 'price', 'stock']);

        return response()->json($items);
    }

    public function store(Request $request)
    {
        $request->validate([
            'items'              => 'required|array|min:1',
            'items.*.id'         => 'required|exists:items,id',
            'items.*.qty'        => 'required|integer|min:1',
            'cash_received'      => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $totalPrice = 0;
            $cartItems  = [];

            foreach ($request->items as $cartItem) {
                $item = Item::where('id', $cartItem['id'])
                    ->where('user_id', auth()->id())
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($item->stock < $cartItem['qty']) {
                    DB::rollBack();
                    return back()->withErrors(['stock' => "Stok {$item->name} tidak cukup."]);
                }

                $subtotal    = $item->price * $cartItem['qty'];
                $totalPrice += $subtotal;

                $cartItems[] = [
                    'item'  => $item,
                    'qty'   => $cartItem['qty'],
                    'price' => $item->price,
                ];
            }

            $cashReceived = (float) $request->cash_received;
            if ($cashReceived < $totalPrice) {
                DB::rollBack();
                return back()->withErrors(['cash' => 'Jumlah bayar kurang dari total.']);
            }
            $changeAmount = $cashReceived - $totalPrice;

            // Create transaction
            $transaction = Transaction::create([
                'user_id'     => auth()->id(),
                'total_price' => $totalPrice,
            ]);

            // Deduct stock and save items
            foreach ($cartItems as $ci) {
                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'item_id'        => $ci['item']->id,
                    'qty'            => $ci['qty'],
                    'price'          => $ci['price'],
                ]);
                $ci['item']->decrement('stock', $ci['qty']);
            }

            // Generate invoice
            $invoiceNumber = 'INV-' . now()->format('Ymd') . '-' . str_pad($transaction->id, 5, '0', STR_PAD_LEFT);
            $invoice = Invoice::create([
                'user_id'        => auth()->id(),
                'transaction_id' => $transaction->id,
                'invoice_number' => $invoiceNumber,
                'total'          => $totalPrice,
                'cash_received'  => $cashReceived,
                'change_amount'  => $changeAmount,
            ]);

            DB::commit();

            return redirect()->route('invoice.show', $invoice->id)
                ->with('success', 'Transaksi berhasil! Invoice telah dibuat.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }
}
