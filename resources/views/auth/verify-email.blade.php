<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Email - CatatKeu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .gradient-bg  { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .gradient-text { background: linear-gradient(135deg, #667eea, #764ba2); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        @keyframes fadeUp  { from { opacity:0; transform:translateY(20px);} to { opacity:1; transform:translateY(0);} }
        @keyframes pulse   { 0%,100%{transform:scale(1);} 50%{transform:scale(1.06);} }
        .fade-up   { animation: fadeUp .5s cubic-bezier(.4,0,.2,1) both; }
        .pulse-ico { animation: pulse 2.5s ease infinite; }
        .resend-btn { transition: all .18s ease; }
        .resend-btn:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(102,126,234,.35); }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-50 via-purple-50 to-blue-50 p-6">

    <div class="fade-up w-full max-w-md">
        <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">

            <!-- Top gradient bar -->
            <div class="h-1.5 gradient-bg"></div>

            <div class="p-10 text-center">
                <!-- Icon -->
                <div class="w-24 h-24 gradient-bg rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg pulse-ico">
                    <i class="fas fa-envelope-open-text text-white text-4xl"></i>
                </div>

                <h1 class="text-2xl font-extrabold text-gray-900 mb-2">Cek Email Anda!</h1>
                <p class="text-gray-500 text-sm leading-relaxed mb-1">
                    Kami sudah mengirim link verifikasi ke:
                </p>
                <p class="font-bold text-purple-600 text-sm mb-5">{{ auth()->user()->email }}</p>

                @if(session('status') == 'verification-link-sent')
                <div class="mb-5 p-4 rounded-xl bg-green-50 border border-green-200 text-green-700 text-sm flex items-center gap-2">
                    <i class="fas fa-check-circle flex-shrink-0"></i>
                    <span>Link verifikasi baru telah dikirim! Silakan cek inbox Anda.</span>
                </div>
                @endif

                <!-- Steps -->
                <div class="text-left bg-gray-50 rounded-2xl p-5 mb-6 space-y-3">
                    <div class="flex items-start gap-3">
                        <div class="w-7 h-7 rounded-full gradient-bg flex items-center justify-center flex-shrink-0 mt-0.5">
                            <span class="text-white text-xs font-bold">1</span>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-700">Buka aplikasi email Anda</p>
                            <p class="text-xs text-gray-400 mt-0.5">Gmail, Outlook, Yahoo Mail, dll.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-7 h-7 rounded-full gradient-bg flex items-center justify-center flex-shrink-0 mt-0.5">
                            <span class="text-white text-xs font-bold">2</span>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-700">Klik link verifikasi di email</p>
                            <p class="text-xs text-gray-400 mt-0.5">Dari: <strong>CatatKeu</strong> — Cek juga folder <em>Spam</em></p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-7 h-7 rounded-full gradient-bg flex items-center justify-center flex-shrink-0 mt-0.5">
                            <span class="text-white text-xs font-bold">3</span>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-700">Mulai gunakan CatatKeu!</p>
                            <p class="text-xs text-gray-400 mt-0.5">Akun Anda akan langsung aktif</p>
                        </div>
                    </div>
                </div>

                <!-- Resend form -->
                <form method="POST" action="{{ route('verification.send') }}" class="mb-4">
                    @csrf
                    <button type="submit"
                            class="resend-btn w-full py-3 rounded-xl text-white font-bold text-sm gradient-bg">
                        <i class="fas fa-paper-plane mr-2"></i>Kirim Ulang Email Verifikasi
                    </button>
                </form>

                <!-- Countdown hint -->
                <p class="text-xs text-gray-400 mb-4" id="cooldownMsg">
                    Belum menerima email? Klik tombol di atas untuk kirim ulang.
                </p>

                <!-- Logout -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-sm text-gray-400 hover:text-red-500 transition font-medium">
                        <i class="fas fa-sign-out-alt mr-1"></i>Keluar dan gunakan akun lain
                    </button>
                </form>
            </div>
        </div>

        <!-- Tips note -->
        <div class="mt-4 text-center text-xs text-gray-400">
            <i class="fas fa-shield-alt text-purple-400 mr-1"></i>
            Link verifikasi berlaku selama 60 menit &bull; Data Anda aman &amp; terenkripsi
        </div>
    </div>

    <script>
    // Cooldown after clicking resend (60s)
    const btn = document.querySelector('form[action*="verification"] button[type=submit]');
    const msg = document.getElementById('cooldownMsg');
    btn.addEventListener('click', function () {
        let s = 60;
        btn.disabled = true;
        btn.style.opacity = '.6';
        btn.style.cursor  = 'not-allowed';
        const iv = setInterval(() => {
            s--;
            msg.textContent = `Kirim ulang tersedia dalam ${s} detik...`;
            if (s <= 0) {
                clearInterval(iv);
                btn.disabled = false;
                btn.style.opacity = '1';
                btn.style.cursor  = 'pointer';
                msg.textContent = 'Belum menerima email? Klik tombol di atas untuk kirim ulang.';
            }
        }, 1000);
    });
    </script>
</body>
</html>
