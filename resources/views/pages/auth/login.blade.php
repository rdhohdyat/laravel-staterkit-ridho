@extends('layouts.auth')

@section('title', 'Login')

@section('brand_content')
    <!-- Center text -->
    <div style="position:relative;z-index:1;">
      <div style="font-size:32px;font-weight:800;color:white;letter-spacing:-0.04em;line-height:1.2;margin-bottom:14px;">Welcome back to<br/>your dashboard.</div>
      <p style="font-size:14px;color:rgba(255,255,255,0.7);line-height:1.6;">Manage your team, track revenue, and make smarter decisions â€” all in one place.</p>

      <!-- Feature list -->
      <div style="margin-top:32px;display:flex;flex-direction:column;gap:12px;">
        <div style="display:flex;align-items:center;gap:10px;"><div style="width:28px;height:28px;background:rgba(255,255,255,0.15);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2.5"><path d="M20 7l-8 8-4-4"/></svg></div><span style="font-size:13px;color:rgba(255,255,255,0.85);">Real-time analytics &amp; insights</span></div>
        <div style="display:flex;align-items:center;gap:10px;"><div style="width:28px;height:28px;background:rgba(255,255,255,0.15);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2.5"><path d="M20 7l-8 8-4-4"/></svg></div><span style="font-size:13px;color:rgba(255,255,255,0.85);">Team management &amp; roles</span></div>
        <div style="display:flex;align-items:center;gap:10px;"><div style="width:28px;height:28px;background:rgba(255,255,255,0.15);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2.5"><path d="M20 7l-8 8-4-4"/></svg></div><span style="font-size:13px;color:rgba(255,255,255,0.85);">Seamless Laravel integration</span></div>
      </div>
    </div>
@endsection

@section('content')
      <div style="margin-bottom:32px;">
        <h1 style="font-size:26px;font-weight:800;color:var(--text);letter-spacing:-0.04em;margin-bottom:6px;">Sign in to your account</h1>
        <p style="font-size:14px;color:var(--muted);">Enter your credentials to access the dashboard.</p>
      </div>

      <form @submit.prevent="loading = true; setTimeout(() => { window.location.href = '/dashboard'; }, 800)">
        <div style="display:flex;flex-direction:column;gap:16px;margin-bottom:20px;">
          <div>
            <label style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Email Address</label>
            <div class="input-wrap">
              <svg class="i-left" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
              <input type="email" class="form-input has-left" placeholder="john@example.com" value="john@nexadash.io"/>
            </div>
          </div>
          <div>
            <label style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Password</label>
            <div class="input-wrap">
              <svg class="i-left" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
              <input :type="showPass ? 'text' : 'password'" class="form-input has-left has-right" placeholder="â€¢â€¢â€¢â€¢â€¢â€¢â€¢â€¢" value="password123"/>
                <path x-show="!showPass" d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle x-show="!showPass" cx="12" cy="12" r="3"/>
                <path x-show="showPass" d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24"/><line x1="1" x-show="showPass" y1="1" x2="23" y2="23"/>
            </div>
          </div>
        </div>

        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:22px;">
          <label style="display:flex;align-items:center;gap:7px;cursor:pointer;font-size:13px;color:var(--muted);">
            <input type="checkbox" style="accent-color:var(--brand);width:15px;height:15px;" checked/>
            Remember me
          </label>
          <a href="#" style="font-size:13px;color:var(--brand);font-weight:600;text-decoration:none;">Forgot password?</a>
        </div>

        <button type="submit" class="btn btn-primary btn-lg" style="width:100%;justify-content:center;" :class="loading && 'opacity-75 cursor-not-allowed'" :disabled="loading">
          <template x-if="!loading">
            <span style="display:flex;align-items:center;gap:8px;"><svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M15 12H3"/></svg>Sign In</span>
          </template>
          <template x-if="loading">
            <span style="display:flex;align-items:center;gap:8px;"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" style="animation:spin 0.8s linear infinite;"><circle cx="12" cy="12" r="10" stroke="rgba(255,255,255,0.3)" stroke-width="3"/><path d="M12 2a10 10 0 0110 10" stroke="white" stroke-width="3" stroke-linecap="round"/></svg>Signing inâ€¦</span>
          </template>
        </button>
      </form>

      <p style="text-align:center;font-size:13px;color:var(--muted);margin-top:22px;">
        Don't have an account?
        <a href="{{ url('register') }}" style="color:var(--brand);font-weight:700;text-decoration:none;"> Create one â†’</a>
      </p>
@endsection
