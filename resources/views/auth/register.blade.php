<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - CatatKeu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background: #0d1f16; min-height: 100vh; overflow-x: hidden; }
        .blob { position: absolute; border-radius: 50%; filter: blur(80px); opacity: 0.22; animation: floatBlob 8s ease-in-out infinite alternate; }
        .blob-1 { width: 450px; height: 450px; background: #2d6a4f; top: -120px; right: -100px; animation-delay: 0s; }
        .blob-2 { width: 280px; height: 280px; background: #52b788; bottom: -60px; left: -60px; animation-delay: 2.5s; }
        @keyframes floatBlob { from { transform: translate(0,0) scale(1); } to { transform: translate(15px,-15px) scale(1.06); } }
        .glass-card { background: rgba(255,255,255,0.04); border: 1px solid rgba(82,183,136,0.2); backdrop-filter: blur(24px); -webkit-backdrop-filter: blur(24px); }
        @keyframes fadeUp { from { opacity:0; transform:translateY(20px); } to { opacity:1; transform:translateY(0); } }
        .fade-up { animation: fadeUp 0.5s cubic-bezier(0.4,0,0.2,1) both; }
        .green-input { background: rgba(255,255,255,0.06); border: 1.5px solid rgba(64,145,108,0.3); color: #d8f3dc; transition: border-color .2s, box-shadow .2s; }
        .green-input::placeholder { color: #74c69d80; }
        .green-input:focus { outline: none; border-color: #52b788; box-shadow: 0 0 0 3px rgba(82,183,136,0.18); }
        .green-label { color: #a8d5b8; font-size: 0.8rem; font-weight: 600; letter-spacing: 0.03em; }
        .green-btn { background: linear-gradient(135deg, #2d6a4f, #52b788); color:#fff; font-weight:700; transition: all .25s ease; box-shadow: 0 4px 20px rgba(64,145,108,0.35); }
        .green-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 28px rgba(64,145,108,0.5); }
        .google-btn { background: rgba(255,255,255,0.07); border: 1.5px solid rgba(82,183,136,0.2); color: #d8f3dc; transition: all .2s ease; }
        .google-btn:hover { background: rgba(255,255,255,0.12); border-color: rgba(82,183,136,0.45); transform: translateY(-1px); }
        .divider { display:flex; align-items:center; gap:12px; color:#52b78880; font-size:0.78rem; }
        .divider::before,.divider::after { content:''; flex:1; height:1px; background:rgba(82,183,136,0.2); }
        .feature-row { background: rgba(255,255,255,0.06); border: 1px solid rgba(82,183,136,0.15); }
        .pw-strength { height: 4px; border-radius: 4px; transition: width .3s, background .3s; }
        .green-link { color: #52b788; transition: color .2s; }
        .green-link:hover { color: #74c69d; text-decoration: underline; }
    </style>
</head>
<body class="flex min-h-screen relative overflow-x-hidden">

    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>

    <!-- Left panel (desktop) -->
    <div class="hidden lg:flex lg:w-5/12 xl:w-2/5 flex-col items-center justify-center p-12 relative z-10">
        <div class="max-w-xs text-center">
            <div class="w-20 h-20 rounded-3xl flex items-center justify-center mx-auto mb-8 shadow-2xl"
                 style="background: linear-gradient(135deg, #2d6a4f, #52b788);">
                <i class="fas fa-user-plus text-4xl text-white"></i>
            </div>
            <h1 class="text-3xl font-extrabold text-white mb-3">Bergabung Sekarang!</h1>
            <p class="text-green-300 text-sm leading-relaxed mb-10">
                Daftar gratis dan mulai kelola keuangan bisnis Anda hari ini.
            </p>
            <div class="space-y-3">
                <div class="feature-row rounded-2xl p-4 flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0" style="background: rgba(82,183,136,0.2);">
                        <i class="fas fa-check text-green-400 text-sm"></i>
                    </div>
                    <span class="text-sm text-white text-left">Dashboard analitik real-time</span>
                </div>
                <div class="feature-row rounded-2xl p-4 flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0" style="background: rgba(82,183,136,0.2);">
                        <i class="fas fa-check text-green-400 text-sm"></i>
                    </div>
                    <span class="text-sm text-white text-left">Invoice PDF otomatis setiap transaksi</span>
                </div>
                <div class="feature-row rounded-2xl p-4 flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0" style="background: rgba(82,183,136,0.2);">
                        <i class="fas fa-check text-green-400 text-sm"></i>
                    </div>
                    <span class="text-sm text-white text-left">Data privat & aman per akun</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Right panel (form) -->
    <div class="flex-1 flex items-center justify-center p-6 sm:p-8 relative z-10 overflow-y-auto">
        <div class="w-full max-w-md fade-up py-4">
            <div class="glass-card rounded-3xl p-7 sm:p-9">

                <!-- Logo mobile -->
                <div class="flex lg:hidden items-center gap-3 mb-7">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center"
                         style="background: linear-gradient(135deg, #2d6a4f, #52b788);">
                        <i class="fas fa-cash-register text-white text-sm"></i>
                    </div>
                    <span class="text-xl font-bold text-white">CatatKeu</span>
                </div>

                <h2 class="text-2xl font-extrabold text-white mb-1">Buat Akun Baru</h2>
                <p class="text-sm mb-6" style="color: #74c69d;">Daftar gratis, mulai sekarang!</p>

                @if($errors->any())
                <div class="mb-5 p-3 rounded-xl text-xs" style="background: rgba(127,29,29,0.3); border: 1px solid #ef4444; color: #fca5a5;">
                    @foreach($errors->all() as $error)<p>• {{ $error }}</p>@endforeach
                </div>
                @endif

                <!-- Google -->
                <a href="{{ route('auth.google') }}"
                   class="google-btn w-full flex items-center justify-center gap-3 py-3 px-4 rounded-xl font-semibold text-sm mb-2">
                    <svg width="18" height="18" viewBox="0 0 48 48">
                        <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                        <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                        <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
                        <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                    </svg>
                    Daftar dengan Google
                </a>
                <p class="text-center text-xs mb-5" style="color: #52b788;">
                    <i class="fas fa-bolt mr-1"></i>Langsung terverifikasi, tanpa cek email
                </p>

                <div class="divider mb-5">atau daftar dengan email</div>

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf

                    <!-- Nama -->
                    <div>
                        <label class="green-label block mb-1.5">NAMA LENGKAP <span class="text-red-400">*</span></label>
                        <div class="relative">
                            <i class="fas fa-user absolute left-4 top-1/2 -translate-y-1/2 text-xs" style="color: #52b788;"></i>
                            <input type="text" name="name" value="{{ old('name') }}" required autofocus
                                   class="green-input w-full pl-10 pr-4 py-3 rounded-xl text-sm"
                                   placeholder="Nama Anda">
                        </div>
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="green-label block mb-1.5">EMAIL <span class="text-red-400">*</span></label>
                        <div class="relative">
                            <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-xs" style="color: #52b788;"></i>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                   class="green-input w-full pl-10 pr-4 py-3 rounded-xl text-sm"
                                   placeholder="nama@email.com">
                        </div>
                    </div>

                    <!-- Password -->
                    <div>
                        <label class="green-label block mb-1.5">PASSWORD <span class="text-red-400">*</span></label>
                        <div class="relative">
                            <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-xs" style="color: #52b788;"></i>
                            <input type="password" id="pw1" name="password" required oninput="checkStrength(this.value)"
                                   class="green-input w-full pl-10 pr-11 py-3 rounded-xl text-sm"
                                   placeholder="Minimal 8 karakter">
                            <button type="button" onclick="togglePw('pw1','eye1')"
                                    class="absolute right-4 top-1/2 -translate-y-1/2 transition" style="color: #52b788;">
                                <i id="eye1" class="fas fa-eye text-sm"></i>
                            </button>
                        </div>
                        <!-- Password strength -->
                        <div class="mt-2">
                            <div class="flex gap-1">
                                <div class="flex-1 h-1 rounded-full bg-white/10 overflow-hidden">
                                    <div id="str-bar" class="h-full pw-strength" style="width:0%; background:#40916c;"></div>
                                </div>
                            </div>
                            <p id="str-text" class="text-xs mt-1" style="color: #74c69d;"></p>
                        </div>
                    </div>

                    <!-- Konfirmasi Password -->
                    <div>
                        <label class="green-label block mb-1.5">KONFIRMASI PASSWORD <span class="text-red-400">*</span></label>
                        <div class="relative">
                            <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-xs" style="color: #52b788;"></i>
                            <input type="password" id="pw2" name="password_confirmation" required
                                   class="green-input w-full pl-10 pr-11 py-3 rounded-xl text-sm"
                                   placeholder="Ulangi password">
                            <button type="button" onclick="togglePw('pw2','eye2')"
                                    class="absolute right-4 top-1/2 -translate-y-1/2 transition" style="color: #52b788;">
                                <i id="eye2" class="fas fa-eye text-sm"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Notice -->
                    <div class="rounded-xl p-3 flex items-start gap-2 text-xs"
                         style="background: rgba(64,145,108,0.12); border: 1px solid rgba(82,183,136,0.25); color: #74c69d;">
                        <i class="fas fa-envelope-open-text mt-0.5 flex-shrink-0"></i>
                        <span>Setelah daftar, Anda akan menerima email verifikasi. Cek inbox untuk mengaktifkan akun.</span>
                    </div>

                    <button type="submit" class="green-btn w-full py-3 rounded-xl text-sm mt-1">
                        <i class="fas fa-user-plus mr-2"></i>Daftar Sekarang
                    </button>
                </form>

                <p class="text-center text-sm mt-5" style="color: #74c69d;">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="green-link font-semibold ml-1">Masuk di sini</a>
                </p>
                <p class="text-center text-xs mt-2">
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
function checkStrength(val) {
    const bar = document.getElementById('str-bar');
    const txt = document.getElementById('str-text');
    let score = 0;
    if (val.length >= 8) score++;
    if (/[A-Z]/.test(val)) score++;
    if (/[0-9]/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;
    const levels = [
        { w: '0%',   c: '#ef4444', t: '' },
        { w: '25%',  c: '#ef4444', t: 'Lemah' },
        { w: '50%',  c: '#f59e0b', t: 'Cukup' },
        { w: '75%',  c: '#3b82f6', t: 'Kuat' },
        { w: '100%', c: '#10b981', t: 'Sangat Kuat' },
    ];
    const l = levels[Math.min(score, 4)];
    bar.style.width = l.w;
    bar.style.background = l.c;
    txt.textContent = l.t ? `Keamanan: ${l.t}` : '';
    txt.style.color = l.c;
}
</script>
</body>
</html>
