<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CatatKeu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .gradient-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .gradient-text { background: linear-gradient(135deg, #667eea, #764ba2); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    </style>
</head>
<body class="min-h-screen flex font-sans">

    <!-- Left Panel -->
    <div class="hidden lg:flex lg:w-1/2 gradient-bg flex-col items-center justify-center p-12 text-white">
        <div class="max-w-sm text-center">
            <div class="w-20 h-20 rounded-3xl bg-white/20 flex items-center justify-center mx-auto mb-8">
                <i class="fas fa-wallet text-4xl"></i>
            </div>
            <h1 class="text-3xl font-extrabold mb-4">CatatKeu</h1>
            <p class="text-purple-100 text-lg leading-relaxed">Kelola keuangan bisnis Anda dengan mudah dan efisien.</p>
            <div class="mt-10 grid grid-cols-2 gap-4">
                <div class="bg-white/10 rounded-2xl p-4">
                    <i class="fas fa-chart-bar text-2xl mb-2 block"></i>
                    <div class="text-sm font-medium">Dashboard Analitik</div>
                </div>
                <div class="bg-white/10 rounded-2xl p-4">
                    <i class="fas fa-file-invoice text-2xl mb-2 block"></i>
                    <div class="text-sm font-medium">Invoice Otomatis</div>
                </div>
                <div class="bg-white/10 rounded-2xl p-4">
                    <i class="fas fa-cash-register text-2xl mb-2 block"></i>
                    <div class="text-sm font-medium">Sistem Kasir</div>
                </div>
                <div class="bg-white/10 rounded-2xl p-4">
                    <i class="fas fa-box text-2xl mb-2 block"></i>
                    <div class="text-sm font-medium">Manajemen Item</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Panel -->
    <div class="flex-1 flex items-center justify-center p-8 bg-gray-50">
        <div class="w-full max-w-md">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-extrabold gradient-text">Selamat Datang!</h2>
                <p class="text-gray-500 mt-2">Masuk ke akun CatatKeu Anda</p>
            </div>

            @if(session('status'))
            <div class="mb-4 p-4 rounded-xl bg-green-50 border border-green-200 text-green-700 text-sm">
                {{ session('status') }}
            </div>
            @endif

            @if($errors->any())
            <div class="mb-4 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                @foreach($errors->all() as $error)<p>• {{ $error }}</p>@endforeach
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                    <div class="relative">
                        <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus
                               class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-purple-300 @error('email') border-red-400 @enderror"
                               placeholder="email@contoh.com">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                    <div class="relative">
                        <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="password" name="password" required
                               class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-purple-300"
                               placeholder="Password Anda">
                    </div>
                </div>
                <div class="flex items-center justify-between">
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-gray-300 text-purple-600">
                        <span class="text-sm text-gray-500">Ingat saya</span>
                    </label>
                </div>
                <button type="submit" class="w-full py-3 rounded-xl text-white font-bold text-base gradient-bg hover:shadow-lg hover:shadow-purple-300 hover:-translate-y-0.5 transition-all duration-200">
                    <i class="fas fa-sign-in-alt mr-2"></i>Masuk
                </button>
            </form>

            <p class="text-center text-sm text-gray-500 mt-6">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-semibold gradient-text hover:underline">Daftar Sekarang</a>
            </p>
            <p class="text-center text-sm text-gray-400 mt-4">
                <a href="{{ route('landing') }}" class="hover:text-purple-500 transition">← Kembali ke Landing Page</a>
            </p>
        </div>
    </div>

</body>
</html>

