@extends('layouts.app')

@section('title', 'Dashboard — NexaDash')

@push('styles')
<style>
  .dashboard-grid-1 { display: grid; grid-template-columns: 1fr 320px; }
  .dashboard-grid-2 { display: grid; grid-template-columns: 1fr 1.6fr; }
  @media (max-width: 992px) {
    .dashboard-grid-1, .dashboard-grid-2 { grid-template-columns: 1fr; }
  }
</style>
@endpush

@section('page_title', 'Dashboard')

@section('content')
@php
    $hour = date('H');
    if ($hour >= 5 && $hour < 12) {
        $greeting = 'Selamat pagi';
    } elseif ($hour >= 12 && $hour < 15) {
        $greeting = 'Selamat siang';
    } elseif ($hour >= 15 && $hour < 18) {
        $greeting = 'Selamat sore';
    } else {
        $greeting = 'Selamat malam';
    }
@endphp

<div class="anim" style="margin-bottom:24px;">
    <h1 style="font-size:22px;font-weight:800;color:var(--text);letter-spacing:-0.03em;">{{ $greeting }}, {{ explode(' ', auth()->user()->name)[0] }} 👋</h1>
    <p style="color:var(--muted);font-size:14px;margin-top:4px;">Berikut adalah apa yang terjadi dengan platform Anda hari ini.</p>
</div>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;margin-bottom:20px;">
      <div class="card anim anim-1" style="padding:20px;">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:16px;">
          <div class="stat-icon" style="background:var(--brand-light);"><svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="var(--brand)" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg></div>
          <span class="badge badge-green"><span class="badge-dot" style="background:#16a34a;"></span>+12.5%</span>
        </div>
        <div style="font-size:26px;font-weight:800;color:var(--text);letter-spacing:-0.04em;">24,521</div>
        <div style="font-size:13px;color:var(--muted);margin-top:2px;">Total Pengguna</div>
        <div class="progress" style="margin-top:12px;"><div class="progress-bar" style="width:72%;background:linear-gradient(90deg,var(--brand),var(--brand-mid));"></div></div>
      </div>
      <div class="card anim anim-2" style="padding:20px;">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:16px;">
          <div class="stat-icon" style="background:var(--brand-light);"><svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="var(--brand-hover)" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg></div>
          <span class="badge badge-green"><span class="badge-dot" style="background:#16a34a;"></span>+8.2%</span>
        </div>
        <div style="font-size:26px;font-weight:800;color:var(--text);letter-spacing:-0.04em;">$48,290</div>
        <div style="font-size:13px;color:var(--muted);margin-top:2px;">Pendapatan Bulanan</div>
        <div class="progress" style="margin-top:12px;"><div class="progress-bar" style="width:58%;background:linear-gradient(90deg,var(--brand-hover),var(--brand));"></div></div>
      </div>
      <div class="card anim anim-3" style="padding:20px;">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:16px;">
          <div class="stat-icon" style="background:var(--brand-light);"><svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="var(--brand-mid)" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg></div>
          <span class="badge badge-red"><span class="badge-dot" style="background:#e11d48;"></span>-2.1%</span>
        </div>
        <div style="font-size:26px;font-weight:800;color:var(--text);letter-spacing:-0.04em;">1,893</div>
        <div style="font-size:13px;color:var(--muted);margin-top:2px;">Total Pesanan</div>
        <div class="progress" style="margin-top:12px;"><div class="progress-bar" style="width:45%;background:linear-gradient(90deg,var(--brand-mid),#34d399);"></div></div>
      </div>
      <div class="card anim anim-4" style="padding:20px;">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:16px;">
          <div class="stat-icon" style="background:var(--brand-light);"><svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="var(--brand)" stroke-width="2"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg></div>
          <span class="badge badge-green"><span class="badge-dot" style="background:#16a34a;"></span>+4.7%</span>
        </div>
        <div style="font-size:26px;font-weight:800;color:var(--text);letter-spacing:-0.04em;">99.9%</div>
        <div style="font-size:13px;color:var(--muted);margin-top:2px;">Waktu Aktif</div>
        <div class="progress" style="margin-top:12px;"><div class="progress-bar" style="width:99%;background:linear-gradient(90deg,var(--brand),#6ee7b7);"></div></div>
      </div>
    </div>

    <!-- Chart + Activity -->
    <div class="dashboard-grid-1" style="gap:16px;margin-bottom:20px;">
      <div class="card anim anim-2" style="padding:22px;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:22px;flex-wrap:wrap;gap:10px;">
          <div><div style="font-size:15px;font-weight:700;">Ikhtisar Pendapatan</div><div style="font-size:12px;color:var(--muted);margin-top:2px;">7 bulan terakhir</div></div>
          <select class="form-input" style="width:auto;padding:7px 12px;font-size:12px;"><option>Bulanan</option><option>Mingguan</option></select>
        </div>
        <div id="revenueChart"></div>
      </div>
      <div class="card anim anim-3" style="padding:22px;">
        <div style="font-size:15px;font-weight:700;margin-bottom:18px;">Aktivitas Terbaru</div>
        <div style="display:flex;flex-direction:column;gap:14px;">
          <div style="display:flex;gap:10px;align-items:flex-start;"><div class="avatar" style="width:32px;height:32px;background:var(--brand-light);color:var(--brand);font-size:11px;">SA</div><div><p style="font-size:13px;color:var(--text);font-weight:500;">Sarah bergabung dengan platform</p><p style="font-size:11px;color:var(--muted-light);margin-top:2px;">2 menit yang lalu</p></div></div>
          <div style="display:flex;gap:10px;align-items:flex-start;"><div style="width:32px;height:32px;border-radius:50%;background:var(--brand-light);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="#22c55e" stroke-width="2.5"><path d="M20 7l-8 8-4-4"/></svg></div><div><p style="font-size:13px;color:var(--text);font-weight:500;">Pesanan #1042 selesai</p><p style="font-size:11px;color:var(--muted-light);margin-top:2px;">18 menit yang lalu</p></div></div>
          <div style="display:flex;gap:10px;align-items:flex-start;"><div class="avatar" style="width:32px;height:32px;background:#fff7ed;color:#f97316;font-size:11px;">MK</div><div><p style="font-size:13px;color:var(--text);font-weight:500;">Mike memperbarui profilnya</p><p style="font-size:11px;color:var(--muted-light);margin-top:2px;">1 jam yang lalu</p></div></div>
          <div style="display:flex;gap:10px;align-items:flex-start;"><div style="width:32px;height:32px;border-radius:50%;background:#fff1f2;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="#e11d48" stroke-width="2.5"><path d="M18 6L6 18M6 6l12 12"/></svg></div><div><p style="font-size:13px;color:var(--text);font-weight:500;">Pembayaran #893 gagal</p><p style="font-size:11px;color:var(--muted-light);margin-top:2px;">3 jam yang lalu</p></div></div>
          <div style="display:flex;gap:10px;align-items:flex-start;"><div class="avatar" style="width:32px;height:32px;background:var(--brand-light);color:var(--brand);font-size:11px;">AL</div><div><p style="font-size:13px;color:var(--text);font-weight:500;">Alex upgrade ke Pro</p><p style="font-size:11px;color:var(--muted-light);margin-top:2px;">5 jam yang lalu</p></div></div>
        </div>
      </div>
    </div>

    <!-- ═══ NEW CHARTS ROW ═══ -->
    <div class="dashboard-grid-2" style="gap:16px;margin-bottom:20px;">

      <!-- Donut Chart: Traffic Sources -->
      <div class="card anim anim-3" style="padding:22px;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:4px;">
          <div>
            <div style="font-size:15px;font-weight:700;">Sumber Lalu Lintas</div>
            <div style="font-size:12px;color:var(--muted);margin-top:2px;">Rincian asal pengunjung</div>
          </div>
        </div>
        <div id="donutChart"></div>
        <!-- Legend -->
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-top:4px;">
          <div style="display:flex;align-items:center;gap:7px;"><span style="width:10px;height:10px;border-radius:50%;background:var(--brand);flex-shrink:0;"></span><span style="font-size:12px;color:var(--muted);">Organik</span><span style="font-size:12px;font-weight:700;color:var(--text);margin-left:auto;">42%</span></div>
          <div style="display:flex;align-items:center;gap:7px;"><span style="width:10px;height:10px;border-radius:50%;background:var(--brand-mid);flex-shrink:0;"></span><span style="font-size:12px;color:var(--muted);">Langsung</span><span style="font-size:12px;font-weight:700;color:var(--text);margin-left:auto;">28%</span></div>
          <div style="display:flex;align-items:center;gap:7px;"><span style="width:10px;height:10px;border-radius:50%;background:#34d399;flex-shrink:0;"></span><span style="font-size:12px;color:var(--muted);">Referal</span><span style="font-size:12px;font-weight:700;color:var(--text);margin-left:auto;">18%</span></div>
          <div style="display:flex;align-items:center;gap:7px;"><span style="width:10px;height:10px;border-radius:50%;background:#6ee7b7;flex-shrink:0;"></span><span style="font-size:12px;color:var(--muted);">Sosial</span><span style="font-size:12px;font-weight:700;color:var(--text);margin-left:auto;">12%</span></div>
        </div>
      </div>

      <!-- Line Chart: User Growth -->
      <div class="card anim anim-4" style="padding:22px;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:22px;flex-wrap:wrap;gap:10px;">
          <div>
            <div style="font-size:15px;font-weight:700;">Pertumbuhan Pengguna</div>
            <div style="font-size:12px;color:var(--muted);margin-top:2px;">Pengguna baru & kembali, 12 bulan terakhir</div>
          </div>
          <div style="display:flex;gap:14px;">
            <div style="display:flex;align-items:center;gap:5px;"><span style="width:10px;height:3px;border-radius:2px;background:var(--brand);display:inline-block;"></span><span style="font-size:11px;color:var(--muted);">Baru</span></div>
            <div style="display:flex;align-items:center;gap:5px;"><span style="width:10px;height:3px;border-radius:2px;background:var(--brand-mid);display:inline-block;opacity:0.5;"></span><span style="font-size:11px;color:var(--muted);">Lama</span></div>
          </div>
        </div>
        <div id="lineChart"></div>
      </div>
    </div>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function() {

    new ApexCharts(document.querySelector("#revenueChart"), {
      chart: { type: 'bar', height: 180, toolbar: { show: false }, fontFamily: 'Fira Sans, sans-serif', background: 'transparent' },
      series: [{ name: 'Pendapatan', data: [4200, 5800, 4800, 7200, 5600, 6800, 8400] }],
      xaxis: { categories: ['Jan','Feb','Mar','Apr','May','Jun','Jul'], labels: { style: { colors: 'var(--muted-light)', fontSize: '11px' } }, axisBorder: { show: false }, axisTicks: { show: false } },
      yaxis: { labels: { style: { colors: 'var(--muted-light)', fontSize: '11px' }, formatter: (v) => '$' + (v/1000).toFixed(0) + 'k' } },
      colors: ['var(--brand)'],
      plotOptions: { bar: { borderRadius: 8, columnWidth: '45%' } },
      dataLabels: { enabled: false },
      grid: { borderColor: 'var(--border)', strokeDashArray: 4 },
      tooltip: { theme: 'dark', y: { formatter: (v) => '$' + v.toLocaleString() } }
    }).render();

    new ApexCharts(document.querySelector("#donutChart"), {
      chart: { type: 'donut', height: 220, fontFamily: 'Fira Sans, sans-serif', background: 'transparent' },
      series: [42, 28, 18, 12],
      labels: ['Organik', 'Langsung', 'Referal', 'Sosial'],
      colors: ['var(--brand)', 'var(--brand-mid)', '#34d399', '#6ee7b7'],
      plotOptions: {
        pie: {
          donut: {
            size: '68%',
            labels: {
              show: true,
              total: {
                show: true,
                label: 'Total Kunjungan',
                fontSize: '11px',
                color: 'var(--muted-light)',
                formatter: () => '84.2K'
              },
              value: { fontSize: '22px', fontWeight: 800, color: 'var(--text)' }
            }
          }
        }
      },
      dataLabels: { enabled: false },
      legend: { show: false },
      stroke: { width: 0 },
      tooltip: { theme: 'dark', y: { formatter: (v) => v + '%' } }
    }).render();

    new ApexCharts(document.querySelector("#lineChart"), {
      chart: {
        type: 'area', height: 200, toolbar: { show: false },
        fontFamily: 'Fira Sans, sans-serif', background: 'transparent',
        animations: { enabled: true, easing: 'easeinout', speed: 600 }
      },
      series: [
        { name: 'Pengguna Baru',   data: [820, 932, 1100, 890, 1250, 1480, 1320, 1650, 1900, 1720, 2100, 2350] },
        { name: 'Pengguna Lama',   data: [420, 510, 620, 580, 740, 860, 810, 950, 1020, 980, 1150, 1280] }
      ],
      xaxis: {
        categories: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
        labels: { style: { colors: 'var(--muted-light)', fontSize: '11px' } },
        axisBorder: { show: false }, axisTicks: { show: false }
      },
      yaxis: { labels: { style: { colors: 'var(--muted-light)', fontSize: '11px' } } },
      colors: ['var(--brand)', 'var(--brand-mid)'],
      fill: {
        type: 'gradient',
        gradient: {
          shadeIntensity: 1, opacityFrom: 0.3, opacityTo: 0.02,
          stops: [0, 100]
        }
      },
      stroke: { curve: 'smooth', width: [2.5, 2], dashArray: [0, 4] },
      dataLabels: { enabled: false },
      grid: { borderColor: 'var(--border)', strokeDashArray: 4, padding: { left: 0, right: 0 } },
      tooltip: { theme: 'dark', shared: true, intersect: false },
      markers: { size: 0, hover: { size: 5 } }
    }).render();

  });
</script>
@endpush
