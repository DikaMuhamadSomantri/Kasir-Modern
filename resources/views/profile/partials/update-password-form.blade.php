<section>
    <div class="mb-6">
        <h3 class="text-base font-bold" style="color: var(--text-main);">
            <i class="fas fa-key mr-2" style="color: #52b788;"></i>Ganti Password
        </h3>
        <p class="text-sm mt-1" style="color: var(--text-sub);">Pastikan akun Anda menggunakan password yang kuat dan aman.</p>
    </div>

    <form method="post" action="{{ route('password.update') }}" class="space-y-5">
        @csrf
        @method('put')

        {{-- Password Lama --}}
        <div>
            <label for="update_password_current_password" class="profile-label">Password Saat Ini</label>
            <div class="relative">
                <i class="fas fa-lock input-icon"></i>
                <input type="password" id="update_password_current_password"
                       name="current_password" autocomplete="current-password"
                       class="profile-input pr-12 @error('current_password', 'updatePassword') !border-red-400 @enderror"
                       placeholder="Password lama Anda">
                <button type="button" onclick="togglePwField('update_password_current_password','eyeCP')"
                        class="absolute right-4 top-1/2 -translate-y-1/2 transition" style="color:#52b788;">
                    <i id="eyeCP" class="fas fa-eye text-sm"></i>
                </button>
            </div>
            @error('current_password', 'updatePassword')
            <p class="mt-1.5 text-xs text-red-500"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
            @enderror
        </div>

        {{-- Password Baru --}}
        <div>
            <label for="update_password_password" class="profile-label">Password Baru</label>
            <div class="relative">
                <i class="fas fa-lock-open input-icon"></i>
                <input type="password" id="update_password_password"
                       name="password" autocomplete="new-password"
                       oninput="checkPwStrength(this.value)"
                       class="profile-input pr-12 @error('password', 'updatePassword') !border-red-400 @enderror"
                       placeholder="Minimal 8 karakter">
                <button type="button" onclick="togglePwField('update_password_password','eyeNP')"
                        class="absolute right-4 top-1/2 -translate-y-1/2 transition" style="color:#52b788;">
                    <i id="eyeNP" class="fas fa-eye text-sm"></i>
                </button>
            </div>
            {{-- Strength bar --}}
            <div class="mt-2">
                <div class="w-full h-1.5 rounded-full" style="background: var(--border-color);">
                    <div id="pw-str-bar" class="str-bar" style="width:0%; background:#40916c;"></div>
                </div>
                <p id="pw-str-text" class="text-xs mt-1" style="color: var(--text-sub);"></p>
            </div>
            @error('password', 'updatePassword')
            <p class="mt-1.5 text-xs text-red-500"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
            @enderror
        </div>

        {{-- Konfirmasi --}}
        <div>
            <label for="update_password_password_confirmation" class="profile-label">Konfirmasi Password Baru</label>
            <div class="relative">
                <i class="fas fa-check-double input-icon"></i>
                <input type="password" id="update_password_password_confirmation"
                       name="password_confirmation" autocomplete="new-password"
                       class="profile-input pr-12"
                       placeholder="Ulangi password baru">
                <button type="button" onclick="togglePwField('update_password_password_confirmation','eyePC')"
                        class="absolute right-4 top-1/2 -translate-y-1/2 transition" style="color:#52b788;">
                    <i id="eyePC" class="fas fa-eye text-sm"></i>
                </button>
            </div>
            @error('password_confirmation', 'updatePassword')
            <p class="mt-1.5 text-xs text-red-500"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
            @enderror
        </div>

        {{-- Tips --}}
        <div class="p-3 rounded-xl text-xs" style="background: rgba(82,183,136,0.08); border: 1px solid rgba(82,183,136,0.2); color: var(--text-sub);">
            <i class="fas fa-shield-alt mr-1" style="color: #52b788;"></i>
            Tips: gunakan kombinasi huruf besar, angka, dan simbol untuk password yang kuat.
        </div>

        {{-- Submit --}}
        <div class="flex items-center gap-4 pt-2">
            <button type="submit" class="save-btn">
                <i class="fas fa-key"></i> Perbarui Password
            </button>
            @if (session('status') === 'password-updated')
            <span x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2500)"
                  class="text-sm font-medium flex items-center gap-1.5" style="color: #52b788;">
                <i class="fas fa-check-circle"></i> Password diperbarui!
            </span>
            @endif
        </div>
    </form>

    <script>
    function togglePwField(inputId, iconId) {
        const inp = document.getElementById(inputId);
        const ico = document.getElementById(iconId);
        inp.type = inp.type === 'password' ? 'text' : 'password';
        ico.className = inp.type === 'password' ? 'fas fa-eye text-sm' : 'fas fa-eye-slash text-sm';
    }
    function checkPwStrength(val) {
        const bar = document.getElementById('pw-str-bar');
        const txt = document.getElementById('pw-str-text');
        let score = 0;
        if (val.length >= 8) score++;
        if (/[A-Z]/.test(val)) score++;
        if (/[0-9]/.test(val)) score++;
        if (/[^A-Za-z0-9]/.test(val)) score++;
        const levels = [
            { w:'0%',   c:'#ef4444', t:'' },
            { w:'25%',  c:'#ef4444', t:'Lemah' },
            { w:'50%',  c:'#f59e0b', t:'Cukup' },
            { w:'75%',  c:'#3b82f6', t:'Kuat' },
            { w:'100%', c:'#10b981', t:'Sangat Kuat' },
        ];
        const l = levels[Math.min(score, 4)];
        bar.style.width = l.w;
        bar.style.background = l.c;
        txt.textContent = l.t ? 'Keamanan: ' + l.t : '';
        txt.style.color = l.c;
    }
    </script>
</section>
