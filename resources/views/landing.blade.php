<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CatatKeu - Aplikasi Catatan Keuangan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .gradient-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .gradient-text { background: linear-gradient(135deg, #667eea, #764ba2); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .hero-pattern { background: linear-gradient(135deg, #667eea08 0%, #764ba215 100%); }
        .feature-card { transition: all 0.3s ease; }
        .feature-card:hover { transform: translateY(-5px); box-shadow: 0 20px 40px rgba(102,126,234,0.2); }
        .nav-link { transition: color 0.2s ease; }
        html { scroll-behavior: smooth; }
    </style>
</head>
<body class="font-sans bg-white text-gray-800">

<!-- Navbar -->
<nav class="fixed top-0 w-full z-50 bg-white/95 backdrop-blur-sm shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <div class="flex items-center space-x-2">
                <div class="w-8 h-8 rounded-lg gradient-bg flex items-center justify-center">
                    <i class="fas fa-wallet text-white text-sm"></i>
                </div>
                <span class="text-lg font-extrabold gradient-text">CatatKeu</span>
            </div>
            <div class="hidden md:flex items-center space-x-8">
                <a href="#home" class="nav-link text-gray-600 hover:text-purple-600 font-medium">Home</a>
                <a href="#features" class="nav-link text-gray-600 hover:text-purple-600 font-medium">Fitur</a>
                <a href="{{ route('login') }}" class="nav-link text-gray-600 hover:text-purple-600 font-medium">Login</a>
                <a href="{{ route('register') }}" class="px-5 py-2 rounded-full text-white font-semibold gradient-bg hover:shadow-lg hover:shadow-purple-300 transition">Daftar</a>
            </div>
            <!-- Mobile Menu -->
            <div class="md:hidden flex items-center space-x-3">
                <a href="{{ route('login') }}" class="text-purple-600 font-medium text-sm">Login</a>
                <a href="{{ route('register') }}" class="px-4 py-1.5 rounded-full text-white font-semibold gradient-bg text-sm">Daftar</a>
            </div>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section id="home" class="pt-24 pb-20 hero-pattern min-h-screen flex items-center">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div class="space-y-8">
                <div class="inline-flex items-center space-x-2 px-4 py-2 bg-purple-50 rounded-full border border-purple-100">
                    <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                    <span class="text-sm font-medium text-purple-700">✨ Aplikasi Catatan Keuangan #1</span>
                </div>
                <h1 class="text-5xl lg:text-6xl font-extrabold leading-tight text-gray-900">
                    Kelola <span class="gradient-text">Keuangan</span><br>Bisnis Anda
                </h1>
                <p class="text-xl text-gray-500 leading-relaxed max-w-lg">
                    CatatKeu adalah solusi lengkap untuk manajemen keuangan bisnis Anda. Catat transaksi, kelola item, buat invoice, dan pantau laporan secara real-time.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('register') }}" class="inline-flex items-center space-x-2 px-8 py-4 gradient-bg text-white rounded-2xl font-bold text-lg hover:shadow-xl hover:shadow-purple-300 hover:-translate-y-1 transition-all duration-300">
                        <i class="fas fa-rocket"></i>
                        <span>Mulai Sekarang</span>
                    </a>
                    <a href="{{ route('login') }}" class="inline-flex items-center space-x-2 px-8 py-4 bg-white text-purple-600 border-2 border-purple-200 rounded-2xl font-bold text-lg hover:border-purple-400 hover:-translate-y-1 transition-all duration-300">
                        <i class="fas fa-sign-in-alt"></i>
                        <span>Masuk</span>
                    </a>
                </div>
                <!-- Stats -->
                <div class="flex space-x-8 pt-4">
                    <div>
                        <div class="text-3xl font-extrabold text-gray-900">10K+</div>
                        <div class="text-sm text-gray-400">Pengguna Aktif</div>
                    </div>
                    <div class="border-l border-gray-200 pl-8">
                        <div class="text-3xl font-extrabold text-gray-900">500K+</div>
                        <div class="text-sm text-gray-400">Transaksi Tercatat</div>
                    </div>
                    <div class="border-l border-gray-200 pl-8">
                        <div class="text-3xl font-extrabold text-gray-900">99.9%</div>
                        <div class="text-sm text-gray-400">Uptime</div>
                    </div>
                </div>
            </div>

            <!-- Hero Illustration -->
            <div class="hidden lg:flex justify-center">
                <div class="relative">
                    <div class="w-96 h-96 rounded-3xl gradient-bg opacity-10 absolute -top-4 -right-4"></div>
                    <div class="relative bg-white rounded-3xl shadow-2xl p-8 space-y-4 w-80">
                        <div class="flex items-center justify-between">
                            <span class="text-gray-500 font-medium">Total Pendapatan</span>
                            <span class="text-xs px-2 py-1 bg-green-100 text-green-700 rounded-full font-semibold">+24%</span>
                        </div>
                        <div class="text-4xl font-extrabold gradient-text">Rp 12.5M</div>
                        <div class="h-20 bg-gradient-to-b from-purple-50 to-transparent rounded-xl flex items-end px-2 pb-1 space-x-1">
                            @foreach([30,50,40,80,60,90,70] as $h)
                                <div class="flex-1 rounded-t-md gradient-bg opacity-70" style="height:{{ $h }}%"></div>
                            @endforeach
                        </div>
                        <div class="grid grid-cols-2 gap-3 pt-2">
                            <div class="bg-purple-50 rounded-xl p-3">
                                <div class="text-xs text-gray-400">Item</div>
                                <div class="text-lg font-bold text-purple-600">48</div>
                            </div>
                            <div class="bg-green-50 rounded-xl p-3">
                                <div class="text-xs text-gray-400">Invoice</div>
                                <div class="text-lg font-bold text-green-600">127</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-extrabold text-gray-900">Fitur <span class="gradient-text">Lengkap</span></h2>
            <p class="mt-4 text-xl text-gray-500 max-w-2xl mx-auto">Semua yang Anda butuhkan untuk mengelola keuangan bisnis ada di sini</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @php
            $features = [
                ['icon' => 'fas fa-tachometer-alt', 'color' => 'purple', 'title' => 'Dashboard Analitik', 'desc' => 'Pantau performa bisnis dengan grafik interaktif dan statistik real-time yang mudah dipahami.'],
                ['icon' => 'fas fa-box', 'color' => 'blue', 'title' => 'Manajemen Item', 'desc' => 'Kelola inventaris produk/jasa Anda dengan fitur CRUD lengkap, pencarian, dan pagination.'],
                ['icon' => 'fas fa-cash-register', 'color' => 'green', 'title' => 'Sistem Kasir', 'desc' => 'Proses transaksi cepat dengan antarmuka kasir yang intuitif. Tambah item ke keranjang dan bayar.'],
                ['icon' => 'fas fa-file-invoice', 'color' => 'orange', 'title' => 'Invoice Otomatis', 'desc' => 'Invoice dibuat otomatis setiap transaksi. Download PDF atau cetak langsung dari browser.'],
                ['icon' => 'fas fa-history', 'color' => 'pink', 'title' => 'Catatan Transaksi', 'desc' => 'Riwayat lengkap semua transaksi kasir dengan filter tanggal dan detail pembelian.'],
                ['icon' => 'fas fa-users', 'color' => 'indigo', 'title' => 'Multi User', 'desc' => 'Setiap pengguna memiliki data terpisah. Daftar akun dan mulai kelola bisnis Anda sendiri.'],
            ];
            @endphp
            @foreach($features as $f)
            <div class="feature-card bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
                <div class="w-13 h-13 w-14 h-14 rounded-2xl gradient-bg flex items-center justify-center mb-6">
                    <i class="{{ $f['icon'] }} text-white text-xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">{{ $f['title'] }}</h3>
                <p class="text-gray-500 leading-relaxed">{{ $f['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-24 gradient-bg">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h2 class="text-4xl font-extrabold text-white mb-6">Siap Mulai Mengelola Keuangan?</h2>
        <p class="text-xl text-purple-100 mb-10">Daftar sekarang gratis dan mulai catat keuangan bisnis Anda.</p>
        <a href="{{ route('register') }}" class="inline-flex items-center space-x-2 px-10 py-4 bg-white text-purple-700 rounded-2xl font-bold text-lg hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">
            <i class="fas fa-rocket"></i><span>Mulai Sekarang - Gratis!</span>
        </a>
    </div>
</section>

<!-- Footer -->
<footer class="bg-gray-900 text-gray-400 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row justify-between items-center">
            <div class="flex items-center space-x-2 mb-4 md:mb-0">
                <div class="w-8 h-8 rounded-lg gradient-bg flex items-center justify-center">
                    <i class="fas fa-wallet text-white text-sm"></i>
                </div>
                <span class="text-lg font-extrabold text-white">CatatKeu</span>
            </div>
            <p class="text-sm">&copy; {{ date('Y') }} CatatKeu. Semua hak dilindungi.</p>
            <div class="flex space-x-6 mt-4 md:mt-0">
                <a href="#home" class="hover:text-white transition">Home</a>
                <a href="#features" class="hover:text-white transition">Fitur</a>
                <a href="{{ route('login') }}" class="hover:text-white transition">Login</a>
            </div>
        </div>
    </div>
</footer>

</body>
</html>
