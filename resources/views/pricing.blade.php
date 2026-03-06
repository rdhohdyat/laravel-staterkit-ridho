@extends('layouts.app')

@section('page_title', 'Harga')

@section('content')
    <div style="margin-bottom:24px;text-align:center;">
        <h1 style="font-size:22px;font-weight:800;letter-spacing:-0.03em;">Pilih Paket Anda</h1>
        <p style="color:var(--muted);font-size:14px;margin-top:4px;">Harga sederhana dan transparan untuk setiap tim.</p>
    </div>

    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;max-width:900px;margin:0 auto;">
        <div class="pricing-card">
            <div style="font-size:12px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.06em;margin-bottom:10px;">Pemula</div>
            <div style="font-size:34px;font-weight:800;color:var(--text);letter-spacing:-0.04em;">Gratis</div>
            <p style="font-size:13px;color:var(--muted);margin:8px 0 20px;">Sempurna untuk proyek sampingan.</p>
            <div style="height:1px;background:var(--border);margin-bottom:18px;"></div>
            <div style="display:flex;flex-direction:column;gap:10px;margin-bottom:24px;">
                <div style="display:flex;align-items:center;gap:8px;font-size:13px;"><svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="#22c55e" stroke-width="2.5"><path d="M20 7l-8 8-4-4"/></svg>3 Proyek</div>
                <div style="display:flex;align-items:center;gap:8px;font-size:13px;"><svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="#22c55e" stroke-width="2.5"><path d="M20 7l-8 8-4-4"/></svg>Penyimpanan 5GB</div>
                <div style="display:flex;align-items:center;gap:8px;font-size:13px;color:var(--muted-light);"><svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="#cbd5e1" stroke-width="2.5"><path d="M18 6L6 18M6 6l12 12"/></svg>Analitik</div>
                <div style="display:flex;align-items:center;gap:8px;font-size:13px;color:var(--muted-light);"><svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="#cbd5e1" stroke-width="2.5"><path d="M18 6L6 18M6 6l12 12"/></svg>Dukungan Prioritas</div>
            </div>
            <button class="btn btn-secondary" style="width:100%;justify-content:center;">Mulai Gratis</button>
        </div>
        <div class="pricing-card featured">
            <div style="position:absolute;top:-12px;left:50%;transform:translateX(-50%);background:var(--brand);color:white;font-size:11px;font-weight:700;padding:4px 14px;border-radius:999px;white-space:nowrap;">PALING POPULER</div>
            <div style="font-size:12px;font-weight:700;color:var(--brand);text-transform:uppercase;letter-spacing:0.06em;margin-bottom:10px;">Pro</div>
            <div style="display:flex;align-items:flex-end;gap:4px;"><span style="font-size:34px;font-weight:800;color:var(--text);letter-spacing:-0.04em;">$29</span><span style="font-size:14px;color:var(--muted);margin-bottom:8px;">/bln</span></div>
            <p style="font-size:13px;color:var(--muted);margin:8px 0 20px;">Untuk bisnis yang berkembang.</p>
            <div style="height:1px;background:#a7f3d0;margin-bottom:18px;"></div>
            <div style="display:flex;flex-direction:column;gap:10px;margin-bottom:24px;">
                <div style="display:flex;align-items:center;gap:8px;font-size:13px;"><svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="#22c55e" stroke-width="2.5"><path d="M20 7l-8 8-4-4"/></svg>Proyek Tanpa Batas</div>
                <div style="display:flex;align-items:center;gap:8px;font-size:13px;"><svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="#22c55e" stroke-width="2.5"><path d="M20 7l-8 8-4-4"/></svg>Penyimpanan 50GB</div>
                <div style="display:flex;align-items:center;gap:8px;font-size:13px;"><svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="#22c55e" stroke-width="2.5"><path d="M20 7l-8 8-4-4"/></svg>Analitik Lanjutan</div>
                <div style="display:flex;align-items:center;gap:8px;font-size:13px;color:var(--muted-light);"><svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="#cbd5e1" stroke-width="2.5"><path d="M18 6L6 18M6 6l12 12"/></svg>Dukungan Prioritas</div>
            </div>
            <button class="btn btn-primary" style="width:100%;justify-content:center;">Mulai Sekarang</button>
        </div>
        <div class="pricing-card">
            <div style="font-size:12px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.06em;margin-bottom:10px;">Enterprise</div>
            <div style="display:flex;align-items:flex-end;gap:4px;"><span style="font-size:34px;font-weight:800;color:var(--text);letter-spacing:-0.04em;">$99</span><span style="font-size:14px;color:var(--muted);margin-bottom:8px;">/bln</span></div>
            <p style="font-size:13px;color:var(--muted);margin:8px 0 20px;">Untuk organisasi besar.</p>
            <div style="height:1px;background:var(--border);margin-bottom:18px;"></div>
            <div style="display:flex;flex-direction:column;gap:10px;margin-bottom:24px;">
                <div style="display:flex;align-items:center;gap:8px;font-size:13px;"><svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="#22c55e" stroke-width="2.5"><path d="M20 7l-8 8-4-4"/></svg>Semuanya Tanpa Batas</div>
                <div style="display:flex;align-items:center;gap:8px;font-size:13px;"><svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="#22c55e" stroke-width="2.5"><path d="M20 7l-8 8-4-4"/></svg>Penyimpanan 1TB</div>
                <div style="display:flex;align-items:center;gap:8px;font-size:13px;"><svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="#22c55e" stroke-width="2.5"><path d="M20 7l-8 8-4-4"/></svg>Analitik Kustom</div>
                <div style="display:flex;align-items:center;gap:8px;font-size:13px;"><svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="#22c55e" stroke-width="2.5"><path d="M20 7l-8 8-4-4"/></svg>Dukungan Prioritas 24/7</div>
            </div>
            <button class="btn btn-secondary" style="width:100%;justify-content:center;">Hubungi Penjualan</button>
        </div>
    </div>
@endsection
