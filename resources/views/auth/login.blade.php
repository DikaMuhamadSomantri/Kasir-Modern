<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CatatKeu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }

        body { background: #0d1f16; min-height: 100vh; overflow-x: hidden; }

        /* Animated background blobs */
        .blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.25;
            animation: floatBlob 8s ease-in-out infinite alternate;
        }
        .blob-1 { width: 420px; height: 420px; background: #2d6a4f; top: -100px; left: -100px; animation-delay: 0s; }
        .blob-2 { width: 300px; height: 300px; background: #52b788; bottom: -80px; right: -80px; animation-delay: 3s; }
        .blob-3 { width: 200px; height: 200px; background: #40916c; top: 40%; left: 40%; animation-delay: 1.5s; }

        @keyframes floatBlob {
            from { transform: translate(0, 0) scale(1); }
            to   { transform: translate(20px, -20px) scale(1.08); }
        }

        /* Glass card */
        .glass-card {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(82,183,136,0.2);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
        }

        /* Animations */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .fade-up { animation: fadeUp 0.5s cubic-bezier(0.4,0,0.2,1) both; }

        /* Input */
        .green-input {
            background: rgba(255,255,255,0.06);
            border: 1.5px solid rgba(64,145,108,0.3);
            color: #d8f3dc;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .green-input::placeholder { color: #74c69d80; }
        .green-input:focus {
            outline: none;
            border-color: #52b788;
            box-shadow: 0 0 0 3px rgba(82,183,136,0.18);
        }

        /* Label */
        .green-label { color: #a8d5b8; font-size: 0.8rem; font-weight: 600; letter-spacing: 0.03em; }

        /* Button */
        .green-btn {
            background: linear-gradient(135deg, #2d6a4f, #52b788);
            color: #fff;
            font-weight: 700;
            transition: all 0.25s ease;
            box-shadow: 0 4px 20px rgba(64,145,108,0.35);
        }
        .green-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(64,145,108,0.5);
        }
        .green-btn:active { transform: translateY(0); }

        /* Google btn */
        .google-btn {
            background: rgba(255,255,255,0.07);
            border: 1.5px solid rgba(82,183,136,0.2);
            color: #d8f3dc;
            transition: all 0.2s ease;
        }
        .google-btn:hover {
            background: rgba(255,255,255,0.12);
            border-color: rgba(82,183,136,0.45);
            transform: translateY(-1px);
        }

        /* Divider */
        .divider { display: flex; align-items: center; gap: 12px; color: #52b78880; font-size: 0.78rem; }
        .divider::before, .divider::after { content: ''; flex: 1; height: 1px; background: rgba(82,183,136,0.2); }

        /* Feature cards on left */
        .feature-card {
            background: rgba(255,255,255,0.07);
            border: 1px solid rgba(82,183,136,0.15);
            backdrop-filter: blur(8px);
            transition: transform 0.2s, background 0.2s;
        }
        .feature-card:hover { background: rgba(255,255,255,0.12); transform: translateY(-3px); }

        /* Links */
        .green-link { color: #52b788; transition: color 0.2s; }
        .green-link:hover { color: #74c69d; text-decoration: underline; }
    </style>
</head>
<body class="flex min-h-screen relative overflow-hidden">

    <!-- Background blobs -->
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
    <div class="blob blob-3"></div>

    <!-- Left panel (desktop only) -->
    <div class="hidden lg:flex lg:w-5/12 xl:w-1/2 flex-col items-center justify-center p-12 relative z-10">
        <div class="max-w-sm text-center">
            <div class="w-20 h-20 rounded-3xl flex items-center justify-center mx-auto mb-8 shadow-2xl"
                 style="background: linear-gradient(135deg, #2d6a4f, #52b788);">
                <i class="fas fa-cash-register text-4xl text-white"></i>
            </div>
            <h1 class="text-4xl font-extrabold text-white mb-3 tracking-tight">CatatKeu</h1>
            <p class="text-green-300 text-base leading-relaxed mb-10">
                Kelola keuangan bisnis Anda dengan cerdas, mudah, dan efisien.
            </p>
            <div class="grid grid-cols-2 gap-4 text-left">
                <div class="feature-card rounded-2xl p-4">
                    <i class="fas fa-chart-bar text-xl text-green-400 mb-2 block"></i>
                    <div class="text-sm font-semibold text-white">Dashboard Analitik</div>
                    <div class="text-xs text-green-400 mt-1">Pantau performa bisnis</div>
                </div>
                <div class="feature-card rounded-2xl p-4">
                    <i class="fas fa-file-invoice text-xl text-green-400 mb-2 block"></i>
                    <div class="text-sm font-semibold text-white">Invoice Otomatis</div>
                    <div class="text-xs text-green-400 mt-1">Generate & download PDF</div>
                </div>
                <div class="feature-card rounded-2xl p-4">
                    <i class="fas fa-cash-register text-xl text-green-400 mb-2 block"></i>
                    <div class="text-sm font-semibold text-white">Sistem Kasir</div>
                    <div class="text-xs text-green-400 mt-1">Transaksi lebih cepat</div>
                </div>
                <div class="feature-card rounded-2xl p-4">
                    <i class="fas fa-shield-alt text-xl text-green-400 mb-2 block"></i>
                    <div class="text-sm font-semibold text-white">Aman & Privat</div>
                    <div class="text-xs text-green-400 mt-1">Data hanya milik Anda</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right panel (form) -->
    <div class="flex-1 flex items-center justify-center p-6 sm:p-10 relative z-10">
        <div class="w-full max-w-md fade-up">
            <div class="glass-card rounded-3xl p-8 sm:p-10">

                <!-- Logo mobile -->
                <div class="flex lg:hidden items-center gap-3 mb-8">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center"
                         style="background: linear-gradient(135deg, #2d6a4f, #52b788);">
                        <i class="fas fa-cash-register text-white text-sm"></i>
                    </div>
                    <span class="text-xl font-bold text-white">CatatKeu</span>
                </div>

                <h2 class="text-2xl font-extrabold text-white mb-1">Selamat Datang!</h2>
                <p class="text-sm mb-7" style="color: #74c69d;">Masuk ke akun CatatKeu Anda</p>

                @if(session('status'))
                <div class="mb-5 p-3 rounded-xl flex items-start gap-2 text-sm"
                     style="background: rgba(45,106,79,0.3); border: 1px solid #2d6a4f; color: #74c69d;">
                    <i class="fas fa-check-circle mt-0.5"></i>
                    <span>{{ session('status') }}</span>
                </div>
                @endif

                @if($errors->any())
                <div class="mb-5 p-3 rounded-xl text-sm"
                     style="background: rgba(127,29,29,0.3); border: 1px solid #ef4444; color: #fca5a5;">
                    @foreach($errors->all() as $error)<p>• {{ $error }}</p>@endforeach
                </div>
                @endif

                <!-- Google -->
                <a href="{{ route('auth.google') }}"
                   class="google-btn w-full flex items-center justify-center gap-3 py-3 px-4 rounded-xl font-semibold text-sm mb-5">
                    <svg width="18" height="18" viewBox="0 0 48 48">
                        <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                        <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                        <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
                        <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                    </svg>
                    Masuk dengan Google
                </a>

                <div class="divider mb-5">atau masuk dengan email</div>

                <!-- Form -->
                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="green-label block mb-1.5">EMAIL</label>
                        <div class="relative">
                            <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-xs" style="color: #52b788;"></i>
                            <input type="email" name="email" value="{{ old('email') }}" required autofocus
                                   class="green-input w-full pl-10 pr-4 py-3 rounded-xl text-sm"
                                   placeholder="nama@email.com">
                        </div>
                    </div>
                    <div>
                        <label class="green-label block mb-1.5">PASSWORD</label>
                        <div class="relative">
                            <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-xs" style="color: #52b788;"></i>
                            <input type="password" id="pwInput" name="password" required
                                   class="green-input w-full pl-10 pr-11 py-3 rounded-xl text-sm"
                                   placeholder="••••••••">
                            <button type="button" onclick="togglePw('pwInput','eyeIcon')"
                                    class="absolute right-4 top-1/2 -translate-y-1/2 transition" style="color: #52b788;">
                                <i id="eyeIcon" class="fas fa-eye text-sm"></i>
                            </button>
                        </div>
                    </div>
                    <div class="flex items-center justify-between pt-1">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="remember"
                                   class="rounded border-green-700" style="accent-color: #52b788;">
                            <span class="text-xs" style="color: #a8d5b8;">Ingat saya</span>
                        </label>
                        @if(Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="green-link text-xs font-semibold">Lupa password?</a>
                        @endif
                    </div>
                    <button type="submit" class="green-btn w-full py-3 rounded-xl text-sm mt-2">
                        <i class="fas fa-sign-in-alt mr-2"></i>Masuk Sekarang
                    </button>
                </form>

                <p class="text-center text-sm mt-6" style="color: #74c69d;">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="green-link font-semibold ml-1">Daftar Sekarang</a>
                </p>
                <p class="text-center text-xs mt-3" style="color: #52b788;">
                    <a href="{{ route('landing') }}" class="green-link">← Kembali ke Beranda</a>
                </p>
            </div>
        </div>
    </div>

    <script>
    function togglePw(inputId, iconId) {
        const inp = document.getElementById(inputId);
        const ico = document.getElementById(iconId);
        inp.type = inp.type === 'password' ? 'text' : 'password';
        ico.className = inp.type === 'password' ? 'fas fa-eye text-sm' : 'fas fa-eye-slash text-sm';
    }
    </script>
</body>
</html>
