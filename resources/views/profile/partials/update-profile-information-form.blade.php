<section>
    <div class="mb-6">
        <h3 class="text-base font-bold" style="color: var(--text-main);">
            <i class="fas fa-user-edit mr-2" style="color: #52b788;"></i>Informasi Profil
        </h3>
        <p class="text-sm mt-1" style="color: var(--text-sub);">Perbarui nama akun Anda.</p>
    </div>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-5">
        @csrf
        @method('patch')

        {{-- Nama --}}
        <div>
            <label for="name" class="profile-label">Nama Lengkap</label>
            <div class="relative">
                <i class="fas fa-user input-icon"></i>
                <input type="text" id="name" name="name"
                       value="{{ old('name', $user->name) }}"
                       required autofocus autocomplete="name"
                       class="profile-input @error('name') !border-red-400 @enderror"
                       placeholder="Nama Anda">
            </div>
            @error('name')
            <p class="mt-1.5 text-xs text-red-500"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
            @enderror
        </div>

        {{-- Email (read-only display) --}}
        <div>
            <label class="profile-label">Email</label>
            <div class="relative">
                <i class="fas fa-envelope input-icon"></i>
                <div class="profile-input flex items-center justify-between pr-3" style="cursor:default;">
                    <span class="truncate" style="color: var(--text-sub);">{{ $user->email }}</span>
                    <span class="text-xs ml-2 flex-shrink-0 px-2 py-0.5 rounded-full"
                          style="background: rgba(82,183,136,0.1); color: #52b788; border: 1px solid rgba(82,183,136,0.25);">
                        Read-only
                    </span>
                </div>
            </div>
            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
            <div class="mt-2 p-3 rounded-xl text-xs flex items-start gap-2"
                 style="background: rgba(245,158,11,0.1); border: 1px solid rgba(245,158,11,0.3); color: #f59e0b;">
                <i class="fas fa-exclamation-triangle mt-0.5 flex-shrink-0"></i>
                <span>
                    Email belum terverifikasi.
                    <button form="send-verification"
                            class="underline font-semibold ml-1 hover:opacity-80 transition">
                        Kirim ulang email verifikasi.
                    </button>
                </span>
            </div>
            @if (session('status') === 'verification-link-sent')
            <p class="mt-2 text-xs font-medium" style="color: #52b788;">
                <i class="fas fa-check-circle mr-1"></i>Link verifikasi baru telah dikirim ke email Anda.
            </p>
            @endif
            @endif
        </div>

        {{-- Save --}}
        <div class="flex items-center gap-4 pt-2">
            <button type="submit" class="save-btn">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>
            @if (session('status') === 'profile-updated')
            <span x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2500)"
                  class="text-sm font-medium flex items-center gap-1.5" style="color: #52b788;">
                <i class="fas fa-check-circle"></i> Tersimpan!
            </span>
            @endif
        </div>
    </form>
</section>
