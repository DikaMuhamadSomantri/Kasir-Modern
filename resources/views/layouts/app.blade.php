<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CatatKeu') - Catatan Keuangan</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .sidebar-link.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white !important;
        }
        .sidebar-link { transition: all 0.2s ease; }
        .sidebar-link:hover:not(.active) { background: rgba(102,126,234,0.1); color: #667eea; }
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #667eea; border-radius: 10px; }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-50 font-sans">

<div class="flex h-screen overflow-hidden">

    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow-xl flex flex-col flex-shrink-0 overflow-y-auto">
        <div class="flex items-center justify-center h-16 px-6 border-b border-gray-100">
            <div class="flex items-center space-x-2">
                <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <i class="fas fa-wallet text-white text-sm"></i>
                </div>
                <span class="text-lg font-bold text-gray-800">CatatKeu</span>
            </div>
        </div>

        <div class="px-4 py-4 border-b border-gray-100">
            <div class="flex items-center space-x-3">
                <div class="w-9 h-9 rounded-full flex items-center justify-center text-white text-sm font-bold" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-gray-800 truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-500 truncate">{{ auth()->user()->email }}</p>
                </div>
            </div>
        </div>

        <nav class="flex-1 px-3 py-4 space-y-1">
            <a href="{{ route('dashboard') }}" class="sidebar-link flex items-center space-x-3 px-3 py-2.5 rounded-xl text-gray-600 font-medium {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt w-5 text-center"></i><span>Dashboard</span>
            </a>
            <a href="{{ route('items.index') }}" class="sidebar-link flex items-center space-x-3 px-3 py-2.5 rounded-xl text-gray-600 font-medium {{ request()->routeIs('items.*') ? 'active' : '' }}">
                <i class="fas fa-box w-5 text-center"></i><span>Manajemen Item</span>
            </a>
            <a href="{{ route('kasir.index') }}" class="sidebar-link flex items-center space-x-3 px-3 py-2.5 rounded-xl text-gray-600 font-medium {{ request()->routeIs('kasir.index') || request()->routeIs('kasir.store') ? 'active' : '' }}">
                <i class="fas fa-cash-register w-5 text-center"></i><span>Kasir</span>
            </a>
            <a href="{{ route('riwayat.index') }}" class="sidebar-link flex items-center space-x-3 px-3 py-2.5 rounded-xl text-gray-600 font-medium {{ request()->routeIs('riwayat.*') ? 'active' : '' }}">
                <i class="fas fa-history w-5 text-center"></i><span>Catatan Kasir</span>
            </a>
            <a href="{{ route('invoice.index') }}" class="sidebar-link flex items-center space-x-3 px-3 py-2.5 rounded-xl text-gray-600 font-medium {{ request()->routeIs('invoice.*') ? 'active' : '' }}">
                <i class="fas fa-file-invoice w-5 text-center"></i><span>Invoice</span>
            </a>
        </nav>

        <div class="px-3 py-4 border-t border-gray-100">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center space-x-3 px-3 py-2.5 rounded-xl text-red-500 font-medium hover:bg-red-50 transition">
                    <i class="fas fa-sign-out-alt w-5 text-center"></i><span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <header class="bg-white shadow-sm z-10">
            <div class="flex items-center justify-between px-6 h-16">
                <div>
                    <h1 class="text-xl font-bold text-gray-800">@yield('page-title', 'Dashboard')</h1>
                    <p class="text-xs text-gray-400">@yield('page-subtitle', '')</p>
                </div>
                <div class="flex items-center space-x-3">
                    <span class="text-sm text-gray-500 hidden sm:block">{{ now()->translatedFormat('l, d F Y') }}</span>
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-6">
            @if(session('success'))
                <div class="mb-4 flex items-center p-4 rounded-xl bg-green-50 border border-green-200 text-green-800">
                    <i class="fas fa-check-circle mr-3 text-green-500"></i><span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="mb-4 flex items-center p-4 rounded-xl bg-red-50 border border-red-200 text-red-800">
                    <i class="fas fa-exclamation-circle mr-3 text-red-500"></i><span>{{ session('error') }}</span>
                </div>
            @endif
            @if($errors->any())
                <div class="mb-4 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800">
                    <i class="fas fa-exclamation-triangle mr-2 text-red-500"></i><strong>Ada kesalahan:</strong>
                    <ul class="mt-1 ml-4 list-disc text-sm">
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>

@stack('scripts')
</body>
</html>
