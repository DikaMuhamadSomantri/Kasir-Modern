<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class RiwayatController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with(['transactionItems.item', 'invoice'])
            ->where('user_id', auth()->id());

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $transactions = $query->latest()->paginate(15)->withQueryString();

        return view('riwayat.index', compact('transactions'));
    }

    public function show($id)
    {
        $transaction = Transaction::with(['transactionItems.item', 'invoice'])
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        return view('riwayat.show', compact('transaction'));
    }

    public function destroy($id)
    {
        $transaction = Transaction::where('user_id', auth()->id())->findOrFail($id);
        $transaction->delete(); // cascades to transaction_items and invoice

        return redirect()->route('riwayat.index')->with('success', 'Transaksi berhasil dihapus!');
    }
}
