@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan keuangan Anda')

@section('content')

<!-- Stats Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between mb-4">
            <span class="text-sm font-medium text-gray-500">Total Item</span>
            <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:linear-gradient(135deg,#667eea,#764ba2)">
                <i class="fas fa-box text-white text-sm"></i>
            </div>
        </div>
        <div class="text-3xl font-extrabold text-gray-900">{{ number_format($totalItems) }}</div>
        <p class="text-xs text-gray-400 mt-1">Item terdaftar</p>
    </div>
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between mb-4">
            <span class="text-sm font-medium text-gray-500">Transaksi Hari Ini</span>
            <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:linear-gradient(135deg,#11998e,#38ef7d)">
                <i class="fas fa-receipt text-white text-sm"></i>
            </div>
        </div>
        <div class="text-3xl font-extrabold text-gray-900">{{ number_format($todayTransactions) }}</div>
        <p class="text-xs text-gray-400 mt-1">Transaksi hari ini</p>
    </div>
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between mb-4">
            <span class="text-sm font-medium text-gray-500">Total Pendapatan</span>
            <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:linear-gradient(135deg,#f093fb,#f5576c)">
                <i class="fas fa-coins text-white text-sm"></i>
            </div>
        </div>
        <div class="text-2xl font-extrabold text-gray-900">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
        <p class="text-xs text-gray-400 mt-1">Total semua transaksi</p>
    </div>
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between mb-4">
            <span class="text-sm font-medium text-gray-500">Total Invoice</span>
            <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:linear-gradient(135deg,#4facfe,#00f2fe)">
                <i class="fas fa-file-invoice text-white text-sm"></i>
            </div>
        </div>
        <div class="text-3xl font-extrabold text-gray-900">{{ number_format($totalInvoices) }}</div>
        <p class="text-xs text-gray-400 mt-1">Invoice dibuat</p>
    </div>
</div>

<!-- Charts -->
<div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
    <!-- Daily Income Chart -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-base font-bold text-gray-900">Pemasukan 7 Hari Terakhir</h3>
                <p class="text-xs text-gray-400">Grafik pemasukan harian</p>
            </div>
            <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background:linear-gradient(135deg,#667eea,#764ba2)">
                <i class="fas fa-chart-bar text-white text-xs"></i>
            </div>
        </div>
        <canvas id="dailyIncomeChart" height="180"></canvas>
    </div>

    <!-- Monthly Transactions Chart -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-base font-bold text-gray-900">Transaksi Per Bulan</h3>
                <p class="text-xs text-gray-400">6 bulan terakhir</p>
            </div>
            <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background:linear-gradient(135deg,#11998e,#38ef7d)">
                <i class="fas fa-chart-line text-white text-xs"></i>
            </div>
        </div>
        <canvas id="monthlyTransChart" height="180"></canvas>
    </div>
</div>

<!-- Quick Actions -->
<div class="mt-6 grid grid-cols-2 sm:grid-cols-4 gap-4">
    <a href="{{ route('items.create') }}" class="flex flex-col items-center justify-center p-5 bg-white rounded-2xl border border-dashed border-purple-200 text-purple-600 hover:bg-purple-50 hover:border-purple-400 transition group">
        <i class="fas fa-plus-circle text-2xl mb-2 group-hover:scale-110 transition-transform"></i>
        <span class="text-sm font-semibold">Tambah Item</span>
    </a>
    <a href="{{ route('kasir.index') }}" class="flex flex-col items-center justify-center p-5 bg-white rounded-2xl border border-dashed border-green-200 text-green-600 hover:bg-green-50 hover:border-green-400 transition group">
        <i class="fas fa-cash-register text-2xl mb-2 group-hover:scale-110 transition-transform"></i>
        <span class="text-sm font-semibold">Buka Kasir</span>
    </a>
    <a href="{{ route('riwayat.index') }}" class="flex flex-col items-center justify-center p-5 bg-white rounded-2xl border border-dashed border-blue-200 text-blue-600 hover:bg-blue-50 hover:border-blue-400 transition group">
        <i class="fas fa-history text-2xl mb-2 group-hover:scale-110 transition-transform"></i>
        <span class="text-sm font-semibold">Lihat Riwayat</span>
    </a>
    <a href="{{ route('invoice.index') }}" class="flex flex-col items-center justify-center p-5 bg-white rounded-2xl border border-dashed border-orange-200 text-orange-600 hover:bg-orange-50 hover:border-orange-400 transition group">
        <i class="fas fa-file-invoice text-2xl mb-2 group-hover:scale-110 transition-transform"></i>
        <span class="text-sm font-semibold">Lihat Invoice</span>
    </a>
</div>

@endsection

@push('scripts')
<script>
// Daily Income Chart
const dailyLabels = @json($last7Days->keys()->map(fn($d) => \Carbon\Carbon::parse($d)->format('d M')));
const dailyData   = @json($last7Days->values());

new Chart(document.getElementById('dailyIncomeChart'), {
    type: 'bar',
    data: {
        labels: dailyLabels,
        datasets: [{
            label: 'Pemasukan (Rp)',
            data: dailyData,
            backgroundColor: 'rgba(102,126,234,0.8)',
            borderRadius: 8,
            borderSkipped: false,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: v => 'Rp ' + new Intl.NumberFormat('id').format(v),
                    font: { size: 10 }
                },
                grid: { color: 'rgba(0,0,0,0.04)' }
            },
            x: { grid: { display: false } }
        }
    }
});

// Monthly Transactions Chart
const monthLabels = @json($last6Months->keys()->map(fn($m) => \Carbon\Carbon::parse($m . '-01')->isoFormat('MMM Y')));
const monthData   = @json($last6Months->values());

new Chart(document.getElementById('monthlyTransChart'), {
    type: 'line',
    data: {
        labels: monthLabels,
        datasets: [{
            label: 'Jumlah Transaksi',
            data: monthData,
            borderColor: '#11998e',
            backgroundColor: 'rgba(17,153,142,0.1)',
            borderWidth: 3,
            fill: true,
            tension: 0.4,
            pointBackgroundColor: '#11998e',
            pointRadius: 5,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { stepSize: 1, font: { size: 10 } },
                grid: { color: 'rgba(0,0,0,0.04)' }
            },
            x: { grid: { display: false } }
        }
    }
});
</script>
@endpush
