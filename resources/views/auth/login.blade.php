@extends('layouts.auth')

@section('title', 'Masuk')

@section('brand_content')
  <div style="position:relative;z-index:1;">
    <div style="font-size:32px;font-weight:800;color:white;letter-spacing:-0.04em;line-height:1.2;margin-bottom:14px;">
      Selamat datang kembali<br />di dasbor Anda.</div>
    <p style="font-size:14px;color:rgba(255,255,255,0.7);line-height:1.6;">Kelola tim Anda, lacak pendapatan, dan buat
      keputusan yang lebih cerdas — semuanya di satu tempat.</p>

    <div style="margin-top:32px;display:flex;flex-direction:column;gap:12px;">
      <div style="display:flex;align-items:center;gap:10px;">
        <div
          style="width:28px;height:28px;background:rgba(255,255,255,0.15);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
          <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2.5">
            <path d="M20 7l-8 8-4-4" />
          </svg></div><span style="font-size:13px;color:rgba(255,255,255,0.85);">Analitik & wawasan waktu nyata</span>
      </div>
      <div style="display:flex;align-items:center;gap:10px;">
        <div
          style="width:28px;height:28px;background:rgba(255,255,255,0.15);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
          <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2.5">
            <path d="M20 7l-8 8-4-4" />
          </svg></div><span style="font-size:13px;color:rgba(255,255,255,0.85);">Manajemen tim & peran</span>
      </div>
      <div style="display:flex;align-items:center;gap:10px;">
        <div
          style="width:28px;height:28px;background:rgba(255,255,255,0.15);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
          <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2.5">
            <path d="M20 7l-8 8-4-4" />
          </svg></div><span style="font-size:13px;color:rgba(255,255,255,0.85);">Integrasi Laravel yang mulus</span>
      </div>
    </div>
  </div>
@endsection

@section('content')
  <div style="margin-bottom:32px;">
    <h1 style="font-size:26px;font-weight:800;color:var(--text);letter-spacing:-0.04em;margin-bottom:6px;">Masuk ke akun
      Anda</h1>
    <p style="font-size:14px;color:var(--muted);">Masukkan kredensial Anda untuk mengakses dasbor.</p>
  </div>

  <form method="POST" action="{{ url('login') }}" @submit="loading = true">
    @csrf
    <div style="display:flex;flex-direction:column;gap:16px;margin-bottom:20px;">
      <div>
        <label style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Alamat
          Email</label>
        <div class="input-wrap">
          <svg class="i-left" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor"
            stroke-width="2">
            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
            <polyline points="22,6 12,13 2,6" />
          </svg>
          <input type="email" name="email" class="form-input has-left @error('email') border-danger @enderror"
            placeholder="john@example.com" value="{{ old('email', 'admin@nexadash.io') }}" required autofocus />
        </div>
        @error('email')
          <p style="font-size:11px;color:#ef4444;margin-top:4px;">{{ $message }}</p>
        @enderror
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Kata
          Sandi</label>
        <div class="input-wrap">
          <svg class="i-left" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor"
            stroke-width="2">
            <rect x="3" y="11" width="18" height="11" rx="2" />
            <path d="M7 11V7a5 5 0 0110 0v4" />
          </svg>
          <input :type="showPass ? 'text' : 'password'" name="password" class="form-input has-left has-right"
            placeholder="••••••••" value="admin123" required />
          <svg @click="showPass = !showPass" class="i-right" style="cursor:pointer;" width="15" height="15" fill="none"
            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path x-show="!showPass" d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
            <circle x-show="!showPass" cx="12" cy="12" r="3" />
            <path x-show="showPass"
              d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24" />
            <line x1="1" x-show="showPass" y1="1" x2="23" y2="23" />
          </svg>
        </div>
      </div>
    </div>

    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:22px;">
      <label style="display:flex;align-items:center;gap:7px;cursor:pointer;font-size:13px;color:var(--muted);">
        <input type="checkbox" name="remember" style="accent-color:var(--brand);width:15px;height:15px;" {{ old('remember') ? 'checked' : '' }} />
        Ingat saya
      </label>
      <a href="{{ route('password.request') }}"
        style="font-size:13px;color:var(--brand);font-weight:600;text-decoration:none;">Lupa kata sandi?</a>
    </div>

    <button type="submit" class="btn btn-primary btn-lg" style="width:100%;justify-content:center;"
      :class="loading && 'opacity-75 cursor-not-allowed'" :disabled="loading">
      <template x-if="!loading">
        <span style="display:flex;align-items:center;gap:8px;"><svg width="16" height="16" fill="none" viewBox="0 0 24 24"
            stroke="currentColor" stroke-width="2.5">
            <path d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M15 12H3" />
          </svg>Masuk</span>
      </template>
      <template x-if="loading">
        <span style="display:flex;align-items:center;gap:8px;"><svg width="15" height="15" viewBox="0 0 24 24" fill="none"
            style="animation:spin 0.8s linear infinite;">
            <circle cx="12" cy="12" r="10" stroke="rgba(255,255,255,0.3)" stroke-width="3" />
            <path d="M12 2a10 10 0 0110 10" stroke="white" stroke-width="3" stroke-linecap="round" />
          </svg>Sedang masuk</span>
      </template>
    </button>
  </form>

  <p style="text-align:center;font-size:13px;color:var(--muted);margin-top:22px;">
    Belum punya akun?
    <a href="{{ url('register') }}" style="color:var(--brand);font-weight:700;text-decoration:none;"> Buat akun baru
      anda</a>
  </p>
@endsection