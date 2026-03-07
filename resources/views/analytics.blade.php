@extends('layouts.app')

@section('title', 'Analitik — NexaDash')

@section('page_title', 'Analitik')

@section('content')
<div style="margin-bottom:24px;"><h1 style="font-size:22px;font-weight:800;letter-spacing:-0.03em;">Analitik</h1><p style="color:var(--muted);font-size:14px;margin-top:4px;">Wawasan dan metrik performa.</p></div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
      <div class="card" style="padding:22px;">
        <div style="font-size:15px;font-weight:700;margin-bottom:18px;">Sumber Lalu Lintas</div>
        <div style="display:flex;flex-direction:column;gap:14px;">
          <div><div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:6px;"><span style="color:var(--muted);">Pencarian Organik</span><span style="font-weight:700;">42%</span></div><div class="progress"><div class="progress-bar" style="width:42%;background:linear-gradient(90deg,var(--brand),var(--brand-mid));"></div></div></div>
          <div><div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:6px;"><span style="color:var(--muted);">Langsung</span><span style="font-weight:700;">28%</span></div><div class="progress"><div class="progress-bar" style="width:28%;background:linear-gradient(90deg,var(--brand-hover),var(--brand));"></div></div></div>
          <div><div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:6px;"><span style="color:var(--muted);">Media Sosial</span><span style="font-weight:700;">18%</span></div><div class="progress"><div class="progress-bar" style="width:18%;background:linear-gradient(90deg,#22c55e,#4ade80);"></div></div></div>
          <div><div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:6px;"><span style="color:var(--muted);">Referal</span><span style="font-weight:700;">12%</span></div><div class="progress"><div class="progress-bar" style="width:12%;background:linear-gradient(90deg,#f97316,#fb923c);"></div></div></div>
        </div>
      </div>
      <div class="card" style="padding:22px;">
        <div style="font-size:15px;font-weight:700;margin-bottom:18px;">Halaman Teratas</div>
        <div style="display:flex;flex-direction:column;gap:0;">
          <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 0;border-bottom:1px solid var(--border);"><span style="font-size:13px;font-family:'Fira Mono';color:var(--muted);">/home</span><div style="display:flex;align-items:center;gap:8px;"><span style="font-size:13px;font-weight:700;">12,421</span><span class="badge badge-green">+5.2%</span></div></div>
          <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 0;border-bottom:1px solid var(--border);"><span style="font-size:13px;font-family:'Fira Mono';color:var(--muted);">/products</span><div style="display:flex;align-items:center;gap:8px;"><span style="font-size:13px;font-weight:700;">8,103</span><span class="badge badge-green">+2.1%</span></div></div>
          <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 0;border-bottom:1px solid var(--border);"><span style="font-size:13px;font-family:'Fira Mono';color:var(--muted);">/pricing</span><div style="display:flex;align-items:center;gap:8px;"><span style="font-size:13px;font-weight:700;">5,822</span><span class="badge badge-red">-1.3%</span></div></div>
          <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 0;"><span style="font-size:13px;font-family:'Fira Mono';color:var(--muted);">/blog</span><div style="display:flex;align-items:center;gap:8px;"><span style="font-size:13px;font-weight:700;">3,401</span><span class="badge badge-green">+9.7%</span></div></div>
        </div>
      </div>
    </div>

    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-top:16px;">
      <div class="card" style="padding:20px;text-align:center;"><div style="font-size:28px;font-weight:800;color:var(--text);">48.2K</div><div style="font-size:13px;color:var(--muted);margin-top:4px;">Tayangan Halaman</div><span class="badge badge-green" style="margin-top:8px;"><span class="badge-dot" style="background:#16a34a;"></span>+14.3%</span></div>
      <div class="card" style="padding:20px;text-align:center;"><div style="font-size:28px;font-weight:800;color:var(--text);">3m 42s</div><div style="font-size:13px;color:var(--muted);margin-top:4px;">Rata-rata Sesi</div><span class="badge badge-green" style="margin-top:8px;"><span class="badge-dot" style="background:#16a34a;"></span>+6.1%</span></div>
      <div class="card" style="padding:20px;text-align:center;"><div style="font-size:28px;font-weight:800;color:var(--text);">38.4%</div><div style="font-size:13px;color:var(--muted);margin-top:4px;">Rasio Pantulan</div><span class="badge badge-red" style="margin-top:8px;"><span class="badge-dot" style="background:#e11d48;"></span>-2.5%</span></div>
      <div class="card" style="padding:20px;text-align:center;"><div style="font-size:28px;font-weight:800;color:var(--text);">6,821</div><div style="font-size:13px;color:var(--muted);margin-top:4px;">Konversi</div><span class="badge badge-green" style="margin-top:8px;"><span class="badge-dot" style="background:#16a34a;"></span>+22.8%</span></div>
    </div>
@endsection
