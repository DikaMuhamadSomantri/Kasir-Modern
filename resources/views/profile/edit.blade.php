@extends('layouts.app')

@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')
@section('page-subtitle', 'Kelola informasi akun Anda')

@push('styles')
<style>
    .profile-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 20px;
        transition: background .3s, border-color .3s;
    }
    .tab-btn {
        padding: 10px 22px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 0.875rem;
        transition: all .25s ease;
        color: var(--text-sub);
        background: transparent;
        border: 2px solid transparent;
        cursor: pointer;
    }
    .tab-btn.active {
        background: linear-gradient(135deg, #2d6a4f, #52b788);
        color: #fff;
        box-shadow: 0 4px 16px rgba(64,145,108,0.3);
        border-color: transparent;
    }
    .tab-btn:not(.active):hover {
        border-color: var(--border-color);
        color: var(--text-main);
    }
    .tab-panel { display: none; animation: fadePanel .35s ease both; }
    .tab-panel.active { display: block; }
    @keyframes fadePanel { from { opacity:0; transform:translateY(10px); } to { opacity:1; transform:translateY(0); } }

    /* Inputs */
    .profile-input {
        width: 100%;
        padding: 11px 16px 11px 44px;
        border-radius: 12px;
        border: 1.5px solid var(--border-color);
        background: var(--body-bg);
        color: var(--text-main);
        font-size: 0.875rem;
        transition: border-color .2s, box-shadow .2s, background .3s;
    }
    .profile-input:focus {
        outline: none;
        border-color: #52b788;
        box-shadow: 0 0 0 3px rgba(82,183,136,0.18);
    }
    .profile-input::placeholder { color: var(--text-sub); opacity: .6; }
    .input-icon {
        position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
        color: #52b788; font-size: 0.8rem;
    }
    .profile-label {
        display: block; margin-bottom: 6px;
        font-size: 0.78rem; font-weight: 700;
        color: var(--text-sub);
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }
    /* Submit button */
    .save-btn {
        background: linear-gradient(135deg, #2d6a4f, #52b788);
        color: #fff;
        font-weight: 700;
        padding: 11px 28px;
        border-radius: 12px;
        border: none;
        cursor: pointer;
        transition: all .25s ease;
        box-shadow: 0 4px 16px rgba(64,145,108,0.3);
        font-size: .875rem;
        display: inline-flex; align-items: center; gap: 8px;
    }
    .save-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(64,145,108,0.45); }

    /* Avatar */
    .avatar-circle {
        width: 80px; height: 80px; border-radius: 50%;
        background: linear-gradient(135deg, #2d6a4f, #74c69d);
        display: flex; align-items: center; justify-content: center;
        font-size: 2rem; font-weight: 800; color: #fff;
        box-shadow: 0 4px 24px rgba(64,145,108,0.4);
        flex-shrink: 0;
    }
    @media (min-width: 640px) { .avatar-circle { width: 96px; height: 96px; font-size: 2.5rem; } }

    /* PW strength */
    .str-bar { height: 5px; border-radius: 5px; transition: width .3s, background .3s; }

    /* Read-only email badge  */
    .email-badge {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 4px 12px; border-radius: 999px; font-size: .75rem; font-weight: 600;
        background: rgba(82,183,136,0.12); color: #52b788;
        border: 1px solid rgba(82,183,136,0.25);
    }
</style>
@endpush

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    {{-- Profile Header Card --}}
    <div class="profile-card p-6 sm:p-8 flex flex-col sm:flex-row items-center sm:items-start gap-5">
        <div class="avatar-circle">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
        <div class="text-center sm:text-left flex-1">
            <h2 class="text-xl font-bold" style="color: var(--text-main);">{{ auth()->user()->name }}</h2>
            <p class="text-sm mt-1" style="color: var(--text-sub);">{{ auth()->user()->email }}</p>
            <div class="mt-3 flex flex-wrap gap-2 justify-center sm:justify-start">
                <span class="email-badge">
                    <i class="fas fa-check-circle"></i>
                    @if(auth()->user()->hasVerifiedEmail()) Email Terverifikasi @else Email Belum Terverifikasi @endif
                </span>
                @if(auth()->user()->google_id)
                <span class="email-badge" style="background:rgba(66,133,244,0.1); color:#4285F4; border-color:rgba(66,133,244,0.25);">
                    <i class="fab fa-google"></i> Google Account
                </span>
                @endif
            </div>
        </div>
    </div>

    {{-- Tabs --}}
    <div class="profile-card p-6 sm:p-8">
        {{-- Tab nav --}}
        <div class="flex gap-2 mb-7 border-b pb-4" style="border-color: var(--border-color);">
            <button id="tab-profile-btn" class="tab-btn active" onclick="switchTab('profile')">
                <i class="fas fa-user mr-2"></i>Edit Profil
            </button>
            @if(!auth()->user()->google_id)
            <button id="tab-password-btn" class="tab-btn" onclick="switchTab('password')">
                <i class="fas fa-lock mr-2"></i>Ganti Password
            </button>
            @endif
        </div>

        {{-- Tab: Edit Profil --}}
        <div id="tab-profile" class="tab-panel active">
            @include('profile.partials.update-profile-information-form')
        </div>

        {{-- Tab: Ganti Password --}}
        @if(!auth()->user()->google_id)
        <div id="tab-password" class="tab-panel">
            @include('profile.partials.update-password-form')
        </div>
        @endif
    </div>

</div>
@endsection

@push('scripts')
<script>
function switchTab(tab) {
    ['profile', 'password'].forEach(t => {
        const panel = document.getElementById('tab-' + t);
        const btn   = document.getElementById('tab-' + t + '-btn');
        if (!panel || !btn) return;
        if (t === tab) {
            panel.classList.add('active');
            btn.classList.add('active');
        } else {
            panel.classList.remove('active');
            btn.classList.remove('active');
        }
    });
}

// Auto-switch to password tab if there are password errors
@if($errors->updatePassword->any())
    document.addEventListener('DOMContentLoaded', function() { switchTab('password'); });
@endif
</script>
@endpush
