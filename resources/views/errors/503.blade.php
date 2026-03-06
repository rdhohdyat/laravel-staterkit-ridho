@extends('layouts.auth')

@section('title', '503 Layanan Tidak Tersedia')

@section('brand_content')
    <div style="position:relative;z-index:1;">
        <div style="font-size:64px;font-weight:900;color:white;letter-spacing:-0.05em;line-height:1;margin-bottom:12px;">503
        </div>
        <div
            style="font-size:32px;font-weight:800;color:rgba(255,255,255,0.95);letter-spacing:-0.04em;line-height:1.2;margin-bottom:14px;">
            Layanan Tidak<br />Tersedia.</div>
        <p style="font-size:14px;color:rgba(255,255,255,0.7);line-height:1.6;">Situs kami sedang dalam perbaikan berkala
            atau terlalu sibuk saat ini.</p>
    </div>
@endsection

@section('content')
    <div style="text-align:center;margin-bottom:32px;">
        <div
            style="width:80px;height:80px;background:#eff6ff;color:#3b82f6;border-radius:24px;display:flex;align-items:center;justify-content:center;margin:0 auto 24px;box-shadow:0 10px 15px -3px rgba(59, 130, 246, 0.1);">
            <svg width="40" height="40" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
        </div>
        <h1 style="font-size:26px;font-weight:800;color:var(--text);letter-spacing:-0.04em;margin-bottom:8px;">Sedang Dalam
            Perbaikan</h1>
        <p style="font-size:15px;color:var(--muted);line-height:1.6;margin-bottom:32px;">Kami sedang melakukan sedikit
            pembaruan *maintenance* pada sistem. Silakan muat ulang halaman ini dalam beberapa menit.</p>

        <script>
            function reloadPage() {
                window.location.reload();
            }
        </script>

        <button onclick="reloadPage()" class="btn btn-primary btn-lg" style="width:100%;justify-content:center;gap:10px;">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
            Muat Ulang Halaman
        </button>
    </div>
@endsection