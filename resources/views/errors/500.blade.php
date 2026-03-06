@extends('layouts.auth')

@section('title', '500 Kesalahan Server')

@section('brand_content')
    <div style="position:relative;z-index:1;">
        <div style="font-size:64px;font-weight:900;color:white;letter-spacing:-0.05em;line-height:1;margin-bottom:12px;">500
        </div>
        <div
            style="font-size:32px;font-weight:800;color:rgba(255,255,255,0.95);letter-spacing:-0.04em;line-height:1.2;margin-bottom:14px;">
            Internal Server<br />Error.</div>
        <p style="font-size:14px;color:rgba(255,255,255,0.7);line-height:1.6;">Maaf, terjadi kesalahan pada server kami saat
            mencoba memproses permintaan Anda.</p>
    </div>
@endsection

@section('content')
    <div style="text-align:center;margin-bottom:32px;">
        <div
            style="width:80px;height:80px;background:#fef2f2;color:#ef4444;border-radius:24px;display:flex;align-items:center;justify-content:center;margin:0 auto 24px;box-shadow:0 10px 15px -3px rgba(239, 68, 68, 0.1);">
            <svg width="40" height="40" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
        </div>
        <h1 style="font-size:26px;font-weight:800;color:var(--text);letter-spacing:-0.04em;margin-bottom:8px;">Terjadi
            Kesalahan Server</h1>
        <p style="font-size:15px;color:var(--muted);line-height:1.6;margin-bottom:32px;">Tim kami telah mencatat masalah ini
            dan sedang berusaha memperbaikinya secepat mungkin.</p>

        <a href="{{ url('/') }}" class="btn btn-primary btn-lg" style="width:100%;justify-content:center;gap:10px;">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Beranda
        </a>
    </div>
@endsection