@extends('layouts.app')

@section('title', 'Pesanan — NexaDash')

@section('page_title', 'Pesanan')

@section('content')
<div style="margin-bottom:24px;"><h1 style="font-size:22px;font-weight:800;letter-spacing:-0.03em;">Pesanan</h1><p style="color:var(--muted);font-size:14px;margin-top:4px;">Lacak dan kelola semua pesanan.</p></div>
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:20px;">
      <div class="card" style="padding:20px;display:flex;align-items:center;gap:14px;"><div class="stat-icon" style="background:#f0fdf4;"><svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#22c55e" stroke-width="2"><path d="M20 7l-8 8-4-4"/></svg></div><div><div style="font-size:22px;font-weight:800;">842</div><div style="font-size:13px;color:var(--muted);">Selesai</div></div></div>
      <div class="card" style="padding:20px;display:flex;align-items:center;gap:14px;"><div class="stat-icon" style="background:#fff7ed;"><svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#f97316" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div><div><div style="font-size:22px;font-weight:800;">127</div><div style="font-size:13px;color:var(--muted);">Menunggu</div></div></div>
      <div class="card" style="padding:20px;display:flex;align-items:center;gap:14px;"><div class="stat-icon" style="background:#fff1f2;"><svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#e11d48" stroke-width="2"><path d="M18 6L6 18M6 6l12 12"/></svg></div><div><div style="font-size:22px;font-weight:800;">24</div><div style="font-size:13px;color:var(--muted);">Dibatalkan</div></div></div>
    </div>
    <div class="card" style="overflow:hidden;">
      <div style="padding:16px 20px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;"><span style="font-weight:700;">Pesanan Terbaru</span><button class="btn btn-sm btn-secondary">Lihat Semua</button></div>
      <table style="width:100%;border-collapse:collapse;">
        <thead><tr style="background:#f9fafb;border-bottom:1px solid var(--border);"><th style="text-align:left;padding:10px 20px;font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.06em;">ID Pesanan</th><th style="text-align:left;padding:10px 20px;font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.06em;">Pelanggan</th><th style="text-align:left;padding:10px 20px;font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.06em;">Jumlah</th><th style="text-align:left;padding:10px 20px;font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.06em;">Status</th><th style="text-align:left;padding:10px 20px;font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.06em;">Tanggal</th></tr></thead>
        <tbody>
          <tr class="tbl-row" style="border-bottom:1px solid var(--border);"><td style="padding:13px 20px;font-size:13px;font-family:'Fira Mono';color:var(--brand);">#1042</td><td style="padding:13px 20px;font-size:13px;">John Doe</td><td style="padding:13px 20px;font-size:13px;font-weight:700;">$284.00</td><td style="padding:13px 20px;"><span class="badge badge-green">Selesai</span></td><td style="padding:13px 20px;font-size:13px;color:var(--muted);">Jul 6, 2025</td></tr>
          <tr class="tbl-row" style="border-bottom:1px solid var(--border);"><td style="padding:13px 20px;font-size:13px;font-family:'Fira Mono';color:var(--brand);">#1041</td><td style="padding:13px 20px;font-size:13px;">Sarah Anderson</td><td style="padding:13px 20px;font-size:13px;font-weight:700;">$120.50</td><td style="padding:13px 20px;"><span class="badge badge-orange">Menunggu</span></td><td style="padding:13px 20px;font-size:13px;color:var(--muted);">Jul 5, 2025</td></tr>
          <tr class="tbl-row" style="border-bottom:1px solid var(--border);"><td style="padding:13px 20px;font-size:13px;font-family:'Fira Mono';color:var(--brand);">#1040</td><td style="padding:13px 20px;font-size:13px;">Mike Kumar</td><td style="padding:13px 20px;font-size:13px;font-weight:700;">$59.99</td><td style="padding:13px 20px;"><span class="badge badge-red">Dibatalkan</span></td><td style="padding:13px 20px;font-size:13px;color:var(--muted);">Jul 4, 2025</td></tr>
          <tr class="tbl-row"><td style="padding:13px 20px;font-size:13px;font-family:'Fira Mono';color:var(--brand);">#1039</td><td style="padding:13px 20px;font-size:13px;">Alex Lee</td><td style="padding:13px 20px;font-size:13px;font-weight:700;">$499.00</td><td style="padding:13px 20px;"><span class="badge badge-green">Selesai</span></td><td style="padding:13px 20px;font-size:13px;color:var(--muted);">Jul 3, 2025</td></tr>
        </tbody>
      </table>
    </div>
@endsection
