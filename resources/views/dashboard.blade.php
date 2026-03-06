@extends('layouts.app')

@section('title', 'Dashboard — NexaDash')

@section('page_title', 'Dashboard')

@section('content')
<div class="anim" style="margin-bottom:24px;">
      <h1 style="font-size:22px;font-weight:800;color:var(--text);letter-spacing:-0.03em;">Selamat pagi, Ridho 👋</h1>
      <p style="color:var(--muted);font-size:14px;margin-top:4px;">Berikut adalah apa yang terjadi dengan platform Anda hari ini.</p>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;margin-bottom:20px;">
      <div class="card anim anim-1" style="padding:20px;">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:16px;">
          <div class="stat-icon" style="background:#ecfdf5;"><svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#059669" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg></div>
          <span class="badge badge-green"><span class="badge-dot" style="background:#16a34a;"></span>+12.5%</span>
        </div>
        <div style="font-size:26px;font-weight:800;color:var(--text);letter-spacing:-0.04em;">24,521</div>
        <div style="font-size:13px;color:var(--muted);margin-top:2px;">Total Pengguna</div>
        <div class="progress" style="margin-top:12px;"><div class="progress-bar" style="width:72%;background:linear-gradient(90deg,#059669,#10b981);"></div></div>
      </div>
      <div class="card anim anim-2" style="padding:20px;">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:16px;">
          <div class="stat-icon" style="background:#ecfdf5;"><svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#047857" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg></div>
          <span class="badge badge-green"><span class="badge-dot" style="background:#16a34a;"></span>+8.2%</span>
        </div>
        <div style="font-size:26px;font-weight:800;color:var(--text);letter-spacing:-0.04em;">$48,290</div>
        <div style="font-size:13px;color:var(--muted);margin-top:2px;">Pendapatan Bulanan</div>
        <div class="progress" style="margin-top:12px;"><div class="progress-bar" style="width:58%;background:linear-gradient(90deg,#047857,#059669);"></div></div>
      </div>
      <div class="card anim anim-3" style="padding:20px;">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:16px;">
          <div class="stat-icon" style="background:#ecfdf5;"><svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#10b981" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg></div>
          <span class="badge badge-red"><span class="badge-dot" style="background:#e11d48;"></span>-2.1%</span>
        </div>
        <div style="font-size:26px;font-weight:800;color:var(--text);letter-spacing:-0.04em;">1,893</div>
        <div style="font-size:13px;color:var(--muted);margin-top:2px;">Total Pesanan</div>
        <div class="progress" style="margin-top:12px;"><div class="progress-bar" style="width:45%;background:linear-gradient(90deg,#10b981,#34d399);"></div></div>
      </div>
      <div class="card anim anim-4" style="padding:20px;">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:16px;">
          <div class="stat-icon" style="background:#ecfdf5;"><svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#059669" stroke-width="2"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg></div>
          <span class="badge badge-green"><span class="badge-dot" style="background:#16a34a;"></span>+4.7%</span>
        </div>
        <div style="font-size:26px;font-weight:800;color:var(--text);letter-spacing:-0.04em;">99.9%</div>
        <div style="font-size:13px;color:var(--muted);margin-top:2px;">Waktu Aktif</div>
        <div class="progress" style="margin-top:12px;"><div class="progress-bar" style="width:99%;background:linear-gradient(90deg,#059669,#6ee7b7);"></div></div>
      </div>
    </div>

    <!-- Chart + Activity -->
    <div style="display:grid;grid-template-columns:1fr 320px;gap:16px;margin-bottom:20px;">
      <div class="card anim anim-2" style="padding:22px;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:22px;">
          <div><div style="font-size:15px;font-weight:700;">Ikhtisar Pendapatan</div><div style="font-size:12px;color:var(--muted);margin-top:2px;">7 bulan terakhir</div></div>
          <select class="form-input" style="width:auto;padding:7px 12px;font-size:12px;background:white;"><option>Bulanan</option><option>Mingguan</option></select>
        </div>
        <div id="revenueChart"></div>
      </div>
      <div class="card anim anim-3" style="padding:22px;">
        <div style="font-size:15px;font-weight:700;margin-bottom:18px;">Aktivitas Terbaru</div>
        <div style="display:flex;flex-direction:column;gap:14px;">
          <div style="display:flex;gap:10px;align-items:flex-start;"><div class="avatar" style="width:32px;height:32px;background:#ecfdf5;color:#059669;font-size:11px;">SA</div><div><p style="font-size:13px;color:var(--text);font-weight:500;">Sarah bergabung dengan platform</p><p style="font-size:11px;color:var(--muted-light);margin-top:2px;">2 menit yang lalu</p></div></div>
          <div style="display:flex;gap:10px;align-items:flex-start;"><div style="width:32px;height:32px;border-radius:50%;background:#f0fdf4;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="#22c55e" stroke-width="2.5"><path d="M20 7l-8 8-4-4"/></svg></div><div><p style="font-size:13px;color:var(--text);font-weight:500;">Pesanan #1042 selesai</p><p style="font-size:11px;color:var(--muted-light);margin-top:2px;">18 menit yang lalu</p></div></div>
          <div style="display:flex;gap:10px;align-items:flex-start;"><div class="avatar" style="width:32px;height:32px;background:#fff7ed;color:#f97316;font-size:11px;">MK</div><div><p style="font-size:13px;color:var(--text);font-weight:500;">Mike memperbarui profilnya</p><p style="font-size:11px;color:var(--muted-light);margin-top:2px;">1 jam yang lalu</p></div></div>
          <div style="display:flex;gap:10px;align-items:flex-start;"><div style="width:32px;height:32px;border-radius:50%;background:#fff1f2;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="#e11d48" stroke-width="2.5"><path d="M18 6L6 18M6 6l12 12"/></svg></div><div><p style="font-size:13px;color:var(--text);font-weight:500;">Pembayaran #893 gagal</p><p style="font-size:11px;color:var(--muted-light);margin-top:2px;">3 jam yang lalu</p></div></div>
          <div style="display:flex;gap:10px;align-items:flex-start;"><div class="avatar" style="width:32px;height:32px;background:var(--brand-light);color:var(--brand);font-size:11px;">AL</div><div><p style="font-size:13px;color:var(--text);font-weight:500;">Alex upgrade ke Pro</p><p style="font-size:11px;color:var(--muted-light);margin-top:2px;">5 jam yang lalu</p></div></div>
        </div>
      </div>
    </div>

    <!-- â•â•â•â•â•â•â•â•â•â• NEW CHARTS ROW â•â•â•â•â•â•â•â•â•â• -->
    <div style="display:grid;grid-template-columns:1fr 1.6fr;gap:16px;margin-bottom:20px;">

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
          <div style="display:flex;align-items:center;gap:7px;"><span style="width:10px;height:10px;border-radius:50%;background:#059669;flex-shrink:0;"></span><span style="font-size:12px;color:var(--muted);">Organik</span><span style="font-size:12px;font-weight:700;color:var(--text);margin-left:auto;">42%</span></div>
          <div style="display:flex;align-items:center;gap:7px;"><span style="width:10px;height:10px;border-radius:50%;background:#10b981;flex-shrink:0;"></span><span style="font-size:12px;color:var(--muted);">Langsung</span><span style="font-size:12px;font-weight:700;color:var(--text);margin-left:auto;">28%</span></div>
          <div style="display:flex;align-items:center;gap:7px;"><span style="width:10px;height:10px;border-radius:50%;background:#34d399;flex-shrink:0;"></span><span style="font-size:12px;color:var(--muted);">Referal</span><span style="font-size:12px;font-weight:700;color:var(--text);margin-left:auto;">18%</span></div>
          <div style="display:flex;align-items:center;gap:7px;"><span style="width:10px;height:10px;border-radius:50%;background:#6ee7b7;flex-shrink:0;"></span><span style="font-size:12px;color:var(--muted);">Sosial</span><span style="font-size:12px;font-weight:700;color:var(--text);margin-left:auto;">12%</span></div>
        </div>
      </div>

      <!-- Line Chart: User Growth -->
      <div class="card anim anim-4" style="padding:22px;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:22px;">
          <div>
            <div style="font-size:15px;font-weight:700;">Pertumbuhan Pengguna</div>
            <div style="font-size:12px;color:var(--muted);margin-top:2px;">Pengguna baru & kembali, 12 bulan terakhir</div>
          </div>
          <div style="display:flex;gap:14px;">
            <div style="display:flex;align-items:center;gap:5px;"><span style="width:10px;height:3px;border-radius:2px;background:#059669;display:inline-block;"></span><span style="font-size:11px;color:var(--muted);">Baru</span></div>
            <div style="display:flex;align-items:center;gap:5px;"><span style="width:10px;height:3px;border-radius:2px;background:#10b981;display:inline-block;opacity:0.5;"></span><span style="font-size:11px;color:var(--muted);">Lama</span></div>
          </div>
        </div>
        <div id="lineChart"></div>
      </div>
    </div>

    <!-- Quick Actions + Skeleton -->
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
      <div class="card anim anim-3" style="padding:22px;">
        <div style="font-size:15px;font-weight:700;margin-bottom:16px;">Tindakan Cepat</div>
        <div style="display:flex;flex-wrap:wrap;gap:10px;">
          <button @click="modal = true" class="btn btn-primary"><svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>Pengguna Baru</button>
          <button class="btn btn-secondary"><svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg>Ekspor</button>
          <button class="btn btn-success"><svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>Laporan</button>
          <button class="btn btn-danger"><svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/></svg>Hapus Cache</button>
        </div>
      </div>
      <div class="card anim anim-4" style="padding:22px;">
        <div style="font-size:15px;font-weight:700;margin-bottom:16px;">Status Pemuatan (Skeleton)</div>
        <div style="display:flex;flex-direction:column;gap:12px;">
          <div style="display:flex;align-items:center;gap:10px;"><div class="skeleton" style="width:36px;height:36px;border-radius:50%;flex-shrink:0;"></div><div style="flex:1;"><div class="skeleton" style="height:12px;width:60%;margin-bottom:6px;"></div><div class="skeleton" style="height:10px;width:40%;"></div></div></div>
          <div style="display:flex;align-items:center;gap:10px;"><div class="skeleton" style="width:36px;height:36px;border-radius:50%;flex-shrink:0;"></div><div style="flex:1;"><div class="skeleton" style="height:12px;width:75%;margin-bottom:6px;"></div><div class="skeleton" style="height:10px;width:50%;"></div></div></div>
          <div class="skeleton" style="height:36px;width:100%;border-radius:10px;margin-top:4px;"></div>
        </div>
      </div>
    </div>

    <div x-show="modal" x-transition.opacity.duration.200ms class="modal-overlay" @click.self="modal = false" x-cloak>
      <div class="modal-box" @click.stop>
        <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:22px;">
          <div><h3 style="font-size:17px;font-weight:800;letter-spacing:-0.02em;">Tambah Pengguna Baru</h3><p style="font-size:13px;color:var(--muted);margin-top:3px;">Isi detail untuk membuat pengguna baru.</p></div>
          <button @click="modal = false" class="btn btn-icon btn-secondary" style="margin-top:-4px;"><svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M18 6L6 18M6 6l12 12"/></svg></button>
        </div>
        <div style="display:flex;flex-direction:column;gap:14px;">
          <div><label style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Nama Lengkap</label><div class="input-wrap"><svg class="i-left" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg><input type="text" class="form-input has-left" placeholder="John Doe"/></div></div>
          <div><label style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Email</label><div class="input-wrap"><svg class="i-left" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg><input type="email" class="form-input has-left" placeholder="john@example.com"/></div></div>
          <div><label style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Peran</label><div class="input-wrap"><svg class="i-left" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg><select class="form-input has-left"><option>Pilih peranâ€¦</option><option>Admin</option><option>Editor</option><option>Viewer</option></select></div></div>
        </div>
        <div style="display:flex;gap:10px;margin-top:22px;padding-top:18px;border-top:1px solid var(--border);">
          <button @click="modal = false" class="btn btn-secondary" style="flex:1;justify-content:center;">Batal</button>
          <button @click="modal = false" class="btn btn-primary" style="flex:1;justify-content:center;"><svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>Buat Pengguna</button>
        </div>
      </div>
    </div>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function() {

    new ApexCharts(document.querySelector("#revenueChart"), {
      chart: { type: 'bar', height: 180, toolbar: { show: false }, fontFamily: 'Fira Sans, sans-serif', background: 'transparent' },
      series: [{ name: 'Pendapatan', data: [4200, 5800, 4800, 7200, 5600, 6800, 8400] }],
      xaxis: { categories: ['Jan','Feb','Mar','Apr','May','Jun','Jul'], labels: { style: { colors: '#9ca3af', fontSize: '11px' } }, axisBorder: { show: false }, axisTicks: { show: false } },
      yaxis: { labels: { style: { colors: '#9ca3af', fontSize: '11px' }, formatter: (v) => '$' + (v/1000).toFixed(0) + 'k' } },
      colors: ['#059669'],
      plotOptions: { bar: { borderRadius: 8, columnWidth: '45%' } },
      dataLabels: { enabled: false },
      grid: { borderColor: '#f3f4f6', strokeDashArray: 4 },
      tooltip: { theme: 'dark', y: { formatter: (v) => '$' + v.toLocaleString() } }
    }).render();

    new ApexCharts(document.querySelector("#donutChart"), {
      chart: { type: 'donut', height: 220, fontFamily: 'Fira Sans, sans-serif', background: 'transparent' },
      series: [42, 28, 18, 12],
      labels: ['Organik', 'Langsung', 'Referal', 'Sosial'],
      colors: ['#059669', '#10b981', '#34d399', '#6ee7b7'],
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
                color: '#9ca3af',
                formatter: () => '84.2K'
              },
              value: { fontSize: '22px', fontWeight: 800, color: '#111827' }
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
        labels: { style: { colors: '#9ca3af', fontSize: '11px' } },
        axisBorder: { show: false }, axisTicks: { show: false }
      },
      yaxis: { labels: { style: { colors: '#9ca3af', fontSize: '11px' } } },
      colors: ['#059669', '#10b981'],
      fill: {
        type: 'gradient',
        gradient: {
          shadeIntensity: 1, opacityFrom: 0.3, opacityTo: 0.02,
          stops: [0, 100]
        }
      },
      stroke: { curve: 'smooth', width: [2.5, 2], dashArray: [0, 4] },
      dataLabels: { enabled: false },
      grid: { borderColor: '#f3f4f6', strokeDashArray: 4, padding: { left: 0, right: 0 } },
      tooltip: { theme: 'dark', shared: true, intersect: false },
      markers: { size: 0, hover: { size: 5 } }
    }).render();

  });
</script>
@endpush
