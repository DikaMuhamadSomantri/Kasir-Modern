<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CatatKeu - Aplikasi Catatan Keuangan</title>
    <meta name="description" content="CatatKeu - Solusi lengkap manajemen keuangan bisnis. Kasir, Invoice, Dashboard, dan lebih banyak lagi.">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- AOS Animation Library -->
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <style>
        * { font-family: 'Inter', sans-serif; }
        html { scroll-behavior: smooth; }

        /* ─── Color Variables ─── */
        :root {
            --g900: #1b4332;
            --g800: #2d6a4f;
            --g700: #40916c;
            --g500: #52b788;
            --g400: #74c69d;
            --g200: #b7e4c7;
            --g100: #d8f3dc;
            --g50:  #f0faf4;
        }

        /* ─── Animated Mesh Gradient Hero ─── */
        .hero-bg {
            background: linear-gradient(135deg, #f0faf4 0%, #d8f3dc 30%, #b7e4c7 60%, #f0faf4 100%);
            background-size: 300% 300%;
            animation: gradientShift 10s ease infinite;
            position: relative;
            overflow: hidden;
        }
        @keyframes gradientShift {
            0%   { background-position: 0% 50%; }
            50%  { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* ─── Floating blobs ─── */
        .blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
            opacity: 0.3;
            animation: floatBlob 12s ease-in-out infinite;
            pointer-events: none;
        }
        .blob-a { width: 500px; height: 500px; background: #40916c; top: -150px; right: -100px; animation-delay: 0s; }
        .blob-b { width: 350px; height: 350px; background: #74c69d; bottom: -100px; left: -80px; animation-delay: 4s; }
        .blob-c { width: 250px; height: 250px; background: #52b788; top: 40%; left: 30%; animation-delay: 2s; }
        @keyframes floatBlob {
            0%,100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(20px,-20px) scale(1.05); }
            66% { transform: translate(-15px,15px) scale(0.97); }
        }

        /* ─── Navbar ─── */
        #navbar {
            position: fixed; top: 0; width: 100%; z-index: 100;
            background: rgba(240,250,244,0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(64,145,108,0.15);
            transition: background .3s, box-shadow .3s;
        }
        #navbar.scrolled {
            background: rgba(240,250,244,0.97);
            box-shadow: 0 2px 24px rgba(64,145,108,0.12);
        }

        /* ─── Buttons ─── */
        .btn-primary {
            background: linear-gradient(135deg, var(--g800), var(--g500));
            color: #fff;
            font-weight: 700;
            border-radius: 16px;
            padding: 14px 32px;
            display: inline-flex; align-items: center; gap: 10px;
            transition: all .3s cubic-bezier(.4,0,.2,1);
            box-shadow: 0 6px 24px rgba(64,145,108,0.35);
            font-size: 1rem;
        }
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 36px rgba(64,145,108,0.5);
        }
        .btn-secondary {
            background: #fff;
            color: var(--g800);
            border: 2px solid var(--g400);
            font-weight: 700;
            border-radius: 16px;
            padding: 14px 32px;
            display: inline-flex; align-items: center; gap: 10px;
            transition: all .3s cubic-bezier(.4,0,.2,1);
            font-size: 1rem;
        }
        .btn-secondary:hover {
            background: var(--g50);
            border-color: var(--g700);
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(64,145,108,0.15);
        }
        .btn-sm {
            background: linear-gradient(135deg, var(--g800), var(--g500));
            color: #fff; font-weight: 700; border-radius: 999px;
            padding: 8px 20px; font-size: .875rem;
            display: inline-flex; align-items: center; gap: 6px;
            transition: all .25s ease;
            box-shadow: 0 3px 12px rgba(64,145,108,0.3);
        }
        .btn-sm:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(64,145,108,0.45); }

        /* ─── Floating card (hero) ─── */
        .float-card {
            background: #fff;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(64,145,108,0.15);
            border: 1px solid var(--g100);
            animation: floatCard 5s ease-in-out infinite;
        }
        @keyframes floatCard {
            0%,100% { transform: translateY(0); }
            50%      { transform: translateY(-12px); }
        }

        /* ─── Feature cards ─── */
        .feature-card {
            background: #fff;
            border: 1.5px solid var(--g100);
            border-radius: 20px;
            transition: all .3s cubic-bezier(.4,0,.2,1);
        }
        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 24px 48px rgba(64,145,108,0.14);
            border-color: var(--g400);
        }
        .feature-icon {
            width: 56px; height: 56px; border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
            background: linear-gradient(135deg, var(--g800), var(--g500));
            color: #fff;
            flex-shrink: 0;
        }

        /* ─── Stat cards ─── */
        .stat-num {
            font-size: 2.2rem; font-weight: 900; line-height:1;
            background: linear-gradient(135deg, var(--g800), var(--g600, #52b788));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }

        /* ─── CTA Section ─── */
        .cta-section {
            background: linear-gradient(135deg, var(--g900) 0%, var(--g800) 50%, var(--g700) 100%);
            position: relative; overflow: hidden;
        }
        .cta-section::before {
            content: ''; position: absolute; inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%2374c69d' fill-opacity='0.06'%3E%3Ccircle cx='30' cy='30' r='4'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        /* ─── Ticker / badge ─── */
        @keyframes badgePulse {
            0%,100% { box-shadow: 0 0 0 0 rgba(82,183,136,0.4); }
            50% { box-shadow: 0 0 0 8px rgba(82,183,136,0); }
        }
        .live-badge { animation: badgePulse 2s infinite; }

        /* ─── Scroll reveal base ─── */
        [data-aos] { transition-timing-function: cubic-bezier(0.4,0,0.2,1) !important; }

        /* ─── Nav links ─── */
        .nav-link {
            color: #2d6a4f; font-weight: 600; font-size: .9rem;
            position: relative; padding-bottom: 2px;
            transition: color .2s;
        }
        .nav-link::after {
            content: ''; position: absolute; left: 0; bottom: 0;
            width: 0; height: 2px; background: var(--g500);
            transition: width .25s ease;
            border-radius: 2px;
        }
        .nav-link:hover { color: var(--g700); }
        .nav-link:hover::after { width: 100%; }

        /* ─── Count up ─── */
        .countup { display: inline-block; }

        /* ─── Testimonial ─── */
        .testi-card {
            background: #fff;
            border: 1.5px solid var(--g100);
            border-radius: 20px;
            transition: all .3s ease;
        }
        .testi-card:hover { border-color: var(--g400); box-shadow: 0 12px 32px rgba(64,145,108,0.1); }

        /* ─── Section bg alternation ─── */
        .section-light { background: #fff; }
        .section-tinted { background: var(--g50); }

        /* ─── Chart bars animation ─── */
        .bar-anim {
            animation: barGrow 1.2s cubic-bezier(.4,0,.2,1) both;
            transform-origin: bottom;
        }
        @keyframes barGrow {
            from { transform: scaleY(0); }
            to   { transform: scaleY(1); }
        }
    </style>
</head>
<body class="bg-white text-gray-800">

<!-- ═══════════ NAVBAR ═══════════ -->
<nav id="navbar">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <a href="#home" class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center"
                     style="background: linear-gradient(135deg, #2d6a4f, #52b788);">
                    <i class="fas fa-cash-register text-white text-sm"></i>
                </div>
                <span class="text-xl font-extrabold" style="color: #1b4332;">CatatKeu</span>
            </a>

            <!-- Desktop links -->
            <div class="hidden md:flex items-center gap-8">
                <a href="#home" class="nav-link">Beranda</a>
                <a href="#features" class="nav-link">Fitur</a>
                <a href="#testimonial" class="nav-link">Testimoni</a>
                <a href="{{ route('login') }}" class="nav-link">Masuk</a>
                <a href="{{ route('register') }}" class="btn-sm">
                    <i class="fas fa-rocket text-xs"></i> Daftar Gratis
                </a>
            </div>

            <!-- Mobile buttons -->
            <div class="md:hidden flex items-center gap-2">
                <a href="{{ route('login') }}" class="text-sm font-semibold" style="color: #2d6a4f;">Masuk</a>
                <a href="{{ route('register') }}" class="btn-sm text-xs" style="padding: 7px 16px;">Daftar</a>
            </div>
        </div>
    </div>
</nav>

<!-- ═══════════ HERO ═══════════ -->
<section id="home" class="hero-bg min-h-screen flex items-center pt-16 relative">
    <div class="blob blob-a"></div>
    <div class="blob blob-b"></div>
    <div class="blob blob-c"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 relative z-10 w-full">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

            <!-- Text -->
            <div class="space-y-7" data-aos="fade-right" data-aos-duration="800">
                <!-- Badge -->
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full font-semibold text-sm live-badge"
                     style="background: rgba(82,183,136,0.12); border: 1.5px solid rgba(82,183,136,0.3); color: #2d6a4f;">
                    <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse inline-block"></span>
                    ✨ Aplikasi Keuangan Bisnis Terpercaya
                </div>

                <h1 class="text-5xl lg:text-6xl xl:text-7xl font-black leading-[1.08] text-gray-900">
                    Kelola
                    <span class="relative inline-block"
                          style="background:linear-gradient(135deg,#2d6a4f,#52b788);-webkit-background-clip:text;-webkit-text-fill-color:transparent;">
                        Keuangan
                    </span><br>
                    Bisnis Anda<br>
                    <span class="text-4xl lg:text-5xl font-bold text-gray-500">dengan Mudah</span>
                </h1>

                <p class="text-lg text-gray-600 leading-relaxed max-w-lg">
                    CatatKeu menyederhanakan pengelolaan keuangan bisnis Anda — dari transaksi kasir, manajemen item, hingga invoice PDF otomatis.
                </p>

                <!-- CTA Buttons -->
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('register') }}" class="btn-primary">
                        <i class="fas fa-rocket"></i>
                        <span>Mulai Gratis Sekarang</span>
                    </a>
                    <a href="{{ route('login') }}" class="btn-secondary">
                        <i class="fas fa-sign-in-alt"></i>
                        <span>Masuk</span>
                    </a>
                </div>

                <!-- Stats -->
                <div class="flex gap-8 pt-4 border-t" style="border-color: rgba(64,145,108,0.2);">
                    <div>
                        <div class="stat-num" id="stat1">10K+</div>
                        <div class="text-xs font-medium text-gray-500 mt-1">Pengguna Aktif</div>
                    </div>
                    <div class="border-l pl-8" style="border-color: rgba(64,145,108,0.2);">
                        <div class="stat-num" id="stat2">500K+</div>
                        <div class="text-xs font-medium text-gray-500 mt-1">Transaksi Tercatat</div>
                    </div>
                    <div class="border-l pl-8" style="border-color: rgba(64,145,108,0.2);">
                        <div class="stat-num" id="stat3">99.9%</div>
                        <div class="text-xs font-medium text-gray-500 mt-1">Uptime</div>
                    </div>
                </div>
            </div>

            <!-- Floating Dashboard Card -->
            <div class="hidden lg:flex justify-center" data-aos="fade-left" data-aos-duration="900" data-aos-delay="200">
                <div class="relative">
                    <!-- Decorative circles -->
                    <div class="absolute -top-8 -right-8 w-64 h-64 rounded-full opacity-20"
                         style="background: radial-gradient(circle, #52b788, transparent);"></div>
                    <div class="absolute -bottom-8 -left-8 w-48 h-48 rounded-full opacity-15"
                         style="background: radial-gradient(circle, #40916c, transparent);"></div>

                    <!-- Main card -->
                    <div class="float-card p-7 w-80 relative z-10">
                        <!-- Header -->
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide" style="color: #52b788;">Total Pendapatan Bulan Ini</p>
                                <p class="text-3xl font-black mt-1" style="color: #1b4332;">Rp 12.5M</p>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold"
                                  style="background: #d8f3dc; color: #1b4332;">+24%</span>
                        </div>

                        <!-- Chart bars -->
                        <div class="h-24 flex items-end gap-1.5 px-1 mb-4"
                             style="background: linear-gradient(to top, rgba(82,183,136,0.06), transparent); border-radius: 10px; padding: 8px 8px 0;">
                            @foreach([35,55,42,78,62,90,68,82,58,95,72,88] as $idx => $h)
                            <div class="flex-1 rounded-t-lg bar-anim"
                                 style="height:{{ $h }}%; background: linear-gradient(to top, #2d6a4f, #74c69d); animation-delay: {{ $idx * 0.08 }}s;"></div>
                            @endforeach
                        </div>

                        <!-- Mini stats -->
                        <div class="grid grid-cols-3 gap-2">
                            <div class="rounded-xl p-3 text-center" style="background: #f0faf4;">
                                <div class="text-xs text-gray-400 mb-0.5">Item</div>
                                <div class="font-bold" style="color: #2d6a4f;">48</div>
                            </div>
                            <div class="rounded-xl p-3 text-center" style="background: #f0faf4;">
                                <div class="text-xs text-gray-400 mb-0.5">Invoice</div>
                                <div class="font-bold" style="color: #2d6a4f;">127</div>
                            </div>
                            <div class="rounded-xl p-3 text-center" style="background: #f0faf4;">
                                <div class="text-xs text-gray-400 mb-0.5">Kasir</div>
                                <div class="font-bold" style="color: #2d6a4f;">203</div>
                            </div>
                        </div>

                        <!-- Live indicator -->
                        <div class="mt-4 flex items-center gap-2 text-xs" style="color: #52b788;">
                            <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse inline-block"></span>
                            Data diperbarui secara real-time
                        </div>
                    </div>

                    <!-- Mini floating card -->
                    <div class="absolute -bottom-6 -left-12 bg-white rounded-2xl shadow-xl p-4 border flex items-center gap-3 z-20"
                         style="border-color: #d8f3dc; animation: floatCard 4s ease-in-out infinite; animation-delay: 1.5s;">
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0"
                             style="background: linear-gradient(135deg,#2d6a4f,#52b788);">
                            <i class="fas fa-file-invoice text-white text-xs"></i>
                        </div>
                        <div>
                            <div class="text-xs text-gray-400">Invoice baru</div>
                            <div class="text-sm font-bold" style="color: #1b4332;">INV-0231 dibuat</div>
                        </div>
                    </div>

                    <!-- Another mini card -->
                    <div class="absolute -top-6 -right-12 bg-white rounded-2xl shadow-xl p-4 border flex items-center gap-3 z-20"
                         style="border-color: #d8f3dc; animation: floatCard 6s ease-in-out infinite; animation-delay: 0.8s; width: 170px;">
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0"
                             style="background: linear-gradient(135deg,#40916c,#74c69d);">
                            <i class="fas fa-cash-register text-white text-xs"></i>
                        </div>
                        <div>
                            <div class="text-xs text-gray-400">Transaksi</div>
                            <div class="text-sm font-bold" style="color: #1b4332;">+Rp 450K</div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Wavy divider -->
    <div class="absolute bottom-0 left-0 right-0">
        <svg viewBox="0 0 1440 80" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
            <path d="M0,40 C360,80 1080,0 1440,40 L1440,80 L0,80 Z" fill="#ffffff"/>
        </svg>
    </div>
</section>

<!-- ═══════════ TRUST BADGES ═══════════ -->
<section class="section-light py-12 border-b" style="border-color: #d8f3dc;">
    <div class="max-w-6xl mx-auto px-4">
        <p class="text-center text-sm font-semibold uppercase tracking-widest mb-8" style="color: #74c69d;">Dipercaya oleh lebih dari</p>
        <div class="flex flex-wrap justify-center gap-6 sm:gap-12">
            @foreach([['10.000+', 'Pengguna Aktif', 'fa-users'], ['Rp 5M+', 'Transaksi/Bulan', 'fa-coins'], ['99.9%', 'Uptime', 'fa-server'], ['4.9★', 'Rating Pengguna', 'fa-star']] as $trust)
            <div class="flex items-center gap-3" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center"
                     style="background: rgba(82,183,136,0.12);">
                    <i class="fas {{ $trust[2] }}" style="color: #40916c;"></i>
                </div>
                <div>
                    <div class="font-black text-lg leading-none" style="color: #1b4332;">{{ $trust[0] }}</div>
                    <div class="text-xs text-gray-500 mt-0.5">{{ $trust[1] }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ═══════════ FEATURES ═══════════ -->
<section id="features" class="section-tinted py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="inline-block px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider mb-4"
                  style="background: rgba(82,183,136,0.12); color: #2d6a4f; border: 1px solid rgba(82,183,136,0.25);">
                ⚡ Fitur Unggulan
            </span>
            <h2 class="text-4xl lg:text-5xl font-black text-gray-900">
                Semua yang Anda Butuhkan<br>
                <span style="background:linear-gradient(135deg,#2d6a4f,#52b788);-webkit-background-clip:text;-webkit-text-fill-color:transparent;">
                    Ada di CatatKeu
                </span>
            </h2>
            <p class="mt-4 text-lg text-gray-500 max-w-2xl mx-auto">
                Solusi lengkap untuk pengelolaan keuangan bisnis Anda dari A sampai Z.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
            @php
            $features = [
                ['icon' => 'fas fa-tachometer-alt', 'title' => 'Dashboard Analitik', 'desc' => 'Pantau performa bisnis dengan grafik interaktif dan statistik real-time yang mudah dipahami.', 'badge' => 'Real-time'],
                ['icon' => 'fas fa-box', 'title' => 'Manajemen Item', 'desc' => 'Kelola inventaris produk & jasa dengan fitur CRUD lengkap, pencarian instant, dan pagination.', 'badge' => 'CRUD'],
                ['icon' => 'fas fa-cash-register', 'title' => 'Sistem Kasir', 'desc' => 'Proses transaksi cepat dengan antarmuka kasir intuitif. Tambah item, hitung kembalian, bayar.', 'badge' => 'Cepat'],
                ['icon' => 'fas fa-file-invoice', 'title' => 'Invoice Otomatis', 'desc' => 'Invoice PDF dibuat otomatis setiap transaksi. Download atau cetak langsung dari browser.', 'badge' => 'PDF'],
                ['icon' => 'fas fa-history', 'title' => 'Riwayat Transaksi', 'desc' => 'Riwayat lengkap semua transaksi kasir dengan filter tanggal dan detail pembelian.', 'badge' => 'Filter'],
                ['icon' => 'fas fa-shield-alt', 'title' => 'Aman & Privat', 'desc' => 'Setiap akun memiliki data terpisah. Login Google atau email dengan verifikasi dua langkah.', 'badge' => 'Aman'],
            ];
            @endphp
            @foreach($features as $i => $f)
            <div class="feature-card p-7" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 100 }}">
                <div class="flex items-start gap-4 mb-5">
                    <div class="feature-icon">
                        <i class="{{ $f['icon'] }}"></i>
                    </div>
                    <span class="mt-1 px-2.5 py-0.5 rounded-full text-xs font-bold"
                          style="background: rgba(82,183,136,0.12); color: #2d6a4f; border: 1px solid rgba(82,183,136,0.2);">
                        {{ $f['badge'] }}
                    </span>
                </div>
                <h3 class="text-lg font-bold mb-2" style="color: #1b4332;">{{ $f['title'] }}</h3>
                <p class="text-gray-500 text-sm leading-relaxed">{{ $f['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ═══════════ HOW IT WORKS ═══════════ -->
<section class="section-light py-24">
    <div class="max-w-5xl mx-auto px-4 sm:px-6">
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="inline-block px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider mb-4"
                  style="background: rgba(82,183,136,0.12); color: #2d6a4f; border: 1px solid rgba(82,183,136,0.25);">
                🚀 Cara Kerja
            </span>
            <h2 class="text-4xl font-black text-gray-900">Mulai dalam <span style="background:linear-gradient(135deg,#2d6a4f,#52b788);-webkit-background-clip:text;-webkit-text-fill-color:transparent;">3 Langkah</span></h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 relative">
            <!-- Connector line (desktop) -->
            <div class="hidden md:block absolute top-10 left-1/4 right-1/4 h-0.5" style="background: linear-gradient(to right, #74c69d, #52b788);"></div>
            @foreach([['1', 'fa-user-plus', 'Daftar Akun', 'Buat akun gratis dalam beberapa detik. Bisa langsung pakai Google.'], ['2', 'fa-box', 'Tambah Item', 'Masukkan produk atau jasa bisnis Anda ke dalam daftar item.'], ['3', 'fa-chart-line', 'Pantau & Kasir', 'Mulai transaksi, cetak invoice, dan pantau laporan kapan saja.']] as $idx => $step)
            <div class="text-center" data-aos="fade-up" data-aos-delay="{{ $idx * 150 }}">
                <div class="w-20 h-20 rounded-full mx-auto mb-5 flex items-center justify-center relative"
                     style="background: linear-gradient(135deg, #2d6a4f, #52b788); box-shadow: 0 8px 24px rgba(64,145,108,0.35);">
                    <i class="fas {{ $step[1] }} text-white text-2xl"></i>
                    <span class="absolute -top-2 -right-2 w-7 h-7 rounded-full bg-white flex items-center justify-center text-xs font-black"
                          style="color: #2d6a4f; box-shadow: 0 2px 8px rgba(64,145,108,0.3);">{{ $step[0] }}</span>
                </div>
                <h3 class="font-bold text-lg mb-2" style="color: #1b4332;">{{ $step[2] }}</h3>
                <p class="text-gray-500 text-sm">{{ $step[3] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ═══════════ TESTIMONIAL ═══════════ -->
<section id="testimonial" class="section-tinted py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="inline-block px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider mb-4"
                  style="background: rgba(82,183,136,0.12); color: #2d6a4f; border: 1px solid rgba(82,183,136,0.25);">
                💬 Testimoni
            </span>
            <h2 class="text-4xl font-black text-gray-900">Kata Mereka yang Sudah<br>
                <span style="background:linear-gradient(135deg,#2d6a4f,#52b788);-webkit-background-clip:text;-webkit-text-fill-color:transparent;">Menggunakan CatatKeu</span>
            </h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
            @php
            $testimonials = [
                ['name' => 'Budi Santoso', 'role' => 'Pemilik Warung', 'text' => 'Sejak pakai CatatKeu, pencatatan kasir jadi super mudah. Invoice otomatis langsung bisa dikirim ke pelanggan!', 'rating' => 5, 'avatar' => 'B'],
                ['name' => 'Rina Wulandari', 'role' => 'Toko Online', 'text' => 'Dashboard analitiknya sangat membantu saya memantau tren penjualan. Sangat rekomendasikan!', 'rating' => 5, 'avatar' => 'R'],
                ['name' => 'Agus Suprianto', 'role' => 'Restoran Kecil', 'text' => 'Fitur kasirnya cepat banget. Antrian pembayaran jadi lebih lancar, pelanggan tidak perlu lama menunggu.', 'rating' => 5, 'avatar' => 'A'],
            ];
            @endphp
            @foreach($testimonials as $t)
            <div class="testi-card p-7" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <div class="flex gap-1 mb-4">
                    @for($s = 0; $s < $t['rating']; $s++)<i class="fas fa-star text-yellow-400 text-sm"></i>@endfor
                </div>
                <p class="text-gray-600 text-sm leading-relaxed mb-5">"{{ $t['text'] }}"</p>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-white"
                         style="background: linear-gradient(135deg, #2d6a4f, #52b788);">
                        {{ $t['avatar'] }}
                    </div>
                    <div>
                        <div class="font-bold text-sm" style="color: #1b4332;">{{ $t['name'] }}</div>
                        <div class="text-xs text-gray-400">{{ $t['role'] }}</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ═══════════ CTA ═══════════ -->
<section class="cta-section py-24 relative" data-aos="fade-up">
    <div class="max-w-3xl mx-auto px-4 text-center relative z-10">
        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full mb-6 font-semibold text-sm"
             style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); color: #d8f3dc;">
            🎉 Gratis Selamanya untuk Fitur Dasar
        </div>
        <h2 class="text-4xl lg:text-5xl font-black text-white mb-4">
            Siap Mulai Mengelola<br>Keuangan Lebih Cerdas?
        </h2>
        <p class="text-green-200 text-lg mb-10">Bergabung dengan ribuan pebisnis yang sudah mempercayai CatatKeu.</p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="{{ route('register') }}"
               class="inline-flex items-center gap-3 px-10 py-4 bg-white rounded-2xl font-bold text-lg transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl"
               style="color: #1b4332; box-shadow: 0 8px 32px rgba(0,0,0,0.2);">
                <i class="fas fa-rocket" style="color: #52b788;"></i>
                <span>Daftar Sekarang — Gratis!</span>
            </a>
            <a href="{{ route('login') }}"
               class="inline-flex items-center gap-3 px-10 py-4 rounded-2xl font-bold text-lg transition-all duration-300 hover:-translate-y-2"
               style="background: rgba(255,255,255,0.12); border: 2px solid rgba(255,255,255,0.3); color: #fff;">
                <i class="fas fa-sign-in-alt"></i>
                <span>Sudah Punya Akun</span>
            </a>
        </div>
        <p class="mt-6 text-xs" style="color: rgba(255,255,255,0.5);">Tidak perlu kartu kredit · Daftar dalam 30 detik · Gratis</p>
    </div>
</section>

<!-- ═══════════ FOOTER ═══════════ -->
<footer style="background: #0d1f16; color: #74c69d;" class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row justify-between items-center gap-6">
            <a href="#home" class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center"
                     style="background: linear-gradient(135deg, #2d6a4f, #52b788);">
                    <i class="fas fa-cash-register text-white text-sm"></i>
                </div>
                <span class="text-xl font-extrabold text-white">CatatKeu</span>
            </a>
            <p class="text-sm" style="color: #52b788;">© {{ date('Y') }} CatatKeu. Semua hak dilindungi.</p>
            <div class="flex gap-6 text-sm">
                <a href="#home" class="hover:text-white transition">Beranda</a>
                <a href="#features" class="hover:text-white transition">Fitur</a>
                <a href="{{ route('login') }}" class="hover:text-white transition">Masuk</a>
                <a href="{{ route('register') }}" class="hover:text-white transition font-semibold" style="color: #74c69d;">Daftar</a>
            </div>
        </div>
    </div>
</footer>

<!-- AOS Library -->
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
    // Init AOS
    AOS.init({ once: true, offset: 80, duration: 700 });

    // Navbar scroll effect
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', function() {
        if (window.scrollY > 40) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
</script>
</body>
</html>
