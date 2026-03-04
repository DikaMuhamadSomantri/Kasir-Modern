<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - CatatKeu</title>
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
            <h1 class="text-3xl font-extrabold mb-4">Bergabung dengan CatatKeu</h1>
            <p class="text-purple-100 text-lg leading-relaxed">Daftar gratis dan mulai kelola keuangan bisnis Anda hari ini.</p>
            <div class="mt-10 space-y-4">
                <div class="flex items-center space-x-4 bg-white/10 rounded-2xl p-4">
                    <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0"><i class="fas fa-check text-green-300"></i></div>
                    <span class="text-sm">Dashboard analitik real-time</span>
                </div>
                <div class="flex items-center space-x-4 bg-white/10 rounded-2xl p-4">
                    <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0"><i class="fas fa-check text-green-300"></i></div>
                    <span class="text-sm">Invoice PDF otomatis setiap transaksi</span>
                </div>
                <div class="flex items-center space-x-4 bg-white/10 rounded-2xl p-4">
                    <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0"><i class="fas fa-check text-green-300"></i></div>
                    <span class="text-sm">Data privat per akun pengguna</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Panel -->
    <div class="flex-1 flex items-center justify-center p-8 bg-gray-50">
        <div class="w-full max-w-md">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-extrabold gradient-text">Buat Akun Baru</h2>
                <p class="text-gray-500 mt-2">Daftar dan mulai gratis sekarang</p>
            </div>

            @if($errors->any())
            <div class="mb-4 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                @foreach($errors->all() as $error)<p>• {{ $error }}</p>@endforeach
            </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                    <div class="relative">
                        <i class="fas fa-user absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="text" name="name" value="{{ old('name') }}" required autofocus
                               class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-purple-300 @error('name') border-red-400 @enderror"
                               placeholder="Nama Anda">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                    <div class="relative">
                        <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="email" name="email" value="{{ old('email') }}" required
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
                               placeholder="Minimal 8 karakter">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Konfirmasi Password</label>
                    <div class="relative">
                        <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="password" name="password_confirmation" required
                               class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-purple-300"
                               placeholder="Ulangi password">
                    </div>
                </div>
                <button type="submit" class="w-full py-3 rounded-xl text-white font-bold text-base gradient-bg hover:shadow-lg hover:shadow-purple-300 hover:-translate-y-0.5 transition-all duration-200">
                    <i class="fas fa-user-plus mr-2"></i>Daftar Sekarang
                </button>
            </form>

            <p class="text-center text-sm text-gray-500 mt-6">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-semibold gradient-text hover:underline">Masuk di sini</a>
            </p>
            <p class="text-center text-sm text-gray-400 mt-4">
                <a href="{{ route('landing') }}" class="hover:text-purple-500 transition">← Kembali ke Landing Page</a>
            </p>
        </div>
    </div>

</body>
</html>
