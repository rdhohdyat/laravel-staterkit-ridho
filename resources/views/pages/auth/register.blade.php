@extends('layouts.auth')

@section('title', 'Register')

@section('brand_content')
    <div style="position:relative;z-index:1;">
      <div style="font-size:32px;font-weight:800;color:white;letter-spacing:-0.04em;line-height:1.2;margin-bottom:14px;">Start your journey<br/>with NexaDash.</div>
      <p style="font-size:14px;color:rgba(255,255,255,0.7);line-height:1.6;">Get access to powerful analytics, team management, and seamless integrations — all for free.</p>
      <div style="margin-top:32px;display:flex;flex-direction:column;gap:12px;">
        <div style="display:flex;align-items:center;gap:10px;"><div style="width:28px;height:28px;background:rgba(255,255,255,0.15);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2.5"><path d="M20 7l-8 8-4-4"/></svg></div><span style="font-size:13px;color:rgba(255,255,255,0.85);">Free forever plan</span></div>
        <div style="display:flex;align-items:center;gap:10px;"><div style="width:28px;height:28px;background:rgba(255,255,255,0.15);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2.5"><path d="M20 7l-8 8-4-4"/></svg></div><span style="font-size:13px;color:rgba(255,255,255,0.85);">No credit card required</span></div>
        <div style="display:flex;align-items:center;gap:10px;"><div style="width:28px;height:28px;background:rgba(255,255,255,0.15);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2.5"><path d="M20 7l-8 8-4-4"/></svg></div><span style="font-size:13px;color:rgba(255,255,255,0.85);">Set up in under 5 minutes</span></div>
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
        get strengthLabel() { return ['','Weak','Fair','Good','Strong'][this.strength]; },
        get strengthColor() { return ['','#ef4444','#f97316','#eab308','#22c55e'][this.strength]; }
      }">
        <div style="margin-bottom:28px;">
          <h1 style="font-size:26px;font-weight:800;color:var(--text);letter-spacing:-0.04em;margin-bottom:6px;">Create your account</h1>
          <p style="font-size:14px;color:var(--muted);">Fill in the details below to get started.</p>
        </div>

        <form @submit.prevent="loading = true; setTimeout(() => { window.location.href = '/dashboard'; }, 800)">
          <div style="display:flex;flex-direction:column;gap:14px;margin-bottom:18px;">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
              <div>
                <label style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">First Name</label>
                <div class="input-wrap"><svg class="i-left" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg><input type="text" class="form-input has-left" placeholder="John"/></div>
              </div>
              <div>
                <label style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Last Name</label>
                <input type="text" class="form-input" placeholder="Doe"/>
              </div>
            </div>

            <div>
              <label style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Email Address</label>
              <div class="input-wrap"><svg class="i-left" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg><input type="email" class="form-input has-left" placeholder="john@example.com"/></div>
            </div>

            <div>
              <label style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Password</label>
              <div class="input-wrap">
                <svg class="i-left" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
                <input :type="showPass ? 'text' : 'password'" x-model="password" class="form-input has-left has-right" placeholder="Min. 8 characters"/>
                <svg @click="showPass=!showPass" class="i-right" style="cursor:pointer;" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path x-show="!showPass" d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle x-show="!showPass" cx="12" cy="12" r="3"/>
                  <path x-show="showPass" d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24"/><line x-show="showPass" x1="1" y1="1" x2="23" y2="23"/>
                </svg>
              </div>
              <!-- Strength Indicator -->
              <div x-show="password.length > 0" style="margin-top:8px;">
                <div style="display:flex;gap:4px;margin-bottom:4px;">
                  <template x-for="i in 4">
                    <div class="strength-bar" style="flex:1;" :style="{ background: i <= strength ? strengthColor : '#e5e7eb' }"></div>
                  </template>
                </div>
                <p style="font-size:11px;font-weight:600;" :style="{ color: strengthColor }" x-text="strengthLabel + ' password'"></p>
              </div>
            </div>

            <div>
              <label style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Confirm Password</label>
              <div class="input-wrap">
                <svg class="i-left" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
                <input :type="showPass2 ? 'text' : 'password'" class="form-input has-left has-right" placeholder="Repeat password"/>
                <svg @click="showPass2=!showPass2" class="i-right" style="cursor:pointer;" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path x-show="!showPass2" d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle x-show="!showPass2" cx="12" cy="12" r="3"/>
                  <path x-show="showPass2" d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24"/><line x-show="showPass2" x1="1" y1="1" x2="23" y2="23"/>
                </svg>
              </div>
            </div>
          </div>

          <label style="display:flex;align-items:flex-start;gap:8px;cursor:pointer;font-size:13px;color:var(--muted);margin-bottom:20px;">
            <input type="checkbox" style="accent-color:var(--brand);width:15px;height:15px;flex-shrink:0;margin-top:1px;" required/>
            <span>I agree to the <a href="#" style="color:var(--brand);font-weight:600;text-decoration:none;">Terms of Service</a> and <a href="#" style="color:var(--brand);font-weight:600;text-decoration:none;">Privacy Policy</a>.</span>
          </label>

          <button type="submit" class="btn btn-primary btn-lg" style="width:100%;justify-content:center;">
            <template x-if="!loading"><span style="display:flex;align-items:center;gap:8px;"><svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>Create Account</span></template>
            <template x-if="loading"><span style="display:flex;align-items:center;gap:8px;"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" style="animation:spin 0.8s linear infinite;"><circle cx="12" cy="12" r="10" stroke="rgba(255,255,255,0.3)" stroke-width="3"/><path d="M12 2a10 10 0 0110 10" stroke="white" stroke-width="3" stroke-linecap="round"/></svg>Creating…</span></template>
          </button>
        </form>
        <p style="text-align:center;font-size:13px;color:var(--muted);margin-top:20px;">
          Already have an account?
          <a href="{{ url('login') }}" style="color:var(--brand);font-weight:700;text-decoration:none;"> Sign in →</a>
        </p>
      </div>
@endsection
