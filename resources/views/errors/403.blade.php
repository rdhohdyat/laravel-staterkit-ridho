@extends('layouts.auth')

@section('title', '403 Akses Ditolak')

@section('brand_content')
    <div style="position:relative;z-index:1;">
        <div style="font-size:64px;font-weight:900;color:white;letter-spacing:-0.05em;line-height:1;margin-bottom:12px;">403
        </div>
        <div
            style="font-size:32px;font-weight:800;color:rgba(255,255,255,0.95);letter-spacing:-0.04em;line-height:1.2;margin-bottom:14px;">
            Akses Tidak<br />Diizinkan.</div>
        <p style="font-size:14px;color:rgba(255,255,255,0.7);line-height:1.6;">Maaf, Anda tidak memiliki izin untuk
            mengakses halaman tersebut.</p>
    </div>
@endsection

@section('content')
    <div style="text-align:center;margin-bottom:32px;">
        <div
            style="width:80px;height:80px;background:#fffbeb;color:#f59e0b;border-radius:24px;display:flex;align-items:center;justify-content:center;margin:0 auto 24px;box-shadow:0 10px 15px -3px rgba(245, 158, 11, 0.1);">
            <svg width="40" height="40" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
            </svg>
        </div>
        <h1 style="font-size:26px;font-weight:800;color:var(--text);letter-spacing:-0.04em;margin-bottom:8px;">Akses
            Ditolak!</h1>
        <p style="font-size:15px;color:var(--muted);line-height:1.6;margin-bottom:32px;">Halaman yang Anda tuju dilarang
            untuk diakses. Pastikan Anda memiliki kredensial yang tepat untuk membukanya.</p>

        <a href="{{ url('/') }}" class="btn btn-primary btn-lg" style="width:100%;justify-content:center;gap:10px;">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Beranda
        </a>
    </div>
@endsection