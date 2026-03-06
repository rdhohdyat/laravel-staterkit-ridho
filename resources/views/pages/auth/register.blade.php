@extends('layouts.auth')

@section('title', 'Daftar')

@section('brand_content')
    <div style="position:relative;z-index:1;">
      <div style="font-size:32px;font-weight:800;color:white;letter-spacing:-0.04em;line-height:1.2;margin-bottom:14px;">Mulai perjalanan Anda<br/>dengan NexaDash.</div>
      <p style="font-size:14px;color:rgba(255,255,255,0.7);line-height:1.6;">Dapatkan akses ke analitik yang kuat, manajemen tim, dan integrasi yang mulus — semuanya gratis.</p>
      <div style="margin-top:32px;display:flex;flex-direction:column;gap:12px;">
        <div style="display:flex;align-items:center;gap:10px;"><div style="width:28px;height:28px;background:rgba(255,255,255,0.15);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2.5"><path d="M20 7l-8 8-4-4"/></svg></div><span style="font-size:13px;color:rgba(255,255,255,0.85);">Paket gratis selamanya</span></div>
        <div style="display:flex;align-items:center;gap:10px;"><div style="width:28px;height:28px;background:rgba(255,255,255,0.15);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2.5"><path d="M20 7l-8 8-4-4"/></svg></div><span style="font-size:13px;color:rgba(255,255,255,0.85);">Tidak perlu kartu kredit</span></div>
        <div style="display:flex;align-items:center;gap:10px;"><div style="width:28px;height:28px;background:rgba(255,255,255,0.15);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2.5"><path d="M20 7l-8 8-4-4"/></svg></div><span style="font-size:13px;color:rgba(255,255,255,0.85);">Siap dalam kurang dari 5 menit</span></div>
      </div>
    </div>
@endsection

@section('content')
      <div x-data="{
        password: '',
        get strength() {
          let s = 0;
          if (this.password.length >= 8) s++;
          if (/[A-Z]/.test(this.password)) s++;
          if (/[0-9]/.test(this.password)) s++;
          if (/[^A-Za-z0-9]/.test(this.password)) s++;
          return s;
        },
        get strengthLabel() { return ['','Lemah','Cukup','Baik','Kuat'][this.strength]; },
        get strengthColor() { return ['','#ef4444','#f97316','#eab308','#22c55e'][this.strength]; }
      }">
        <div style="margin-bottom:28px;">
          <h1 style="font-size:26px;font-weight:800;color:var(--text);letter-spacing:-0.04em;margin-bottom:6px;">Buat akun Anda</h1>
          <p style="font-size:14px;color:var(--muted);">Isi detail di bawah ini untuk memulai.</p>
        </div>

        <form method="POST" action="{{ url('register') }}" @submit="loading = true">
          @csrf
          <div style="display:flex;flex-direction:column;gap:14px;margin-bottom:18px;">
            <div>
              <label style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Nama Lengkap</label>
              <div class="input-wrap">
                <svg class="i-left" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                <input type="text" name="name" class="form-input has-left @error('name') border-danger @enderror" placeholder="John Doe" value="{{ old('name') }}" required/>
              </div>
              @error('name')
                <p style="font-size:11px;color:#ef4444;margin-top:4px;">{{ $message }}</p>
              @enderror
            </div>

            <div>
              <label style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Alamat Email</label>
              <div class="input-wrap">
                <svg class="i-left" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                <input type="email" name="email" class="form-input has-left @error('email') border-danger @enderror" placeholder="john@example.com" value="{{ old('email') }}" required/>
              </div>
              @error('email')
                <p style="font-size:11px;color:#ef4444;margin-top:4px;">{{ $message }}</p>
              @enderror
            </div>

            <div>
              <label style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Kata Sandi</label>
              <div class="input-wrap">
                <svg class="i-left" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
                <input :type="showPass ? 'text' : 'password'" x-model="password" name="password" class="form-input has-left has-right @error('password') border-danger @enderror" placeholder="Min. 8 karakter" required/>
                <svg @click="showPass=!showPass" class="i-right" style="cursor:pointer;" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path x-show="!showPass" d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle x-show="!showPass" cx="12" cy="12" r="3"/>
                  <path x-show="showPass" d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24"/><line x-show="showPass" x1="1" y1="1" x2="23" y2="23"/>
                </svg>
              </div>
              @error('password')
                <p style="font-size:11px;color:#ef4444;margin-top:4px;">{{ $message }}</p>
              @enderror
              <!-- Strength Indicator -->
              <div x-show="password.length > 0" style="margin-top:8px;">
                <div style="display:flex;gap:4px;margin-bottom:4px;">
                  <template x-for="i in 4">
                    <div class="strength-bar" style="flex:1;" :style="{ background: i <= strength ? strengthColor : '#e5e7eb' }"></div>
                  </template>
                </div>
                <p style="font-size:11px;font-weight:600;" :style="{ color: strengthColor }" x-text="'Kata sandi ' + strengthLabel"></p>
              </div>
            </div>

            <div>
              <label style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Konfirmasi Kata Sandi</label>
              <div class="input-wrap">
                <svg class="i-left" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
                <input :type="showPass2 ? 'text' : 'password'" name="password_confirmation" class="form-input has-left has-right" placeholder="Ulangi kata sandi" required/>
                <svg @click="showPass2=!showPass2" class="i-right" style="cursor:pointer;" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path x-show="!showPass2" d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle x-show="!showPass2" cx="12" cy="12" r="3"/>
                  <path x-show="showPass2" d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24"/><line x-show="showPass2" x1="1" y1="1" x2="23" y2="23"/>
                </svg>
              </div>
            </div>
          </div>

          <label style="display:flex;align-items:flex-start;gap:8px;cursor:pointer;font-size:13px;color:var(--muted);margin-bottom:20px;">
            <input type="checkbox" style="accent-color:var(--brand);width:15px;height:15px;flex-shrink:0;margin-top:1px;" required/>
            <span>Saya setuju dengan <a href="#" style="color:var(--brand);font-weight:600;text-decoration:none;">Ketentuan Layanan</a> dan <a href="#" style="color:var(--brand);font-weight:600;text-decoration:none;">Kebijakan Privasi</a>.</span>
          </label>

          <button type="submit" class="btn btn-primary btn-lg" style="width:100%;justify-content:center;" :class="loading && 'opacity-75 cursor-not-allowed'" :disabled="loading">
            <template x-if="!loading"><span style="display:flex;align-items:center;gap:8px;"><svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>Buat Akun</span></template>
            <template x-if="loading"><span style="display:flex;align-items:center;gap:8px;"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" style="animation:spin 0.8s linear infinite;"><circle cx="12" cy="12" r="10" stroke="rgba(255,255,255,0.3)" stroke-width="3"/><path d="M12 2a10 10 0 0110 10" stroke="white" stroke-width="3" stroke-linecap="round"/></svg>Sedang membuatâ€¦</span></template>
          </button>
        </form>
        <p style="text-align:center;font-size:13px;color:var(--muted);margin-top:20px;">
          Sudah punya akun?
          <a href="{{ url('login') }}" style="color:var(--brand);font-weight:700;text-decoration:none;"> Masuk ke akun</a>
        </p>
      </div>
@endsection
