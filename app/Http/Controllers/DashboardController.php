<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Item;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        // Stats
        $totalItems       = Item::where('user_id', $userId)->count();
        $todayTransactions = Transaction::where('user_id', $userId)
            ->whereDate('created_at', today())->count();
        $totalRevenue     = Transaction::where('user_id', $userId)->sum('total_price');
        $totalInvoices    = Invoice::where('user_id', $userId)->count();

        // Chart: Daily income last 7 days
        $dailyIncome = Transaction::where('user_id', $userId)
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total_price) as total'))
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total', 'date');

        $last7Days = collect();
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $last7Days[$date] = $dailyIncome[$date] ?? 0;
        }

        // Chart: Monthly transactions last 6 months
        $monthlyTransactions = Transaction::where('user_id', $userId)
            ->where('created_at', '>=', now()->subMonths(5)->startOfMonth())
            ->select(DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month"), DB::raw('COUNT(*) as count'))
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month');

        $last6Months = collect();
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i)->format('Y-m');
            $last6Months[$month] = $monthlyTransactions[$month] ?? 0;
        }

        return view('dashboard.index', compact(
            'totalItems',
            'todayTransactions',
            'totalRevenue',
            'totalInvoices',
            'last7Days',
            'last6Months'
        ));
    }
}
