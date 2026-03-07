@extends('layouts.auth')

@section('title', 'Lupa Kata Sandi')

@section('brand_content')
    <div style="position:relative;z-index:1;">
        <div style="font-size:32px;font-weight:800;color:white;letter-spacing:-0.04em;line-height:1.2;margin-bottom:14px;">
            Atur Ulang<br />Kata Sandi Anda.</div>
        <p style="font-size:14px;color:rgba(255,255,255,0.7);line-height:1.6;">Jangan khawatir, masukkan email Anda dan kami
            akan mengirimkan tautan untuk mengatur ulang kata sandi Anda.</p>
    </div>
@endsection

@section('content')
    <div style="margin-bottom:32px;">
        <h1 style="font-size:26px;font-weight:800;color:var(--text);letter-spacing:-0.04em;margin-bottom:6px;">Lupa Kata
            Sandi?</h1>
        <p style="font-size:14px;color:var(--muted);">Masukkan alamat email yang terdaftar pada akun Anda.</p>
    </div>

    @if (session('success'))
        <div
            style="margin-bottom:20px;padding:12px 16px;background:var(--brand-light);border:1px solid var(--brand-mid);border-radius:10px;color:#065f46;font-size:14px;display:flex;align-items:center;gap:10px;">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path d="M5 13l4 4L19 7" />
            </svg>
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" @submit="loading = true">
        @csrf
        <div style="display:flex;flex-direction:column;gap:16px;margin-bottom:24px;">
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
                        placeholder="john@example.com" value="{{ old('email') }}" required autofocus />
                </div>
                @error('email')
                    <p style="font-size:11px;color:#ef4444;margin-top:4px;">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-lg" style="width:100%;justify-content:center;"
            :class="loading && 'opacity-75 cursor-not-allowed'" :disabled="loading">
            <template x-if="!loading">
                <span style="display:flex;align-items:center;gap:8px;"><svg width="16" height="16" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path
                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>Kirim Tautan Reset</span>
            </template>
            <template x-if="loading">
                <span style="display:flex;align-items:center;gap:8px;"><svg width="15" height="15" viewBox="0 0 24 24"
                        fill="none" style="animation:spin 0.8s linear infinite;">
                        <circle cx="12" cy="12" r="10" stroke="rgba(255,255,255,0.3)" stroke-width="3" />
                        <path d="M12 2a10 10 0 0110 10" stroke="white" stroke-width="3" stroke-linecap="round" />
                    </svg>Mengirim...</span>
            </template>
        </button>
    </form>

    <p style="text-align:center;font-size:13px;color:var(--muted);margin-top:22px;">
        Ingat kata sandi Anda?
        <a href="{{ url('login') }}" style="color:var(--brand);font-weight:700;text-decoration:none;"> Kembali ke Masuk</a>
    </p>
@endsection