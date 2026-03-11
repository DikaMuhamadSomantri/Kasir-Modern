<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CatatKeu') - Catatan Keuangan</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        // Apply dark mode immediately to avoid flash
        (function() {
            const theme = localStorage.getItem('theme') || 'light';
            document.documentElement.className = theme;
        })();
    </script>

    <style>
        * { font-family: 'Inter', sans-serif; }

        /* ---- Color tokens ---- */
        :root {
            --green-900: #1a3d2b;
            --green-800: #1f4d34;
            --green-700: #2d6a4f;
            --green-600: #40916c;
            --green-500: #52b788;
            --green-400: #74c69d;
            --green-100: #d8f3dc;
            --sidebar-bg: #1a3d2b;
            --sidebar-hover: rgba(64,145,108,0.25);
            --sidebar-active-from: #2d6a4f;
            --sidebar-active-to: #40916c;
            --body-bg: #f0faf4;
            --card-bg: #ffffff;
            --header-bg: #ffffff;
            --text-main: #1a3d2b;
            --text-sub: #4b7a5e;
            --border-color: #c7e8d3;
        }
        html.dark {
            --body-bg: #0d1f16;
            --card-bg: #132315;
            --header-bg: #111e14;
            --text-main: #d8f3dc;
            --text-sub: #74c69d;
            --border-color: #2d6a4f;
            --sidebar-bg: #0d1a10;
            --sidebar-hover: rgba(64,145,108,0.2);
        }

        body {
            background-color: var(--body-bg);
            color: var(--text-main);
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        /* ---- Scrollbar ---- */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--green-600); border-radius: 10px; }

        /* ---- Sidebar ---- */
        #sidebar {
            background: var(--sidebar-bg);
            width: 260px;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 50;
            transform: translateX(-100%);
            transition: transform 0.35s cubic-bezier(0.4,0,0.2,1), box-shadow 0.35s ease;
            overflow-y: auto;
        }
        #sidebar.open {
            transform: translateX(0);
            box-shadow: 8px 0 32px rgba(0,0,0,0.35);
        }
        @media (min-width: 1024px) {
            #sidebar {
                position: relative;
                transform: translateX(0) !important;
                box-shadow: none;
                height: 100vh;
            }
            #sidebar-overlay { display: none !important; }
        }

        #sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.55);
            z-index: 40;
            backdrop-filter: blur(2px);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        #sidebar-overlay.open { display: block; opacity: 1; }

        /* ---- Sidebar links ---- */
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            border-radius: 12px;
            color: #a8d5b8;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.25s ease;
            position: relative;
            overflow: hidden;
        }
        .sidebar-link:hover:not(.active) {
            background: var(--sidebar-hover);
            color: #d8f3dc;
            transform: translateX(4px);
        }
        .sidebar-link.active {
            background: linear-gradient(135deg, #2d6a4f, #52b788);
            color: #ffffff;
            box-shadow: 0 4px 16px rgba(64,145,108,0.35);
        }
        .sidebar-link .icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255,255,255,0.08);
            flex-shrink: 0;
            transition: background 0.25s;
        }
        .sidebar-link.active .icon {
            background: rgba(255,255,255,0.22);
        }

        /* ---- Header ---- */
        #main-header {
            background: var(--header-bg);
            border-bottom: 1px solid var(--border-color);
            transition: background 0.3s ease, border-color 0.3s ease;
        }

        /* ---- Cards & content ---- */
        .content-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            transition: background 0.3s ease, border-color 0.3s ease;
        }

        /* ---- Dark mode toggle ---- */
        #dark-toggle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            background: rgba(64,145,108,0.15);
            border: 1.5px solid var(--green-600);
            color: var(--green-600);
            transition: all 0.3s ease;
        }
        html.dark #dark-toggle {
            background: rgba(74,198,157,0.15);
            color: #74c69d;
            border-color: #74c69d;
        }
        #dark-toggle:hover {
            transform: rotate(20deg) scale(1.1);
            background: var(--green-600);
            color: #fff;
        }

        /* ---- Avatar ---- */
        .user-avatar {
            background: linear-gradient(135deg, #2d6a4f, #74c69d);
            color: white;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        /* ---- Animations ---- */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(18px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-12px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes pulse-ring {
            0%   { box-shadow: 0 0 0 0 rgba(64,145,108,0.4); }
            70%  { box-shadow: 0 0 0 8px rgba(64,145,108,0); }
            100% { box-shadow: 0 0 0 0 rgba(64,145,108,0); }
        }

        #page-main { animation: fadeInUp 0.45s ease both; }

        .alert-anim { animation: slideDown 0.4s ease both; }

        /* ---- Notification ---- */
        .alert-success { background: #d1fae5; border-color: #6ee7b7; color: #065f46; }
        .alert-error   { background: #fee2e2; border-color: #fca5a5; color: #7f1d1d; }
        html.dark .alert-success { background: #0d3321; border-color: #2d6a4f; color: #74c69d; }
        html.dark .alert-error   { background: #3b1a1a; border-color: #ef4444; color: #fca5a5; }

        /* ---- Main area ---- */
        #main-content-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
            min-height: 0;
            overflow: hidden;
        }
        #layout-root {
            display: flex;
            height: 100vh;
            overflow: hidden;
        }
    </style>
    @stack('styles')
</head>
<body>

<div id="layout-root">
    <!-- Sidebar overlay (mobile) -->
    <div id="sidebar-overlay" onclick="closeSidebar()"></div>

    <!-- Sidebar -->
    <aside id="sidebar">
        <!-- Logo -->
        <div class="flex items-center gap-3 px-5 py-5 border-b border-white/10">
            <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0"
                 style="background: linear-gradient(135deg, #40916c, #74c69d);">
                <i class="fas fa-cash-register text-white text-sm"></i>
            </div>
            <span class="text-lg font-bold text-white tracking-tight">CatatKeu</span>
            <!-- Close on mobile -->
            <button onclick="closeSidebar()"
                    class="ml-auto lg:hidden text-green-300 hover:text-white p-1 rounded-lg hover:bg-white/10 transition">
                <i class="fas fa-times text-sm"></i>
            </button>
        </div>

        <!-- User info -->
        <div class="px-4 py-4 border-b border-white/10">
            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 p-2 rounded-xl hover:bg-white/10 transition group">
                <div class="w-10 h-10 rounded-full user-avatar flex items-center justify-center text-sm flex-shrink-0">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-white truncate leading-tight">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-green-300 truncate">{{ auth()->user()->email }}</p>
                </div>
                <i class="fas fa-pen text-xs text-green-400 group-hover:text-white transition"></i>
            </a>
        </div>

        <!-- Nav links -->
        <nav class="flex-1 px-3 py-4 space-y-1">
            <a href="{{ route('dashboard') }}"
               class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="icon"><i class="fas fa-tachometer-alt text-sm"></i></span>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('items.index') }}"
               class="sidebar-link {{ request()->routeIs('items.*') ? 'active' : '' }}">
                <span class="icon"><i class="fas fa-box text-sm"></i></span>
                <span>Manajemen Item</span>
            </a>
            <a href="{{ route('kasir.index') }}"
               class="sidebar-link {{ request()->routeIs('kasir.index') || request()->routeIs('kasir.store') ? 'active' : '' }}">
                <span class="icon"><i class="fas fa-cash-register text-sm"></i></span>
                <span>Kasir</span>
            </a>
            <a href="{{ route('riwayat.index') }}"
               class="sidebar-link {{ request()->routeIs('riwayat.*') ? 'active' : '' }}">
                <span class="icon"><i class="fas fa-history text-sm"></i></span>
                <span>Catatan Kasir</span>
            </a>
            <a href="{{ route('invoice.index') }}"
               class="sidebar-link {{ request()->routeIs('invoice.*') ? 'active' : '' }}">
                <span class="icon"><i class="fas fa-file-invoice text-sm"></i></span>
                <span>Invoice</span>
            </a>

            <div class="pt-3 border-t border-white/10 mt-3">
                <a href="{{ route('profile.edit') }}"
                   class="sidebar-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                    <span class="icon"><i class="fas fa-user-cog text-sm"></i></span>
                    <span>Profil</span>
                </a>
            </div>
        </nav>

        <!-- Logout -->
        <div class="px-3 py-4 border-t border-white/10">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-red-300 hover:bg-red-900/30 hover:text-red-200 font-medium text-sm transition-all duration-200">
                    <span class="icon bg-red-900/30"><i class="fas fa-sign-out-alt text-sm"></i></span>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <div id="main-content-wrapper">
        <!-- Header -->
        <header id="main-header" class="z-30 flex-shrink-0">
            <div class="flex items-center justify-between px-4 sm:px-6 h-16">
                <!-- Left: Hamburger + Title -->
                <div class="flex items-center gap-3">
                    <button id="hamburger-btn" onclick="openSidebar()"
                            class="lg:hidden w-9 h-9 flex items-center justify-center rounded-xl border transition-all duration-200"
                            style="border-color: var(--border-color); color: var(--green-600);"
                            aria-label="Buka menu">
                        <i class="fas fa-bars text-sm"></i>
                    </button>
                    <div>
                        <h1 class="text-base sm:text-lg font-bold leading-tight" style="color: var(--text-main);">
                            @yield('page-title', 'Dashboard')
                        </h1>
                        <p class="text-xs hidden sm:block" style="color: var(--text-sub);">
                            @yield('page-subtitle', '')
                        </p>
                    </div>
                </div>

                <!-- Right: Date + Dark Mode toggle -->
                <div class="flex items-center gap-3">
                    <span class="text-xs hidden sm:block" style="color: var(--text-sub);">
                        {{ now()->translatedFormat('l, d F Y') }}
                    </span>
                    <button id="dark-toggle" aria-label="Toggle dark mode" onclick="toggleDark()">
                        <i id="dark-icon" class="fas fa-moon text-sm"></i>
                    </button>
                </div>
            </div>
        </header>

        <!-- Page content -->
        <main id="page-main" class="flex-1 overflow-y-auto p-4 sm:p-6">
            @if(session('success'))
                <div class="alert-anim mb-4 flex items-center p-4 rounded-xl border alert-success">
                    <i class="fas fa-check-circle mr-3"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="alert-anim mb-4 flex items-center p-4 rounded-xl border alert-error">
                    <i class="fas fa-exclamation-circle mr-3"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif
            @if($errors->any())
                <div class="alert-anim mb-4 p-4 rounded-xl border alert-error">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    <strong>Ada kesalahan:</strong>
                    <ul class="mt-1 ml-4 list-disc text-sm">
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>

<script>
    /* ----- Sidebar ----- */
    function openSidebar() {
        document.getElementById('sidebar').classList.add('open');
        document.getElementById('sidebar-overlay').classList.add('open');
        document.body.style.overflow = 'hidden';
    }
    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('open');
        document.getElementById('sidebar-overlay').classList.remove('open');
        document.body.style.overflow = '';
    }

    /* ----- Dark Mode ----- */
    function applyTheme(theme) {
        document.documentElement.className = theme;
        localStorage.setItem('theme', theme);
        const icon = document.getElementById('dark-icon');
        if (icon) {
            icon.className = theme === 'dark' ? 'fas fa-sun text-sm' : 'fas fa-moon text-sm';
        }
    }
    function toggleDark() {
        const current = document.documentElement.className;
        applyTheme(current === 'dark' ? 'light' : 'dark');
    }
    // Set correct icon on load
    document.addEventListener('DOMContentLoaded', function() {
        const theme = localStorage.getItem('theme') || 'light';
        applyTheme(theme);
    });
</script>

@stack('scripts')
</body>
</html>
