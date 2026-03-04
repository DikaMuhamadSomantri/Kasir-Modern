<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with('transaction')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('invoice.index', compact('invoices'));
    }

    public function show($id)
    {
        $invoice = Invoice::with(['transaction.transactionItems.item', 'user'])
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        return view('invoice.show', compact('invoice'));
    }

    public function download($id)
    {
        $invoice = Invoice::with(['transaction.transactionItems.item', 'user'])
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        $pdf = Pdf::loadView('invoice.pdf', compact('invoice'));
        $pdf->setPaper('a4', 'portrait');

        return $pdf->download($invoice->invoice_number . '.pdf');
    }

    public function print($id)
    {
        $invoice = Invoice::with(['transaction.transactionItems.item', 'user'])
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        return view('invoice.print', compact('invoice'));
    }
}
